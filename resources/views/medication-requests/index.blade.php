@extends('layouts.app')

@section('title', 'Permintaan Obat')
@section('header', 'Permintaan Obat (Non-Pemeriksaan)')

@section('actions')
<button type="button" class="btn btn-primary rounded-3 fw-semibold" data-bs-toggle="modal" data-bs-target="#createRequestModal">
    <i class="bi bi-plus-lg me-2"></i>Daftar Permintaan Baru
</button>
@endsection

@section('content')
{{-- Filter Tanggal --}}
<div class="card border-0 shadow-sm rounded-4 bg-white mb-4">
    <div class="card-body p-3">
        <form method="GET" action="{{ route('medication-requests.index') }}" class="row align-items-end g-3">
            <div class="col-auto">
                <label class="form-label text-secondary fw-semibold mb-1">Tanggal</label>
                <input type="date" class="form-control" name="date" value="{{ $filterDate }}">
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-outline-primary rounded-3">
                    <i class="bi bi-funnel me-1"></i>Filter
                </button>
            </div>
            <div class="col-auto">
                <a href="{{ route('medication-requests.index', ['date' => today()->toDateString()]) }}" class="btn btn-outline-secondary rounded-3">
                    <i class="bi bi-calendar-event me-1"></i>Hari Ini
                </a>
            </div>
        </form>
    </div>
</div>

{{-- Tabel Permintaan Obat --}}
<div class="card border-0 shadow-sm rounded-4 bg-white">
    <div class="card-body p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th style="width: 50px;">No.</th>
                        <th>No. RM</th>
                        <th>Nama Pasien</th>
                        <th>Catatan Permintaan</th>
                        <th>Keputusan Dokter</th>
                        <th>Catatan Dokter</th>
                        <th class="text-end" style="width: 150px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($requests as $index => $req)
                        <tr>
                            <td class="text-muted">{{ $index + 1 }}</td>
                            <td>
                                <a href="{{ route('patients.show', $req->patient_id) }}" class="fw-semibold text-decoration-none">
                                    {{ $req->patient->medical_record_number }}
                                </a>
                            </td>
                            <td>
                                <div class="fw-semibold text-dark">{{ $req->patient->name }}</div>
                                <div class="text-muted small">{{ $req->patient->phone }}</div>
                            </td>
                            <td>{{ $req->request_notes ?? '—' }}</td>
                            <td>
                                @if($req->doctor_decision === 'pending')
                                    <span class="badge bg-secondary">Menunggu Keputusan</span>
                                @elseif($req->doctor_decision === 'approved')
                                    <span class="badge bg-success">Disetujui</span>
                                @elseif($req->doctor_decision === 'rejected')
                                    <span class="badge bg-danger">Ditolak</span>
                                @elseif($req->doctor_decision === 'suggest_examination')
                                    <span class="badge bg-warning text-dark">Disarankan Periksa</span>
                                @endif
                            </td>
                            <td>{{ $req->doctor_notes ?? '—' }}</td>
                            <td class="text-end">
                                @if($req->doctor_decision === 'pending')
                                    <button type="button" class="btn btn-sm btn-outline-primary rounded-3 decide-btn" 
                                            data-id="{{ $req->id }}" 
                                            data-name="{{ $req->patient->name }}"
                                            data-bs-toggle="modal" 
                                            data-bs-target="#decideModal">
                                        <i class="bi bi-check-circle me-1"></i>Keputusan
                                    </button>
                                @else
                                    <span class="text-muted small">Selesai pada {{ $req->decided_at->translatedFormat('H:i') }}</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">
                                <i class="bi bi-file-earmark-medical fs-3 mb-2 d-block"></i>
                                Belum ada data permintaan obat untuk tanggal ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Modal Buat Permintaan Baru --}}
<div class="modal fade" id="createRequestModal" tabindex="-1" aria-labelledby="createRequestModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content rounded-4 border-0 shadow-lg">
            <div class="modal-header border-0 pt-4 px-4">
                <h5 class="modal-title fw-bold" id="createRequestModalLabel">Daftar Permintaan Obat Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('medication-requests.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    {{-- Cari Pasien --}}
                    <div class="mb-3 position-relative">
                        <label for="patient-search-req" class="form-label text-secondary fw-semibold">Cari Pasien Terdaftar</label>
                        <input type="text" class="form-control" id="patient-search-req" placeholder="Ketik nama, NIK, atau No. RM pasien..." autocomplete="off" required>
                        <input type="hidden" name="patient_id" id="patient_id_req">
                        <div id="patient-results-req" class="list-group position-absolute w-100 shadow-sm mt-1" style="z-index: 1060; display: none; max-height: 200px; overflow-y: auto;"></div>
                        
                        <div id="selected-patient-req" class="mt-2" style="display: none;">
                            <div class="alert alert-success py-2 px-3 d-flex align-items-center justify-content-between mb-0">
                                <span><i class="bi bi-person-check-fill me-2"></i><strong id="selected-patient-text-req"></strong></span>
                                <button type="button" class="btn btn-sm btn-outline-danger" id="clear-patient-req"><i class="bi bi-x-lg"></i></button>
                            </div>
                        </div>
                    </div>

                    {{-- Catatan Obat yang Diminta --}}
                    <div class="mb-3">
                        <label for="request_notes" class="form-label text-secondary fw-semibold">Obat yang Diminta & Keluhan Singkat</label>
                        <textarea class="form-control" name="request_notes" id="request_notes" rows="3" placeholder="Contoh: Paracetamol 500mg 10 tablet karena pusing..." required></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button type="button" class="btn btn-outline-secondary rounded-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-3 px-4 fw-semibold">Kirim Permintaan</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal Keputusan Dokter --}}
<div class="modal fade" id="decideModal" tabindex="-1" aria-labelledby="decideModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content rounded-4 border-0 shadow-lg">
            <div class="modal-header border-0 pt-4 px-4">
                <h5 class="modal-title fw-bold" id="decideModalLabel">Input Keputusan Dokter</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="decideForm" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <p class="mb-3">Tentukan hasil konsultasi dokter untuk permintaan obat pasien <strong id="patient-name-span"></strong>.</p>
                    
                    <div class="mb-3">
                        <label for="doctor_decision" class="form-label text-secondary fw-semibold">Keputusan</label>
                        <select class="form-select" name="doctor_decision" id="doctor_decision" required>
                            <option value="approved">Disetujui (Buat Resep Obat)</option>
                            <option value="rejected">Ditolak</option>
                            <option value="suggest_examination">Disarankan Pemeriksaan Langsung (Masuk Antrian)</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="doctor_notes" class="form-label text-secondary fw-semibold">Catatan / Rekomendasi Dokter</label>
                        <textarea class="form-control" name="doctor_notes" id="doctor_notes" rows="3" placeholder="Tulis instruksi atau alasan keputusan dokter..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button type="button" class="btn btn-outline-secondary rounded-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-3 px-4 fw-semibold">Simpan Keputusan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('js')
<script>
$(document).ready(function() {
    let searchTimeout;

    // Autocomplete pencarian pasien
    $('#patient-search-req').on('input', function() {
        clearTimeout(searchTimeout);
        var q = $(this).val();

        if (q.length < 2) {
            $('#patient-results-req').hide().empty();
            return;
        }

        searchTimeout = setTimeout(function() {
            $.getJSON("{{ route('queues.search-patient') }}", { q: q }, function(data) {
                var $results = $('#patient-results-req').empty();
                if (data.length === 0) {
                    $results.append('<div class="list-group-item text-muted fst-italic">Pasien tidak ditemukan.</div>');
                } else {
                    data.forEach(function(p) {
                        $results.append(
                            '<a href="#" class="list-group-item list-group-item-action req-patient-option" ' +
                            'data-id="' + p.id + '" data-name="' + p.name + '" data-rm="' + p.medical_record_number + '">' +
                            '<strong>' + p.medical_record_number + '</strong> — ' + p.name +
                            '</a>'
                        );
                    });
                }
                $results.show();
            });
        }, 300);
    });

    // Pilih pasien
    $(document).on('click', '.req-patient-option', function(e) {
        e.preventDefault();
        var id   = $(this).data('id');
        var name = $(this).data('name');
        var rm   = $(this).data('rm');

        $('#patient_id_req').val(id);
        $('#selected-patient-text-req').text(rm + ' — ' + name);
        $('#selected-patient-req').show();
        $('#patient-results-req').hide().empty();
        $('#patient-search-req').val('').prop('required', false);
    });

    // Hapus pilihan pasien
    $('#clear-patient-req').on('click', function() {
        $('#patient_id_req').val('');
        $('#selected-patient-req').hide();
        $('#selected-patient-text-req').text('');
        $('#patient-search-req').prop('required', true);
    });

    // Sembunyikan hasil pencarian saat klik di luar
    $(document).on('click', function(e) {
        if (!$(e.target).closest('#patient-search-req, #patient-results-req').length) {
            $('#patient-results-req').hide();
        }
    });

    // Setup action untuk modal keputusan dokter
    $('.decide-btn').on('click', function() {
        var id = $(this).data('id');
        var name = $(this).data('name');

        $('#patient-name-span').text(name);
        $('#decideForm').attr('action', "/medication-requests/" + id + "/decide");
    });
});
</script>
@endpush
