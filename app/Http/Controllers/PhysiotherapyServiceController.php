<?php

namespace App\Http\Controllers;

use App\Models\PhysiotherapyService;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class PhysiotherapyServiceController extends Controller
{
    /**
     * Tampilkan daftar layanan fisioterapi.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $services = PhysiotherapyService::query();

            return DataTables::of($services)
                ->addIndexColumn()
                ->editColumn('price', function ($service) {
                    return 'Rp ' . number_format($service->price, 0, ',', '.');
                })
                ->editColumn('is_active', function ($service) {
                    return $service->is_active
                        ? '<span class="badge bg-success">Aktif</span>'
                        : '<span class="badge bg-secondary">Nonaktif</span>';
                })
                ->addColumn('action', function ($service) {
                    return '
                        <div class="btn-group" role="group">
                            <a href="' . route('physiotherapy-services.edit', $service->id) . '" class="btn btn-sm btn-warning text-white" title="Ubah">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                            <button type="button" class="btn btn-sm btn-danger delete-btn" data-id="' . $service->id . '" title="Hapus">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>';
                })
                ->rawColumns(['is_active', 'action'])
                ->make(true);
        }

        return view('physiotherapy-services.index');
    }

    /**
     * Tampilkan form tambah layanan fisioterapi baru.
     */
    public function create()
    {
        return view('physiotherapy-services.create');
    }

    /**
     * Simpan layanan fisioterapi baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'      => 'required|string|max:100',
            'price'     => 'required|numeric|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');

        $service = PhysiotherapyService::create($validated);

        return redirect()
            ->route('physiotherapy-services.index')
            ->with('success', 'Layanan fisioterapi "' . $service->name . '" berhasil ditambahkan.');
    }

    /**
     * Tampilkan form edit layanan fisioterapi.
     */
    public function edit(PhysiotherapyService $physiotherapyService)
    {
        return view('physiotherapy-services.edit', compact('physiotherapyService'));
    }

    /**
     * Update data layanan fisioterapi.
     */
    public function update(Request $request, PhysiotherapyService $physiotherapyService)
    {
        $validated = $request->validate([
            'name'      => 'required|string|max:100',
            'price'     => 'required|numeric|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');

        $physiotherapyService->update($validated);

        return redirect()
            ->route('physiotherapy-services.index')
            ->with('success', 'Layanan fisioterapi "' . $physiotherapyService->name . '" berhasil diperbarui.');
    }

    /**
     * Hapus layanan fisioterapi.
     */
    public function destroy(PhysiotherapyService $physiotherapyService)
    {
        // Cek apakah sudah digunakan di rekaman fisioterapi
        if ($physiotherapyService->records()->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Layanan fisioterapi tidak dapat dihapus karena sudah memiliki rekaman. Nonaktifkan saja.'
            ], 422);
        }

        $physiotherapyService->delete();

        return response()->json([
            'success' => true,
            'message' => 'Layanan fisioterapi berhasil dihapus.'
        ]);
    }
}
