<?php

namespace App\Http\Controllers;

use App\Models\Prescription;
use App\Models\PrescriptionItem;
use App\Models\Visit;
use App\Models\Medicine;
use App\Models\MedicineBatch;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PrescriptionController extends Controller
{
    /**
     * Tampilkan daftar resep masuk.
     */
    public function index(Request $request)
    {
        $filterDate = $request->get('date', today()->toDateString());

        if ($request->ajax()) {
            $prescriptions = Prescription::with(['patient', 'visit.queue'])
                ->whereDate('created_at', $filterDate)
                ->orderBy('created_at', 'desc');

            return DataTables::of($prescriptions)
                ->addIndexColumn()
                ->editColumn('prescription_number', function ($p) {
                    return '<span class="fw-bold text-primary">' . $p->prescription_number . '</span>';
                })
                ->editColumn('status', function ($p) {
                    $class = match ($p->status) {
                        'pending'    => 'bg-secondary',
                        'ready'      => 'bg-warning text-dark',
                        'processing' => 'bg-info text-white',
                        'dispensed'  => 'bg-success',
                        default      => 'bg-secondary',
                    };
                    $label = match ($p->status) {
                        'pending'    => 'Belum Diisi',
                        'ready'      => 'Tunggu Pembayaran',
                        'processing' => 'Sudah Bayar / Disiapkan',
                        'dispensed'  => 'Sudah Diserahkan',
                        default      => ucfirst($p->status),
                    };
                    return '<span class="badge ' . $class . '">' . $label . '</span>';
                })
                ->addColumn('queue_num', function ($p) {
                    return $p->visit && $p->visit->queue
                        ? '<span class="fw-bold">#' . $p->visit->queue->queue_number . '</span>'
                        : '<span class="text-muted">—</span>';
                })
                ->addColumn('action', function ($p) {
                    $buttons = '';
                    if ($p->status === 'pending') {
                        $buttons .= '<a href="' . route('prescriptions.edit', $p->id) . '" class="btn btn-sm btn-primary me-1"><i class="bi bi-pencil-square"></i> Isi Resep</a>';
                    } else {
                        $buttons .= '<a href="' . route('prescriptions.show', $p->id) . '" class="btn btn-sm btn-outline-primary me-1"><i class="bi bi-eye"></i> Detail</a>';
                    }

                    if ($p->status === 'processing') {
                        $buttons .= '<button class="btn btn-sm btn-success dispense-btn" data-id="' . $p->id . '"><i class="bi bi-check-circle"></i> Serahkan Obat</button>';
                    }
                    return $buttons ?: '<span class="text-muted">—</span>';
                })
                ->rawColumns(['prescription_number', 'status', 'queue_num', 'action'])
                ->make(true);
        }

        return view('prescriptions.index', compact('filterDate'));
    }

    /**
     * Tampilkan detail resep.
     */
    public function show(Prescription $prescription)
    {
        $prescription->load([
            'patient',
            'visit.queue',
            'dispenser',
            // Obat jadi
            'items' => function ($q) {
                $q->where('item_type', PrescriptionItem::TYPE_REGULAR);
            },
            'items.medicine',
            'items.batch',
            // Kelompok racikan beserta komponen-komponennya
            'racikanGroups.racikanItems.medicine',
            'racikanGroups.racikanItems.batch',
        ]);

        return view('prescriptions.show', compact('prescription'));
    }

    /**
     * Tampilkan form untuk menginput item resep obat.
     */
    public function edit(Prescription $prescription)
    {
        $prescription->load(['patient', 'visit']);

        // Ambil semua obat aktif (jadi, racikan, suntik) beserta total stok
        $medicines = Medicine::where('is_active', true)
            ->withSum(['batches as total_stock' => function ($q) {
                $q->where('current_quantity', '>', 0)
                  ->where('expiry_date', '>=', today());
            }], 'current_quantity')
            ->orderBy('name')
            ->get();

        return view('prescriptions.edit', compact('prescription', 'medicines'));
    }

    /**
     * Simpan item-item resep obat (obat jadi + racikan).
     *
     * Request structure:
     * items[] = [
     *   { type: 'regular', medicine_id, quantity, dosage_instructions, notes }
     *   {
     *     type: 'racikan',
     *     racikan_name,
     *     racikan_count,
     *     dosage_instructions,
     *     notes,
     *     components: [
     *       { medicine_id, qty_per_racikan },
     *       ...
     *     ]
     *   }
     * ]
     */
    public function update(Request $request, Prescription $prescription)
    {
        $request->validate([
            'items'                            => 'required|array|min:1',
            'items.*.type'                     => 'required|in:regular,racikan',

            // Validasi obat jadi
            'items.*.medicine_id'              => 'nullable|exists:medicines,id',
            'items.*.quantity'                 => 'nullable|integer|min:1',
            'items.*.dosage_instructions'      => 'nullable|string|max:255',
            'items.*.notes'                    => 'nullable|string',

            // Validasi racikan
            'items.*.racikan_name'             => 'nullable|string|max:100',
            'items.*.racikan_count'            => 'nullable|integer|min:1',
            'items.*.components'               => 'nullable|array|min:1',
            'items.*.components.*.medicine_id' => 'nullable|exists:medicines,id',
            // quantity = total bahan keseluruhan (misal: 10 tablet Paracetamol untuk seluruh racikan)
            'items.*.components.*.quantity'    => 'nullable|integer|min:1',
        ]);

        // Validasi manual per tipe
        foreach ($request->items as $i => $item) {
            if ($item['type'] === 'regular') {
                if (empty($item['medicine_id'])) {
                    return back()->withErrors(["items.{$i}.medicine_id" => 'Pilih obat untuk item ' . ($i + 1)])->withInput();
                }
                if (empty($item['quantity']) || $item['quantity'] < 1) {
                    return back()->withErrors(["items.{$i}.quantity" => 'Jumlah obat harus diisi untuk item ' . ($i + 1)])->withInput();
                }
                if (empty($item['dosage_instructions'])) {
                    return back()->withErrors(["items.{$i}.dosage_instructions" => 'Aturan pakai harus diisi untuk item ' . ($i + 1)])->withInput();
                }
            } elseif ($item['type'] === 'racikan') {
                if (empty($item['racikan_name'])) {
                    return back()->withErrors(["items.{$i}.racikan_name" => 'Nama racikan harus diisi'])->withInput();
                }
                if (empty($item['racikan_count']) || $item['racikan_count'] < 1) {
                    return back()->withErrors(["items.{$i}.racikan_count" => 'Jumlah kapsul harus diisi'])->withInput();
                }
                if (empty($item['dosage_instructions'])) {
                    return back()->withErrors(["items.{$i}.dosage_instructions" => 'Aturan pakai racikan harus diisi'])->withInput();
                }
                if (empty($item['components']) || count($item['components']) < 1) {
                    return back()->withErrors(["items.{$i}.components" => 'Tambahkan minimal 1 bahan untuk racikan "' . $item['racikan_name'] . '"'])->withInput();
                }
                foreach ($item['components'] as $ci => $comp) {
                    if (empty($comp['medicine_id'])) {
                        return back()->withErrors(["items.{$i}.components.{$ci}.medicine_id" => 'Pilih bahan obat racikan'])->withInput();
                    }
                    if (empty($comp['quantity']) || $comp['quantity'] < 1) {
                        return back()->withErrors(["items.{$i}.components.{$ci}.quantity" => 'Jumlah total bahan harus diisi (misal: 10 tablet)'])->withInput();
                    }
                }
            }
        }

        DB::transaction(function () use ($prescription, $request) {
            // Hapus semua item lama
            $prescription->items()->delete();

            foreach ($request->items as $item) {
                if ($item['type'] === 'regular') {
                    // ── Obat Jadi ──────────────────────────────────────────────
                    $medicine = Medicine::findOrFail($item['medicine_id']);

                    PrescriptionItem::create([
                        'prescription_id'     => $prescription->id,
                        'item_type'           => PrescriptionItem::TYPE_REGULAR,
                        'medicine_id'         => $medicine->id,
                        'quantity'            => (int) $item['quantity'],
                        'unit_price'          => $medicine->selling_price,
                        'subtotal'            => $medicine->selling_price * (int) $item['quantity'],
                        'dosage_instructions' => $item['dosage_instructions'],
                        'notes'               => $item['notes'] ?? null,
                    ]);

                } elseif ($item['type'] === 'racikan') {
                    // ── Obat Racikan ───────────────────────────────────────────
                    //
                    // Konsep: dokter menulis total bahan yang digunakan untuk SELURUH racikan.
                    // Contoh: Paracetamol 10 tab + Tramadol 10 tab → digerus → dijadikan 15 kapsul.
                    // Stok dipotong sesuai total bahan (10 tab Paracetamol, 10 tab Tramadol).
                    // racikan_count (15 kapsul) hanya sebagai informasi label pada kemasan.

                    $racikanCount = (int) $item['racikan_count'];
                    $components   = $item['components'] ?? [];

                    // Total harga bahan = Σ(harga_bahan × total_qty_bahan)
                    $totalHargaBahan = 0;
                    foreach ($components as $comp) {
                        $compMed          = Medicine::findOrFail($comp['medicine_id']);
                        $totalHargaBahan += $compMed->selling_price * (int) $comp['quantity'];
                    }

                    // Buat baris header kelompok racikan
                    $group = PrescriptionItem::create([
                        'prescription_id'     => $prescription->id,
                        'item_type'           => PrescriptionItem::TYPE_RACIKAN_GROUP,
                        'racikan_name'        => $item['racikan_name'],
                        'racikan_count'       => $racikanCount,   // jumlah kapsul (label saja)
                        'medicine_id'         => null,
                        'quantity'            => $racikanCount,
                        'unit_price'          => $racikanCount > 0 ? round($totalHargaBahan / $racikanCount, 2) : 0,
                        'subtotal'            => $totalHargaBahan,
                        'dosage_instructions' => $item['dosage_instructions'],
                        'notes'               => $item['notes'] ?? null,
                    ]);

                    // Buat baris untuk setiap bahan racikan
                    foreach ($components as $comp) {
                        $compMed   = Medicine::findOrFail($comp['medicine_id']);
                        $totalQty  = (int) $comp['quantity']; // total bahan yang digunakan → jumlah yang dipotong stok

                        PrescriptionItem::create([
                            'prescription_id'     => $prescription->id,
                            'item_type'           => PrescriptionItem::TYPE_RACIKAN_ITEM,
                            'racikan_group_id'    => $group->id,
                            'medicine_id'         => $compMed->id,
                            'racikan_count'       => $racikanCount,
                            'qty_per_racikan'     => null, // tidak relevan; total bahan langsung di 'quantity'
                            'quantity'            => $totalQty,       // jumlah yang akan dipotong stok
                            'unit_price'          => $compMed->selling_price,
                            'subtotal'            => $compMed->selling_price * $totalQty,
                            'dosage_instructions' => null,
                            'notes'               => null,
                        ]);
                    }
                }
            }

            // Update status resep ke ready
            $prescription->update(['status' => 'ready']);

            // Update status kunjungan ke at_pharmacy
            $prescription->visit->update(['status' => Visit::STATUS_AT_PHARMACY]);
        });

        return redirect()
            ->route('prescriptions.index')
            ->with('success', 'Resep obat #' . $prescription->prescription_number . ' berhasil diisi dan siap diserahkan.');
    }

    /**
     * Serahkan obat (Dispense) dengan metode FIFO.
     * Mendukung obat jadi dan komponen obat racikan.
     */
    public function dispense(Prescription $prescription)
    {
        if ($prescription->status !== 'processing') {
            return response()->json([
                'success' => false,
                'message' => 'Resep ini tidak dalam status diproses (belum dibayar).'
            ], 422);
        }

        try {
            DB::transaction(function () use ($prescription) {
                // Ambil semua item yang perlu dipotong stoknya:
                // - TYPE_REGULAR: obat jadi biasa
                // - TYPE_RACIKAN_ITEM: komponen bahan racikan
                $dispensableItems = $prescription->items()
                    ->dispensable()
                    ->with('medicine')
                    ->get();

                // 1. Validasi kecukupan stok sebelum pemotongan
                foreach ($dispensableItems as $item) {
                    $totalStock = MedicineBatch::where('medicine_id', $item->medicine_id)
                        ->available()
                        ->sum('current_quantity');

                    if ($totalStock < $item->quantity) {
                        $keterangan = $item->item_type === PrescriptionItem::TYPE_RACIKAN_ITEM
                            ? ' (bahan racikan "' . ($item->racikanGroup->racikan_name ?? '') . '")'
                            : '';

                        throw new \Exception(
                            'Stok obat "' . $item->medicine->name . '"' . $keterangan .
                            ' tidak mencukupi. Kebutuhan: ' . $item->quantity .
                            ', Stok tersedia: ' . $totalStock
                        );
                    }
                }

                // 2. Potong stok dengan FIFO (First Expired First Out)
                foreach ($dispensableItems as $item) {
                    $remainingToDeduct = $item->quantity;

                    $batches = MedicineBatch::where('medicine_id', $item->medicine_id)
                        ->available()
                        ->fifo()
                        ->get();

                    $isFirstBatch = true;

                    foreach ($batches as $batch) {
                        if ($remainingToDeduct <= 0) break;

                        $deductQty = min($batch->current_quantity, $remainingToDeduct);

                        // Potong stok batch
                        $batch->decrement('current_quantity', $deductQty);

                        // Catat Stock Movement
                        StockMovement::create([
                            'medicine_id'       => $item->medicine_id,
                            'medicine_batch_id' => $batch->id,
                            'movement_type'     => 'out',
                            'quantity'          => -$deductQty,
                            'reference_type'    => 'prescription',
                            'reference_id'      => $prescription->id,
                            'notes'             => 'Pengeluaran resep #' . $prescription->prescription_number .
                                                   ($item->item_type === PrescriptionItem::TYPE_RACIKAN_ITEM
                                                       ? ' (racikan: ' . ($item->racikanGroup->racikan_name ?? '') . ')'
                                                       : ''),
                            'performed_by'      => auth()->id(),
                        ]);

                        if ($isFirstBatch) {
                            $item->update([
                                'medicine_batch_id' => $batch->id,
                                'quantity'          => $deductQty,
                                'subtotal'          => $deductQty * $item->unit_price,
                            ]);
                            $isFirstBatch = false;
                        } else {
                            // Split ke baris baru untuk pencatatan multi-batch
                            PrescriptionItem::create([
                                'prescription_id'     => $prescription->id,
                                'item_type'           => $item->item_type,
                                'racikan_group_id'    => $item->racikan_group_id,
                                'qty_per_racikan'     => $item->qty_per_racikan,
                                'racikan_count'       => $item->racikan_count,
                                'medicine_id'         => $item->medicine_id,
                                'medicine_batch_id'   => $batch->id,
                                'quantity'            => $deductQty,
                                'unit_price'          => $item->unit_price,
                                'subtotal'            => $deductQty * $item->unit_price,
                                'dosage_instructions' => $item->dosage_instructions,
                                'notes'               => $item->notes,
                            ]);
                        }

                        $remainingToDeduct -= $deductQty;
                    }
                }

                // 3. Update status resep
                $prescription->update([
                    'status'       => 'dispensed',
                    'dispensed_by' => auth()->id(),
                    'dispensed_at' => now(),
                ]);

                // 4. Update status kunjungan ke completed
                $prescription->visit->update(['status' => Visit::STATUS_COMPLETED]);
            });

            return response()->json([
                'success' => true,
                'message' => 'Obat berhasil diserahkan dan stok dipotong sesuai FIFO.'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);
        }
    }
}
