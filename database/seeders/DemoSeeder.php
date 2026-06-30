<?php

namespace Database\Seeders;

use App\Models\Medicine;
use App\Models\MedicineBatch;
use App\Models\Patient;
use App\Models\User;
use App\Models\Visit;
use App\Models\VisitQueue;
use App\Models\Reservation;
use App\Models\Prescription;
use App\Models\PrescriptionItem;
use App\Models\StockMovement;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class DemoSeeder extends Seeder
{
    /**
     * Seed data demo untuk testing SIKA.
     */
    public function run(): void
    {
        $admin = User::where('username', 'admin')->first();

        // â”€â”€â”€ Pasien Demo â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
        $patients = [
            [
                'medical_record_number' => 'KLM-000001',
                'name'                  => 'Budi Santoso',
                'nik'                   => '3201010101800001',
                'birth_place'           => 'Jakarta',
                'birth_date'            => '1980-01-01',
                'gender'                => 'L',
                'address'               => 'Jl. Merdeka No. 1, Jakarta',
                'phone'                 => '081234567890',
                'occupation'            => 'Pegawai Swasta',
                'blood_type'            => 'A',
                'is_registered'         => true,
                'registration_date'     => today()->subMonths(2)->toDateString(),
            ],
            [
                'medical_record_number' => 'KLM-000002',
                'name'                  => 'Siti Rahayu',
                'nik'                   => '3201010205900002',
                'birth_place'           => 'Bandung',
                'birth_date'            => '1990-05-02',
                'gender'                => 'P',
                'address'               => 'Jl. Sudirman No. 5, Bandung',
                'phone'                 => '082345678901',
                'occupation'            => 'Ibu Rumah Tangga',
                'blood_type'            => 'B',
                'is_registered'         => true,
                'registration_date'     => today()->subMonths(1)->toDateString(),
            ],
            [
                'medical_record_number' => 'KLM-000003',
                'name'                  => 'Ahmad Fauzi',
                'nik'                   => '3201011503950003',
                'birth_place'           => 'Surabaya',
                'birth_date'            => '1995-03-15',
                'gender'                => 'L',
                'address'               => 'Jl. Pahlawan No. 10, Surabaya',
                'phone'                 => '083456789012',
                'occupation'            => 'Mahasiswa',
                'blood_type'            => 'O',
                'is_registered'         => false,
                'registration_date'     => null,
            ],
            [
                'medical_record_number' => 'KLM-000004',
                'name'                  => 'Dewi Lestari',
                'nik'                   => '3201015208940004',
                'birth_place'           => 'Malang',
                'birth_date'            => '1994-08-12',
                'gender'                => 'P',
                'address'               => 'Jl. Ijen No. 20, Malang',
                'phone'                 => '084567890123',
                'occupation'            => 'Guru',
                'blood_type'            => 'AB',
                'is_registered'         => true,
                'registration_date'     => today()->subWeeks(2)->toDateString(),
            ],
            [
                'medical_record_number' => 'KLM-000005',
                'name'                  => 'Hendra Wijaya',
                'nik'                   => '3201011010880005',
                'birth_place'           => 'Yogyakarta',
                'birth_date'            => '1988-10-10',
                'gender'                => 'L',
                'address'               => 'Jl. Malioboro No. 15, Yogyakarta',
                'phone'                 => '085678901234',
                'occupation'            => 'Wiraswasta',
                'blood_type'            => 'A',
                'is_registered'         => true,
                'registration_date'     => today()->subWeeks(1)->toDateString(),
            ],
            [
                'medical_record_number' => 'KLM-000006',
                'name'                  => 'Lani Marlina',
                'nik'                   => '3201014404920006',
                'birth_place'           => 'Semarang',
                'birth_date'            => '1992-04-04',
                'gender'                => 'P',
                'address'               => 'Jl. Pemuda No. 8, Semarang',
                'phone'                 => '086789012345',
                'occupation'            => 'Karyawan Swasta',
                'blood_type'            => 'B',
                'is_registered'         => true,
                'registration_date'     => today()->subDays(5)->toDateString(),
            ],
        ];

        foreach ($patients as $data) {
            Patient::firstOrCreate(['medical_record_number' => $data['medical_record_number']], $data);
        }

        // â”€â”€â”€ Obat Demo â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
        $medicines = [
            [
                'code'          => 'OBT-001',
                'name'          => 'Paracetamol 500mg',
                'type'          => 'jadi',
                'unit'          => 'tablet',
                'selling_price' => 500,
                'minimum_stock' => 50,
                'is_active'     => true,
            ],
            [
                'code'          => 'OBT-002',
                'name'          => 'Amoxicillin 500mg',
                'type'          => 'jadi',
                'unit'          => 'kapsul',
                'selling_price' => 1500,
                'minimum_stock' => 30,
                'is_active'     => true,
            ],
            [
                'code'          => 'OBT-003',
                'name'          => 'Antasida Doen',
                'type'          => 'jadi',
                'unit'          => 'tablet',
                'selling_price' => 700,
                'minimum_stock' => 40,
                'is_active'     => true,
            ],
            [
                'code'          => 'OBT-004',
                'name'          => 'Vitamin C 50mg',
                'type'          => 'jadi',
                'unit'          => 'tablet',
                'selling_price' => 300,
                'minimum_stock' => 100,
                'is_active'     => true,
            ],
            [
                'code'          => 'OBT-005',
                'name'          => 'Metformin 500mg',
                'type'          => 'jadi',
                'unit'          => 'tablet',
                'selling_price' => 1200,
                'minimum_stock' => 50,
                'is_active'     => true,
            ],
        ];

        foreach ($medicines as $medData) {
            $medicine = Medicine::firstOrCreate(['code' => $medData['code']], $medData);

            // Tambah batch stok untuk setiap obat
            MedicineBatch::firstOrCreate(
                ['medicine_id' => $medicine->id, 'batch_number' => 'BATCH-' . $medData['code'] . '-001'],
                [
                    'medicine_id'      => $medicine->id,
                    'batch_number'     => 'BATCH-' . $medData['code'] . '-001',
                    'expiry_date'      => today()->addMonths(18)->toDateString(),
                    'initial_quantity' => 200,
                    'current_quantity' => 200,
                    'purchase_price'   => $medData['selling_price'] * 0.6,
                    'received_date'    => today()->subMonths(1)->toDateString(),
                    'received_by'      => $admin->id,
                ]
            );
        }

        // Satu batch hampir expired (untuk test notifikasi)
        $paracetamol = Medicine::where('code', 'OBT-001')->first();
        MedicineBatch::firstOrCreate(
            ['medicine_id' => $paracetamol->id, 'batch_number' => 'BATCH-OBT-001-002'],
            [
                'medicine_id'      => $paracetamol->id,
                'batch_number'     => 'BATCH-OBT-001-002',
                'expiry_date'      => today()->addDays(45)->toDateString(), // akan masuk warning 90 hari
                'initial_quantity' => 50,
                'current_quantity' => 30,
                'purchase_price'   => 250,
                'received_date'    => today()->subMonths(10)->toDateString(),
                'received_by'      => $admin->id,
            ]
        );

        // â”€â”€â”€ Kunjungan Demo Hari Ini â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
        $patient1 = Patient::where('medical_record_number', 'KLM-000001')->first();
        $patient2 = Patient::where('medical_record_number', 'KLM-000002')->first();

        if ($patient1 && !Visit::where('patient_id', $patient1->id)->whereDate('visit_date', today())->exists()) {
            $visit1 = Visit::create([
                'patient_id'            => $patient1->id,
                'visit_date'            => today()->toDateString(),
                'visit_type'            => 'examination',
                'status'                => Visit::STATUS_WAITING_DOCTOR,
                'complaint'             => 'Demam dan sakit kepala sejak 2 hari yang lalu',
                'registration_fee_paid' => true,
                'created_by'            => $admin->id,
            ]);

            VisitQueue::create([
                'visit_id'     => $visit1->id,
                'queue_date'   => today()->toDateString(),
                'queue_number' => 1,
                'status'       => 'serving',
                'called_at'    => now()->subMinutes(20),
                'served_at'    => now()->subMinutes(15),
            ]);
        }

        if ($patient2 && !Visit::where('patient_id', $patient2->id)->whereDate('visit_date', today())->exists()) {
            $visit2 = Visit::create([
                'patient_id'            => $patient2->id,
                'visit_date'            => today()->toDateString(),
                'visit_type'            => 'examination',
                'status'                => Visit::STATUS_REGISTERED,
                'complaint'             => 'Batuk pilek 3 hari',
                'registration_fee_paid' => true,
                'created_by'            => $admin->id,
            ]);

            VisitQueue::create([
                'visit_id'     => $visit2->id,
                'queue_date'   => today()->toDateString(),
                'queue_number' => 2,
                'status'       => 'waiting',
            ]);
        }

        // â”€â”€â”€ Reservasi Demo â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
        $patient3 = Patient::where('medical_record_number', 'KLM-000003')->first();
        if ($patient3 && !Reservation::where('patient_id', $patient3->id)->exists()) {
            Reservation::create([
                'patient_id'   => $patient3->id,
                'patient_name' => $patient3->name,
                'phone'        => $patient3->phone,
                'visit_date'   => today()->addDay()->toDateString(),
                'status'       => 'reserved',
                'notes'        => 'Kontrol batuk kronis',
                'created_by'   => $admin->id,
            ]);
        }

        // â”€â”€â”€ Resep & Antrian Farmasi Demo â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
        $apotekUser = User::where('username', 'apotek')->first();
        $medParacetamol = Medicine::where('code', 'OBT-001')->first();
        $medAmoxicillin = Medicine::where('code', 'OBT-002')->first();
        $medAntasida = Medicine::where('code', 'OBT-003')->first();
        $medVitC = Medicine::where('code', 'OBT-004')->first();

        // 1. Resep Pending (Pasien: Dewi Lestari RM-000004)
        $patient4 = Patient::where('medical_record_number', 'KLM-000004')->first();
        if ($patient4 && !Visit::where('patient_id', $patient4->id)->whereDate('visit_date', today())->exists()) {
            $visit4 = Visit::create([
                'patient_id'            => $patient4->id,
                'visit_date'            => today()->toDateString(),
                'visit_type'            => 'examination',
                'status'                => Visit::STATUS_WAITING_PHARMACY,
                'complaint'             => 'Nyeri dada dan sesak nafas ringan',
                'diagnosis'             => 'Hipertensi Grade I',
                'registration_fee_paid' => true,
                'created_by'            => $admin->id,
            ]);

            VisitQueue::create([
                'visit_id'     => $visit4->id,
                'queue_date'   => today()->toDateString(),
                'queue_number' => 3,
                'status'       => 'done',
                'called_at'    => now()->subMinutes(10),
                'served_at'    => now()->subMinutes(5),
            ]);

            Prescription::create([
                'prescription_number' => Prescription::generatePrescriptionNumber(),
                'visit_id'            => $visit4->id,
                'patient_id'          => $patient4->id,
                'status'              => 'pending',
                'notes'               => 'Mohon disiapkan obat segera.',
            ]);
        }

        // 2. Resep Ready (Pasien: Hendra Wijaya RM-000005)
        $patient5 = Patient::where('medical_record_number', 'KLM-000005')->first();
        if ($patient5 && !Visit::where('patient_id', $patient5->id)->whereDate('visit_date', today())->exists()) {
            $visit5 = Visit::create([
                'patient_id'            => $patient5->id,
                'visit_date'            => today()->toDateString(),
                'visit_type'            => 'examination',
                'status'                => Visit::STATUS_AT_PHARMACY,
                'complaint'             => 'Sakit perut bagian bawah',
                'diagnosis'             => 'Dyspepsia',
                'registration_fee_paid' => true,
                'created_by'            => $admin->id,
            ]);

            VisitQueue::create([
                'visit_id'     => $visit5->id,
                'queue_date'   => today()->toDateString(),
                'queue_number' => 4,
                'status'       => 'done',
                'called_at'    => now()->subMinutes(5),
                'served_at'    => now(),
            ]);

            $prescription5 = Prescription::create([
                'prescription_number' => Prescription::generatePrescriptionNumber(),
                'visit_id'            => $visit5->id,
                'patient_id'          => $patient5->id,
                'status'              => 'ready',
                'notes'               => 'Pasien rawat jalan biasa.',
            ]);

            if ($medParacetamol) {
                PrescriptionItem::create([
                    'prescription_id'     => $prescription5->id,
                    'item_type'           => PrescriptionItem::TYPE_REGULAR,
                    'medicine_id'         => $medParacetamol->id,
                    'quantity'            => 10,
                    'unit_price'          => $medParacetamol->selling_price,
                    'subtotal'            => $medParacetamol->selling_price * 10,
                    'dosage_instructions' => '3x1 tablet setelah makan',
                ]);
            }

            if ($medAntasida) {
                PrescriptionItem::create([
                    'prescription_id'     => $prescription5->id,
                    'item_type'           => PrescriptionItem::TYPE_REGULAR,
                    'medicine_id'         => $medAntasida->id,
                    'quantity'            => 10,
                    'unit_price'          => $medAntasida->selling_price,
                    'subtotal'            => $medAntasida->selling_price * 10,
                    'dosage_instructions' => '3x1 tablet 30 menit sebelum makan',
                ]);
            }
        }

        // 3. Resep Dispensed (Pasien: Lani Marlina RM-000006)
        $patient6 = Patient::where('medical_record_number', 'KLM-000006')->first();
        if ($patient6 && !Visit::where('patient_id', $patient6->id)->whereDate('visit_date', today())->exists()) {
            $visit6 = Visit::create([
                'patient_id'            => $patient6->id,
                'visit_date'            => today()->toDateString(),
                'visit_type'            => 'examination',
                'status'                => Visit::STATUS_COMPLETED,
                'complaint'             => 'Batuk berdahak dan pilek',
                'diagnosis'             => 'Acute Nasopharyngitis (Common Cold)',
                'registration_fee_paid' => true,
                'created_by'            => $admin->id,
            ]);

            VisitQueue::create([
                'visit_id'     => $visit6->id,
                'queue_date'   => today()->toDateString(),
                'queue_number' => 5,
                'status'       => 'done',
                'called_at'    => now()->subMinutes(15),
                'served_at'    => now()->subMinutes(10),
            ]);

            $prescription6 = Prescription::create([
                'prescription_number' => Prescription::generatePrescriptionNumber(),
                'visit_id'            => $visit6->id,
                'patient_id'          => $patient6->id,
                'status'              => 'dispensed',
                'notes'               => 'Diberikan puyer batuk pilek.',
                'dispensed_by'        => $apotekUser ? $apotekUser->id : $admin->id,
                'dispensed_at'        => now(),
            ]);

            $pricePara = $medParacetamol ? (float)$medParacetamol->selling_price : 500;
            $priceVitC = $medVitC ? (float)$medVitC->selling_price : 300;
            $totalHargaBahan = ($pricePara * 10) + ($priceVitC * 10);

            $group = PrescriptionItem::create([
                'prescription_id'     => $prescription6->id,
                'item_type'           => PrescriptionItem::TYPE_RACIKAN_GROUP,
                'racikan_name'        => 'Puyer Batuk Pilek',
                'racikan_count'       => 15,
                'medicine_id'         => null,
                'quantity'            => 15,
                'unit_price'          => round($totalHargaBahan / 15, 2),
                'subtotal'            => $totalHargaBahan,
                'dosage_instructions' => '3x1 sehari 1 kapsul',
                'notes'               => 'Kapsul ukuran sedang.',
            ]);

            if ($medParacetamol) {
                $batchPara = MedicineBatch::where('medicine_id', $medParacetamol->id)->available()->fifo()->first();
                if ($batchPara) {
                    $batchPara->decrement('current_quantity', 10);
                }

                PrescriptionItem::create([
                    'prescription_id'     => $prescription6->id,
                    'item_type'           => PrescriptionItem::TYPE_RACIKAN_ITEM,
                    'racikan_group_id'    => $group->id,
                    'medicine_id'         => $medParacetamol->id,
                    'medicine_batch_id'   => $batchPara ? $batchPara->id : null,
                    'quantity'            => 10,
                    'unit_price'          => $medParacetamol->selling_price,
                    'subtotal'            => $medParacetamol->selling_price * 10,
                ]);

                if ($batchPara) {
                    StockMovement::create([
                        'medicine_id'       => $medParacetamol->id,
                        'medicine_batch_id' => $batchPara->id,
                        'movement_type'     => 'out',
                        'quantity'          => -10,
                        'reference_type'    => 'prescription',
                        'reference_id'      => $prescription6->id,
                        'notes'             => 'Pengeluaran resep #' . $prescription6->prescription_number . ' (racikan: Puyer Batuk Pilek)',
                        'performed_by'      => $apotekUser ? $apotekUser->id : $admin->id,
                    ]);
                }
            }

            if ($medVitC) {
                $batchVitC = MedicineBatch::where('medicine_id', $medVitC->id)->available()->fifo()->first();
                if ($batchVitC) {
                    $batchVitC->decrement('current_quantity', 10);
                }

                PrescriptionItem::create([
                    'prescription_id'     => $prescription6->id,
                    'item_type'           => PrescriptionItem::TYPE_RACIKAN_ITEM,
                    'racikan_group_id'    => $group->id,
                    'medicine_id'         => $medVitC->id,
                    'medicine_batch_id'   => $batchVitC ? $batchVitC->id : null,
                    'quantity'            => 10,
                    'unit_price'          => $medVitC->selling_price,
                    'subtotal'            => $medVitC->selling_price * 10,
                ]);

                if ($batchVitC) {
                    StockMovement::create([
                        'medicine_id'       => $medVitC->id,
                        'medicine_batch_id' => $batchVitC->id,
                        'movement_type'     => 'out',
                        'quantity'          => -10,
                        'reference_type'    => 'prescription',
                        'reference_id'      => $prescription6->id,
                        'notes'             => 'Pengeluaran resep #' . $prescription6->prescription_number . ' (racikan: Puyer Batuk Pilek)',
                        'performed_by'      => $apotekUser ? $apotekUser->id : $admin->id,
                    ]);
                }
            }
        }

        $this->command->info('âœ… Demo data berhasil dibuat!');
        $this->command->info('   - 6 pasien, 5 obat dengan batch stok');
        $this->command->info('   - 5 kunjungan hari ini (termasuk 3 antrian resep apotek)');
        $this->command->info('   - 1 reservasi besok');
    }
}
