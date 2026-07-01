<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\PaymentItem;
use App\Models\Visit;
use App\Models\Prescription;
use App\Models\Setting;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PaymentController extends Controller
{
    /**
     * Tampilkan antrian Kasir Pendaftaran (Registrasi, Lab, Fisioterapi).
     */
    public function registrationIndex(Request $request)
    {
        $filterDate = $request->get('date', today()->toDateString());

        // Cari kunjungan hari ini yang butuh pembayaran registrasi/lab/fisioterapi
        // Serta kunjungan yang sudah dibayar hari ini
        $visits = Visit::with(['patient', 'labResults.labTest', 'physiotherapyRecords.service', 'payments'])
            ->whereDate('visit_date', $filterDate)
            ->where(function($q) {
                // Tampilkan yang butuh bayar lab/fisioterapi/registrasi baru
                $q->whereIn('status', [Visit::STATUS_REGISTERED, Visit::STATUS_LAB_DONE, Visit::STATUS_DOCTOR_DONE])
                  ->orWhereHas('payments', function($pq) {
                      $pq->where('cashier_type', 'registration');
                  });
            })
            ->orderBy('created_at', 'desc')
            ->get();

        return view('payments.registration_index', compact('visits', 'filterDate'));
    }

    /**
     * Tampilkan form pembayaran Kasir Pendaftaran.
     */
    public function registrationPayForm(Visit $visit)
    {
        $visit->load(['patient', 'labResults.labTest', 'physiotherapyRecords.service', 'payments']);

        $items = [];
        $regFee = (float) Setting::getValue('registration_fee', 15000);

        // 1. Cek biaya registrasi (untuk pasien baru)
        $needRegFee = !$visit->patient->is_registered && !$visit->registration_fee_paid;
        if ($needRegFee) {
            $items[] = [
                'type' => 'registration',
                'id' => null,
                'description' => 'Biaya Pendaftaran Pasien Baru',
                'quantity' => 1,
                'unit_price' => $regFee,
                'subtotal' => $regFee,
            ];
        }

        // 2. Cek biaya Lab yang belum dibayar
        foreach ($visit->labResults as $lr) {
            // Cek apakah item lab ini sudah ada di pembayaran mana pun
            $isPaid = PaymentItem::where('item_type', 'lab_test')
                ->where('item_id', $lr->lab_test_id)
                ->whereHas('payment', function($q) use ($visit) {
                    $q->where('visit_id', $visit->id);
                })->exists();

            if (!$isPaid) {
                $items[] = [
                    'type' => 'lab_test',
                    'id' => $lr->lab_test_id,
                    'description' => 'Pemeriksaan Lab: ' . $lr->labTest->name,
                    'quantity' => 1,
                    'unit_price' => (float) $lr->labTest->price,
                    'subtotal' => (float) $lr->labTest->price,
                ];
            }
        }

        // 3. Cek biaya Fisioterapi yang belum dibayar
        foreach ($visit->physiotherapyRecords as $pr) {
            $isPaid = PaymentItem::where('item_type', 'physiotherapy')
                ->where('item_id', $pr->physiotherapy_service_id)
                ->whereHas('payment', function($q) use ($visit) {
                    $q->where('visit_id', $visit->id);
                })->exists();

            if (!$isPaid) {
                $items[] = [
                    'type' => 'physiotherapy',
                    'id' => $pr->physiotherapy_service_id,
                    'description' => 'Fisioterapi: ' . $pr->service->name,
                    'quantity' => 1,
                    'unit_price' => (float) $pr->service->price,
                    'subtotal' => (float) $pr->service->price,
                ];
            }
        }

        $totalAmount = array_sum(array_column($items, 'subtotal'));

        return view('payments.registration_pay', compact('visit', 'items', 'totalAmount'));
    }

    /**
     * Simpan transaksi pembayaran Kasir Pendaftaran.
     */
    public function registrationPayStore(Request $request, Visit $visit)
    {
        $validated = $request->validate([
            'items'          => 'required|array',
            'payment_method' => 'required|in:cash,transfer',
            'paid_amount'    => 'required|numeric|min:0',
            'notes'          => 'nullable|string',
        ]);

        $totalAmount = 0;
        foreach ($validated['items'] as $item) {
            $totalAmount += $item['subtotal'];
        }

        if ($validated['paid_amount'] < $totalAmount) {
            return redirect()->back()->with('error', 'Uang yang dibayarkan kurang dari total tagihan.');
        }

        $changeAmount = $validated['paid_amount'] - $totalAmount;

        DB::transaction(function () use ($visit, $validated, $totalAmount, $changeAmount) {
            // 1. Buat record Payment
            $payment = Payment::create([
                'payment_number' => Payment::generatePaymentNumber('registration'),
                'visit_id'       => $visit->id,
                'patient_id'     => $visit->patient_id,
                'cashier_id'     => auth()->id(),
                'cashier_type'   => 'registration',
                'payment_type'   => 'registration',
                'payment_method' => $validated['payment_method'],
                'total_amount'   => $totalAmount,
                'paid_amount'    => $validated['paid_amount'],
                'change_amount'  => $changeAmount,
                'payment_date'   => now(),
                'notes'          => $validated['notes'] ?? null,
            ]);

            // 2. Buat PaymentItems & Update Status Pasien/Kunjungan
            foreach ($validated['items'] as $item) {
                PaymentItem::create([
                    'payment_id'  => $payment->id,
                    'item_type'   => $item['type'],
                    'item_id'     => $item['id'] ?? null,
                    'description' => $item['description'],
                    'quantity'    => $item['quantity'],
                    'unit_price'  => $item['unit_price'],
                    'subtotal'    => $item['subtotal'],
                ]);

                if ($item['type'] === 'registration') {
                    $visit->update(['registration_fee_paid' => true]);
                    $visit->patient->update([
                        'is_registered'     => true,
                        'registration_date' => today(),
                    ]);
                }
            }

            // Jika status kunjungan terdaftar dan sudah bayar registrasi/lab, alihkan ke waiting_doctor
            if ($visit->status === Visit::STATUS_REGISTERED) {
                $visit->update(['status' => Visit::STATUS_WAITING_DOCTOR]);
            }
        });

        return redirect()
            ->route('payments.registration')
            ->with('success', 'Pembayaran registrasi/lab/fisioterapi berhasil disimpan.');
    }

    /**
     * Tampilkan antrian Kasir Apotek (Resep Obat).
     */
    public function pharmacyIndex(Request $request)
    {
        $filterDate = $request->get('date', today()->toDateString());

        // Tampilkan resep yang:
        // - 'ready'      = resep diisi, hitung total, belum dibayar
        // - 'processing' = sudah dibayar, sedang disiapkan oleh apoteker
        // - 'dispensed'  = sudah diserahkan ke pasien
        // Catatan: Alur baru = pending → ready (isi resep) → processing (bayar) → dispensed (serah obat)
        $prescriptions = Prescription::with(['patient', 'visit.queue'])
            ->whereDate('created_at', $filterDate)
            ->whereIn('status', ['ready', 'processing', 'dispensed'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('payments.pharmacy_index', compact('prescriptions', 'filterDate'));
    }

    /**
     * Tampilkan form pembayaran Kasir Apotek.
     */
    public function pharmacyPayForm(Prescription $prescription)
    {
        $prescription->load([
            'patient',
            'visit.queue',
            'regularItems.medicine',
            'racikanGroups.racikanItems.medicine',
            'payments',
        ]);

        // Cek apakah sudah dibayar
        $isPaid = Payment::where('visit_id', $prescription->visit_id)
            ->where('cashier_type', 'pharmacy')
            ->exists();

        if ($isPaid) {
            return redirect()->route('payments.pharmacy')->with('error', 'Resep ini sudah dibayar.');
        }

        // Wajib: resep harus sudah diisi dan dihitung totalnya (ready) sebelum bisa dibayar
        if ($prescription->status !== 'ready') {
            return redirect()->route('payments.pharmacy')
                ->with('error', 'Resep ini belum siap untuk diproses pembayarannya.');
        }

        $items = [];

        // 1. Obat jadi (regular)
        foreach ($prescription->regularItems as $item) {
            $label = $item->medicine
                ? $item->medicine->name
                : ($item->medicine_name ?? 'Obat');

            $items[] = [
                'type'        => 'medicine',
                'id'          => $item->medicine_id,
                'description' => $label . ($item->dosage_instructions ? ' (' . $item->dosage_instructions . ')' : ''),
                'quantity'    => $item->quantity,
                'unit_price'  => (float) $item->unit_price,
                'subtotal'    => (float) $item->subtotal,
            ];
        }

        // 2. Obat racikan (hanya tampilkan baris group/header sebagai 1 baris)
        foreach ($prescription->racikanGroups as $group) {
            $totalHarga = (float) $group->total_harga_racikan;

            $items[] = [
                'type'        => 'racikan',
                'id'          => $group->id,
                'description' => 'Racikan: ' . ($group->racikan_name ?? 'Obat Racikan')
                                 . ' — ' . $group->racikan_count . ' kapsul'
                                 . ($group->dosage_instructions ? ' (' . $group->dosage_instructions . ')' : ''),
                'quantity'    => 1,
                'unit_price'  => $totalHarga,
                'subtotal'    => $totalHarga,
            ];
        }

        $totalAmount = array_sum(array_column($items, 'subtotal'));

        return view('payments.pharmacy_pay', compact('prescription', 'items', 'totalAmount'));
    }

    /**
     * Simpan transaksi pembayaran Kasir Apotek.
     */
    public function pharmacyPayStore(Request $request, Prescription $prescription)
    {
        $validated = $request->validate([
            'payment_method' => 'required|in:cash,transfer',
            'paid_amount'    => 'required|numeric|min:0',
            'notes'          => 'nullable|string',
        ]);

        // Wajib: resep harus dalam status siap bayar (ready)
        if ($prescription->status !== 'ready') {
            return redirect()->back()->with('error', 'Resep ini belum siap untuk diproses pembayarannya.');
        }

        // Cek duplikasi
        $alreadyPaid = Payment::where('visit_id', $prescription->visit_id)
            ->where('cashier_type', 'pharmacy')
            ->exists();

        if ($alreadyPaid) {
            return redirect()->route('payments.pharmacy')->with('error', 'Resep ini sudah dibayar.');
        }

        $prescription->load([
            'regularItems.medicine',
            'racikanGroups.racikanItems.medicine',
        ]);

        // Hitung total dari regular + racikan_group
        $totalAmount = 0;
        foreach ($prescription->regularItems as $item) {
            $totalAmount += (float) $item->subtotal;
        }
        foreach ($prescription->racikanGroups as $group) {
            $totalAmount += (float) $group->total_harga_racikan;
        }

        if ($validated['paid_amount'] < $totalAmount) {
            return redirect()->back()->with('error', 'Uang yang dibayarkan kurang dari total tagihan.');
        }

        $changeAmount = $validated['paid_amount'] - $totalAmount;

        $paymentId = null;

        DB::transaction(function () use ($prescription, $validated, $totalAmount, $changeAmount, &$paymentId) {
            // 1. Buat record Payment
            $payment = Payment::create([
                'payment_number' => Payment::generatePaymentNumber('pharmacy'),
                'visit_id'       => $prescription->visit_id,
                'patient_id'     => $prescription->patient_id,
                'cashier_id'     => auth()->id(),
                'cashier_type'   => 'pharmacy',
                'payment_type'   => 'pharmacy',
                'payment_method' => $validated['payment_method'],
                'total_amount'   => $totalAmount,
                'paid_amount'    => $validated['paid_amount'],
                'change_amount'  => $changeAmount,
                'payment_date'   => now(),
                'notes'          => $validated['notes'] ?? null,
            ]);

            // 2a. PaymentItems — Obat Jadi (regular)
            foreach ($prescription->regularItems as $item) {
                $label = $item->medicine
                    ? $item->medicine->name
                    : ($item->medicine_name ?? 'Obat');

                PaymentItem::create([
                    'payment_id'  => $payment->id,
                    'item_type'   => 'medicine',
                    'item_id'     => $item->medicine_id,
                    'description' => $label . ($item->dosage_instructions ? ' (' . $item->dosage_instructions . ')' : ''),
                    'quantity'    => $item->quantity,
                    'unit_price'  => $item->unit_price,
                    'subtotal'    => $item->subtotal,
                ]);
            }

            // 2b. PaymentItems — Obat Racikan (satu baris per group)
            foreach ($prescription->racikanGroups as $group) {
                $totalHarga = (float) $group->total_harga_racikan;

                PaymentItem::create([
                    'payment_id'  => $payment->id,
                    'item_type'   => 'racikan',
                    'item_id'     => $group->id,
                    'description' => 'Racikan: ' . ($group->racikan_name ?? 'Obat Racikan')
                                     . ' — ' . $group->racikan_count . ' kapsul'
                                     . ($group->dosage_instructions ? ' (' . $group->dosage_instructions . ')' : ''),
                    'quantity'    => 1,
                    'unit_price'  => $totalHarga,
                    'subtotal'    => $totalHarga,
                ]);
            }

            // 3. Update status resep ke 'processing' (lunas, siap disiapkan/diserahkan)
            $prescription->update(['status' => 'processing']);

            $paymentId = $payment->id;
        });

        // Setelah bayar → langsung arahkan ke halaman cetak struk
        return redirect()
            ->route('payments.print', $paymentId)
            ->with('success', 'Pembayaran resep #' . $prescription->prescription_number . ' berhasil! Silakan cetak struk.');
    }

    /**
     * Cetak Struk Pembayaran (Registrasi/Lab/Fisioterapi/Resep).
     */
    public function print(Payment $payment)
    {
        $payment->load(['patient', 'visit.queue', 'items', 'cashier']);
        return view('payments.print', compact('payment'));
    }
}
