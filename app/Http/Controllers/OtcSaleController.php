<?php

namespace App\Http\Controllers;

use App\Models\OtcSale;
use App\Models\OtcSaleItem;
use App\Models\Medicine;
use App\Models\MedicineBatch;
use App\Models\StockMovement;
use App\Models\Payment;
use App\Models\PaymentItem;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class OtcSaleController extends Controller
{
    /**
     * Tampilkan riwayat penjualan bebas (OTC).
     */
    public function index(Request $request)
    {
        $filterDate = $request->get('date', today()->toDateString());

        if ($request->ajax()) {
            $sales = OtcSale::with('cashier')
                ->whereDate('sale_date', $filterDate)
                ->orderBy('created_at', 'desc');

            return DataTables::of($sales)
                ->addIndexColumn()
                ->editColumn('sale_number', function ($s) {
                    return '<span class="fw-bold text-dark">' . $s->sale_number . '</span>';
                })
                ->editColumn('total_amount', function ($s) {
                    return 'Rp ' . number_format($s->total_amount, 0, ',', '.');
                })
                ->editColumn('payment_method', function ($s) {
                    return $s->payment_method === 'cash' 
                        ? '<span class="badge bg-success">Tunai</span>' 
                        : '<span class="badge bg-primary">Transfer</span>';
                })
                ->addColumn('action', function ($s) {
                    return '<a href="' . route('otc-sales.print', $s->id) . '" target="_blank" class="btn btn-sm btn-outline-success me-1"><i class="bi bi-printer"></i> Struk</a>' .
                           '<a href="' . route('otc-sales.show', $s->id) . '" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i> Detail</a>';
                })
                ->rawColumns(['sale_number', 'payment_method', 'action'])
                ->make(true);
        }

        return view('otc-sales.index', compact('filterDate'));
    }

    /**
     * Tampilkan detail penjualan OTC.
     */
    public function show(OtcSale $otcSale)
    {
        $otcSale->load(['items.medicine', 'items.batch', 'cashier']);
        return view('otc-sales.show', compact('otcSale'));
    }

    /**
     * Tampilkan form penjualan bebas baru.
     */
    public function create()
    {
        $medicines = Medicine::where('is_active', true)->get();
        return view('otc-sales.create', compact('medicines'));
    }

    /**
     * Simpan transaksi penjualan bebas.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'items'          => 'required|array|min:1',
            'items.*.medicine_id' => 'required|exists:medicines,id',
            'items.*.quantity'    => 'required|integer|min:1',
            'payment_method' => 'required|in:cash,transfer',
            'paid_amount'    => 'required|numeric|min:0',
            'notes'          => 'nullable|string',
        ]);

        try {
            $otcSale = DB::transaction(function () use ($validated) {
                // 1. Hitung total amount & Validasi stok
                $totalAmount = 0;
                $itemsToProcess = [];

                foreach ($validated['items'] as $item) {
                    $medicine = Medicine::findOrFail($item['medicine_id']);
                    $subtotal = $item['quantity'] * $medicine->selling_price;
                    $totalAmount += $subtotal;

                    // Cek total stok tersedia
                    $totalStock = MedicineBatch::where('medicine_id', $medicine->id)
                        ->available()
                        ->sum('current_quantity');

                    if ($totalStock < $item['quantity']) {
                        throw new \Exception('Stok obat "' . $medicine->name . '" tidak mencukupi. Kebutuhan: ' . $item['quantity'] . ', Tersedia: ' . $totalStock);
                    }

                    $itemsToProcess[] = [
                        'medicine' => $medicine,
                        'quantity' => $item['quantity'],
                        'unit_price' => $medicine->selling_price,
                        'subtotal' => $subtotal,
                    ];
                }

                // Validasi jumlah bayar
                if ($validated['paid_amount'] < $totalAmount) {
                    throw new \Exception('Jumlah uang dibayarkan (Rp ' . number_format($validated['paid_amount'], 0, ',', '.') . ') kurang dari total tagihan (Rp ' . number_format($totalAmount, 0, ',', '.') . ').');
                }

                $changeAmount = $validated['paid_amount'] - $totalAmount;

                // 2. Buat record OtcSale
                $sale = OtcSale::create([
                    'sale_number'    => OtcSale::generateSaleNumber(),
                    'sale_date'      => now(),
                    'total_amount'   => $totalAmount,
                    'payment_method' => $validated['payment_method'],
                    'paid_amount'    => $validated['paid_amount'],
                    'change_amount'  => $changeAmount,
                    'cashier_id'     => auth()->id(),
                    'notes'          => $validated['notes'] ?? null,
                ]);

                // 3. Potong stok FIFO & Buat OtcSaleItem + StockMovement
                foreach ($itemsToProcess as $processItem) {
                    $remainingToDeduct = $processItem['quantity'];

                    $batches = MedicineBatch::where('medicine_id', $processItem['medicine']->id)
                        ->available()
                        ->fifo()
                        ->get();

                    foreach ($batches as $batch) {
                        if ($remainingToDeduct <= 0) {
                            break;
                        }

                        $deductQty = min($batch->current_quantity, $remainingToDeduct);

                        // Potong stok
                        $batch->decrement('current_quantity', $deductQty);

                        // Catat Stock Movement
                        StockMovement::create([
                            'medicine_id'       => $processItem['medicine']->id,
                            'medicine_batch_id' => $batch->id,
                            'movement_type'     => 'out',
                            'quantity'          => -$deductQty,
                            'reference_type'    => 'otc_sale',
                            'reference_id'      => $sale->id,
                            'notes'             => 'Penjualan bebas #' . $sale->sale_number,
                            'performed_by'      => auth()->id(),
                        ]);

                        // Catat Item Penjualan
                        OtcSaleItem::create([
                            'otc_sale_id'       => $sale->id,
                            'medicine_id'       => $processItem['medicine']->id,
                            'medicine_batch_id' => $batch->id,
                            'quantity'          => $deductQty,
                            'unit_price'        => $processItem['unit_price'],
                            'subtotal'          => $deductQty * $processItem['unit_price'],
                        ]);

                        $remainingToDeduct -= $deductQty;
                    }
                }

                // 4. Buat record Pembayaran (Payment) untuk kasir apotek
                $payment = Payment::create([
                    'payment_number' => Payment::generatePaymentNumber('pharmacy'),
                    'otc_sale_id'    => $sale->id,
                    'cashier_id'     => auth()->id(),
                    'cashier_type'   => 'pharmacy',
                    'payment_type'   => 'pharmacy',
                    'payment_method' => $validated['payment_method'],
                    'total_amount'   => $totalAmount,
                    'paid_amount'    => $validated['paid_amount'],
                    'change_amount'  => $changeAmount,
                    'payment_date'   => now(),
                    'notes'          => 'Pembayaran penjualan bebas #' . $sale->sale_number,
                ]);

                // Buat detail PaymentItem
                foreach ($sale->items as $saleItem) {
                    PaymentItem::create([
                        'payment_id'  => $payment->id,
                        'item_type'   => 'medicine',
                        'item_id'     => $saleItem->medicine_id,
                        'description' => $saleItem->medicine->name,
                        'quantity'    => $saleItem->quantity,
                        'unit_price'  => $saleItem->unit_price,
                        'subtotal'    => $saleItem->subtotal,
                    ]);
                }

                return $sale;
            });

            return redirect()
                ->route('otc-sales.index')
                ->with('success', 'Penjualan bebas #' . $otcSale->sale_number . ' berhasil disimpan. Silakan cetak struk pembayaran.');

        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    /**
     * Cetak Struk Penjualan Bebas (Thermal CSS).
     */
    public function print(OtcSale $otcSale)
    {
        $otcSale->load(['items.medicine', 'cashier']);
        return view('otc-sales.print', compact('otcSale'));
    }
}
