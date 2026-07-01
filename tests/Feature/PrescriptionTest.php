<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Patient;
use App\Models\Visit;
use App\Models\Prescription;
use Tests\TestCase;
use Illuminate\Foundation\Testing\DatabaseTransactions;

class PrescriptionTest extends TestCase
{
    use DatabaseTransactions;

    public function test_referred_visit_creates_prescription_automatically(): void
    {
        $admin = User::where('username', 'admin')->first();
        $this->assertNotNull($admin, 'Admin should exist');

        // Create a patient directly
        $patient = Patient::create([
            'medical_record_number' => Patient::generateMedicalRecordNumber(),
            'name' => 'Test Patient For Prescription',
            'gender' => 'L',
            'birth_date' => '1990-01-01',
            'phone' => '08123456789',
            'address' => 'Test Address',
        ]);

        // Create a visit
        $visit = Visit::create([
            'patient_id' => $patient->id,
            'visit_date' => today(),
            'visit_type' => Visit::TYPE_EXAMINATION,
            'status' => Visit::STATUS_REGISTERED,
            'created_by' => $admin->id,
        ]);

        // Assert prescription does not exist yet
        $this->assertFalse($visit->prescriptions()->exists());

        // Refer to Pharmacy (updates status to waiting_pharmacy)
        $response = $this->actingAs($admin)->postJson(route('visits.update-status', $visit->id), [
            'status' => Visit::STATUS_WAITING_PHARMACY,
        ]);

        $response->assertStatus(200);
        $response->assertJson(['success' => true]);

        // Assert prescription now exists and is pending
        $visit->refresh();
        $this->assertTrue($visit->prescriptions()->exists());
        $prescription = $visit->prescriptions()->first();
        $this->assertEquals('pending', $prescription->status);

        // Act as apotek user and see prescription in datatable list
        $apotekUser = User::where('username', 'apotek')->first();
        $this->assertNotNull($apotekUser, 'Apotek user should exist');

        $response = $this->actingAs($apotekUser)->get(route('prescriptions.index'), [
            'HTTP_X-Requested-With' => 'XMLHttpRequest'
        ]);

        $response->assertStatus(200);
        $response->assertSee($prescription->prescription_number);
    }

    public function test_can_fill_and_dispense_racikan_prescription(): void
    {

        $admin = User::where('username', 'admin')->first();
        $apotekUser = User::where('username', 'apotek')->first();
        $this->assertNotNull($admin);
        $this->assertNotNull($apotekUser);

        // Create medicines
        $med1 = \App\Models\Medicine::create([
            'code' => 'MED-PC1',
            'name' => 'Paracetamol 500mg',
            'type' => 'jadi',
            'unit' => 'tablet',
            'selling_price' => 500,
            'minimum_stock' => 10,
            'is_active' => true,
        ]);

        $med2 = \App\Models\Medicine::create([
            'code' => 'MED-TM2',
            'name' => 'Tramadol 50mg',
            'type' => 'jadi',
            'unit' => 'tablet',
            'selling_price' => 1000,
            'minimum_stock' => 10,
            'is_active' => true,
        ]);

        // Create batches
        \App\Models\MedicineBatch::create([
            'medicine_id' => $med1->id,
            'batch_number' => 'B-PC01',
            'expiry_date' => today()->addDays(100),
            'received_date' => today(),
            'initial_quantity' => 100,
            'current_quantity' => 100,
            'purchase_price' => 300,
            'received_by' => $admin->id,
        ]);

        \App\Models\MedicineBatch::create([
            'medicine_id' => $med2->id,
            'batch_number' => 'B-TM01',
            'expiry_date' => today()->addDays(100),
            'received_date' => today(),
            'initial_quantity' => 100,
            'current_quantity' => 100,
            'purchase_price' => 700,
            'received_by' => $admin->id,
        ]);

        // Create patient and visit
        $patient = Patient::create([
            'medical_record_number' => Patient::generateMedicalRecordNumber(),
            'name' => 'Test Racikan Patient',
            'gender' => 'P',
            'birth_date' => '1995-05-15',
            'phone' => '08223456789',
            'address' => 'Test Address 2',
        ]);

        $visit = Visit::create([
            'patient_id' => $patient->id,
            'visit_date' => today(),
            'visit_type' => Visit::TYPE_EXAMINATION,
            'status' => Visit::STATUS_REGISTERED,
            'created_by' => $admin->id,
        ]);

        // Put to pharmacy -> automatically creates prescription
        $this->actingAs($admin)->postJson(route('visits.update-status', $visit->id), [
            'status' => Visit::STATUS_WAITING_PHARMACY,
        ]);

        $prescription = $visit->prescriptions()->first();
        $this->assertNotNull($prescription);
        $this->assertEquals('pending', $prescription->status);

        // Fill prescription (regular + racikan)
        $response = $this->actingAs($apotekUser)->put(route('prescriptions.update', $prescription->id), [
            'items' => [
                [
                    'type' => 'regular',
                    'medicine_id' => $med1->id,
                    'quantity' => 5,
                    'dosage_instructions' => '3x1 tablet',
                    'notes' => 'Regular item test',
                ],
                [
                    'type' => 'racikan',
                    'racikan_name' => 'Racikan Batuk',
                    'racikan_count' => 10,
                    'dosage_instructions' => '3x1 sediaan',
                    'notes' => 'Racikan item test',
                    'components' => [
                        [
                            'medicine_id' => $med1->id,
                            'quantity' => 10,
                        ],
                        [
                            'medicine_id' => $med2->id,
                            'quantity' => 10,
                        ]
                    ]
                ]
            ]
        ]);

        $response->assertRedirect(route('prescriptions.index'));

        // Refresh and check items
        $prescription->refresh();
        $this->assertEquals('ready', $prescription->status);
        
        // Assert items created
        $items = $prescription->items;
        
        $this->assertEquals(4, $items->count());
        
        $regular = $items->where('item_type', 'regular')->first();
        $this->assertEquals(5, $regular->quantity);
        $this->assertEquals(2500, $regular->subtotal);

        $group = $items->where('item_type', 'racikan_group')->first();
        $this->assertEquals('Racikan Batuk', $group->racikan_name);
        $this->assertEquals(10, $group->racikan_count);
        $this->assertEquals(15000, $group->subtotal);
        $this->assertEquals(1500, $group->unit_price);

        $components = $items->where('item_type', 'racikan_item');
        $this->assertEquals(2, $components->count());

        // Process payment
        $payResponse = $this->actingAs($apotekUser)->post(route('payments.pharmacy.pay.store', $prescription->id), [
            'payment_method' => 'cash',
            'paid_amount' => 20000,
        ]);
        $payResponse->assertRedirect();

        $prescription->refresh();
        $this->assertEquals('processing', $prescription->status);

        // Dispense medicine
        $response = $this->actingAs($apotekUser)->postJson(route('prescriptions.dispense', $prescription->id));
        $response->assertStatus(200);
        $response->assertJson(['success' => true]);

        // Check stock levels
        $this->assertEquals(85, $med1->batches()->first()->current_quantity);
        $this->assertEquals(90, $med2->batches()->first()->current_quantity);

        // Check status updated
        $prescription->refresh();
        $this->assertEquals('dispensed', $prescription->status);
    }
}
