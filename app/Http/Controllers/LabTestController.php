<?php

namespace App\Http\Controllers;

use App\Models\LabTest;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class LabTestController extends Controller
{
    /**
     * Tampilkan daftar jenis pemeriksaan laboratorium.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $labTests = LabTest::query();

            return DataTables::of($labTests)
                ->editColumn('price', function ($labTest) {
                    return 'Rp ' . number_format($labTest->price, 0, ',', '.');
                })
                ->editColumn('is_active', function ($labTest) {
                    return $labTest->is_active
                        ? '<span class="badge bg-success">Aktif</span>'
                        : '<span class="badge bg-secondary">Nonaktif</span>';
                })
                ->addColumn('action', function ($labTest) {
                    return '
                        <div class="btn-group" role="group">
                            <a href="' . route('lab-tests.edit', $labTest->id) . '" class="btn btn-sm btn-warning text-white" title="Ubah">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                            <button type="button" class="btn btn-sm btn-danger delete-btn" data-id="' . $labTest->id . '" title="Hapus">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>';
                })
                ->rawColumns(['is_active', 'action'])
                ->make(true);
        }

        return view('lab-tests.index');
    }

    /**
     * Tampilkan form tambah jenis tes lab baru.
     */
    public function create()
    {
        return view('lab-tests.create');
    }

    /**
     * Simpan jenis tes lab baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'code'         => 'required|string|max:20|unique:lab_tests,code',
            'name'         => 'required|string|max:100',
            'unit'         => 'nullable|string|max:50',
            'normal_range' => 'nullable|string|max:100',
            'price'        => 'required|numeric|min:0',
            'is_active'    => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');

        $labTest = LabTest::create($validated);

        return redirect()
            ->route('lab-tests.index')
            ->with('success', 'Jenis tes lab "' . $labTest->name . '" berhasil ditambahkan.');
    }

    /**
     * Tampilkan form edit jenis tes lab.
     */
    public function edit(LabTest $labTest)
    {
        return view('lab-tests.edit', compact('labTest'));
    }

    /**
     * Update data jenis tes lab.
     */
    public function update(Request $request, LabTest $labTest)
    {
        $validated = $request->validate([
            'code'         => 'required|string|max:20|unique:lab_tests,code,' . $labTest->id,
            'name'         => 'required|string|max:100',
            'unit'         => 'nullable|string|max:50',
            'normal_range' => 'nullable|string|max:100',
            'price'        => 'required|numeric|min:0',
            'is_active'    => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');

        $labTest->update($validated);

        return redirect()
            ->route('lab-tests.index')
            ->with('success', 'Data tes lab "' . $labTest->name . '" berhasil diperbarui.');
    }

    /**
     * Hapus jenis tes lab.
     */
    public function destroy(LabTest $labTest)
    {
        // Cek apakah sudah digunakan di hasil lab
        if ($labTest->labResults()->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Tes lab tidak dapat dihapus karena sudah memiliki hasil pemeriksaan. Nonaktifkan saja.'
            ], 422);
        }

        $labTest->delete();

        return response()->json([
            'success' => true,
            'message' => 'Jenis tes lab berhasil dihapus.'
        ]);
    }
}
