<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use App\Models\MedicineBatch;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class StockController extends Controller
{
    /**
     * Tampilkan form penambahan stok obat baru (Stock In).
     */
    public function showStockIn()
    {
        $medicines = Medicine::active()->orderBy('name', 'asc')->get();
        return view('stock.in', compact('medicines'));
    }

    /**
     * Proses penyimpanan stok masuk baru (Batch Baru).
     */
    public function storeStockIn(Request $request)
    {
        $validated = $request->validate([
            'medicine_id'      => 'required|exists:medicines,id',
            'batch_number'     => 'required|string|max:50',
            'expiry_date'      => 'required|date|after:today',
            'initial_quantity' => 'required|integer|min:1',
            'purchase_price'   => 'nullable|numeric|min:0',
            'received_date'    => 'required|date|before_or_equal:today',
            'notes'            => 'nullable|string',
        ]);

        $validated['current_quantity'] = $validated['initial_quantity'];
        $validated['received_by']      = auth()->id();

        DB::transaction(function () use ($validated) {
            // 1. Simpan ke tabel medicine_batches
            // Jika batch_number sudah ada untuk obat ini, tambahkan ke batch yang sama atau buat unik
            $batch = MedicineBatch::create($validated);

            // 2. Catat riwayat pergerakan stok (StockMovement)
            StockMovement::create([
                'medicine_id'       => $validated['medicine_id'],
                'medicine_batch_id' => $batch->id,
                'movement_type'     => 'in',
                'quantity'          => $validated['initial_quantity'],
                'reference_type'    => 'manual',
                'notes'             => $validated['notes'] ?? 'Penerimaan stok manual',
                'performed_by'      => auth()->id(),
            ]);
        });

        return redirect()
            ->route('medicines.show', $request->medicine_id)
            ->with('success', 'Stok batch baru berhasil ditambahkan.');
    }

    /**
     * Tampilkan daftar seluruh batch obat aktif yang tersedia di apotek.
     */
    public function showBatches(Request $request)
    {
        if ($request->ajax()) {
            $expiryWarningDays = (int) \App\Models\Setting::getValue('expiry_warning_days', 90);
            
            $batches = MedicineBatch::with('medicine')
                ->where('current_quantity', '>', 0)
                ->orderBy('expiry_date', 'asc');

            return DataTables::of($batches)
                ->addColumn('medicine_name', function ($batch) {
                    return $batch->medicine->name;
                })
                ->addColumn('status', function ($batch) use ($expiryWarningDays) {
                    $days = $batch->days_until_expiry;
                    if ($days <= 0) {
                        return '<span class="badge bg-danger">EXPIRED</span>';
                    } elseif ($days <= $expiryWarningDays) {
                        return '<span class="badge bg-warning text-dark">' . $days . ' Hari Lagi</span>';
                    }
                    return '<span class="badge bg-success">' . $days . ' Hari Lagi</span>';
                })
                ->editColumn('expiry_date', function ($batch) {
                    return $batch->expiry_date->format('d-m-Y');
                })
                ->editColumn('purchase_price', function ($batch) {
                    return $batch->purchase_price ? 'Rp ' . number_format($batch->purchase_price, 0, ',', '.') : '-';
                })
                ->rawColumns(['status'])
                ->make(true);
        }

        return view('stock.batches');
    }
}
