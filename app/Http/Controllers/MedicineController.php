<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class MedicineController extends Controller
{
    /**
     * Tampilkan daftar obat.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $medicines = Medicine::query();

            return DataTables::of($medicines)
                ->addColumn('total_stock', function ($medicine) {
                    $stock = $medicine->total_stock;
                    if ($stock <= $medicine->minimum_stock) {
                        return '<span class="badge bg-danger fw-bold">' . $stock . '</span>';
                    }
                    return '<span class="badge bg-success fw-bold">' . $stock . '</span>';
                })
                ->addColumn('action', function ($medicine) {
                    return '
                        <div class="btn-group" role="group">
                            <a href="' . route('medicines.show', $medicine->id) . '" class="btn btn-sm btn-info text-white" title="Detail & Stok"><i class="bi bi-box-seam"></i></a>
                            <a href="' . route('medicines.edit', $medicine->id) . '" class="btn btn-sm btn-warning text-white" title="Ubah Obat"><i class="bi bi-pencil-square"></i></a>
                            <button type="button" class="btn btn-sm btn-danger delete-btn" data-id="' . $medicine->id . '" title="Hapus"><i class="bi bi-trash"></i></button>
                        </div>';
                })
                ->editColumn('selling_price', function ($medicine) {
                    return 'Rp ' . number_format($medicine->selling_price, 0, ',', '.');
                })
                ->editColumn('type', function ($medicine) {
                    return $medicine->type_label;
                })
                ->rawColumns(['total_stock', 'action'])
                ->make(true);
        }

        return view('medicines.index');
    }

    /**
     * Tampilkan form tambah obat baru.
     */
    public function create()
    {
        return view('medicines.create');
    }

    /**
     * Simpan obat baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'code'          => 'required|string|max:20|unique:medicines,code',
            'name'          => 'required|string|max:100',
            'type'          => 'required|in:jadi,racikan,suntik',
            'unit'          => 'required|string|max:30',
            'selling_price' => 'required|numeric|min:0',
            'minimum_stock' => 'required|integer|min:0',
            'description'   => 'nullable|string',
        ]);

        $medicine = Medicine::create($validated);

        return redirect()
            ->route('medicines.index')
            ->with('success', 'Obat ' . $medicine->name . ' berhasil ditambahkan.');
    }

    /**
     * Tampilkan detail obat, batch aktif, dan histori pergerakan stok.
     */
    public function show(Medicine $medicine)
    {
        $medicine->load([
            'batches' => function ($q) {
                $q->orderBy('expiry_date', 'asc');
            },
            'stockMovements' => function ($q) {
                $q->with('performer')->latest();
            }
        ]);

        return view('medicines.show', compact('medicine'));
    }

    /**
     * Tampilkan form edit obat.
     */
    public function edit(Medicine $medicine)
    {
        return view('medicines.edit', compact('medicine'));
    }

    /**
     * Update data obat.
     */
    public function update(Request $request, Medicine $medicine)
    {
        $validated = $request->validate([
            'code'          => 'required|string|max:20|unique:medicines,code,' . $medicine->id,
            'name'          => 'required|string|max:100',
            'type'          => 'required|in:jadi,racikan,suntik',
            'unit'          => 'required|string|max:30',
            'selling_price' => 'required|numeric|min:0',
            'minimum_stock' => 'required|integer|min:0',
            'description'   => 'nullable|string',
        ]);

        $medicine->update($validated);

        return redirect()
            ->route('medicines.show', $medicine->id)
            ->with('success', 'Data obat berhasil diperbarui.');
    }

    /**
     * Hapus obat secara soft delete.
     */
    public function destroy(Medicine $medicine)
    {
        $medicine->delete();

        return response()->json([
            'success' => true,
            'message' => 'Obat berhasil dihapus (Soft Delete).'
        ]);
    }
}
