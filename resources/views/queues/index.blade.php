@extends('layouts.app')

@section('title', 'Antrian Hari Ini')
@section('header', 'Manajemen Antrian Kunjungan')

@section('actions')
<button type="button" class="btn btn-primary rounded-3 fw-semibold" data-bs-toggle="modal" data-bs-target="#walkInModal">
    <i class="bi bi-person-plus me-2"></i>Pendaftaran Walk-In
</button>
@endsection

@section('content')
{{-- Statistik Antrian --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-2">
        <div class="card border-0 shadow-sm rounded-4 bg-white text-center p-3 h-100">
            <div class="text-secondary fw-semibold mb-1">Total Antrian</div>
            <div class="fs-2 fw-bold text-dark">{{ $stats['total'] }}</div>
        </div>
    </div>
    <div class="col-6 col-lg-2">
        <div class="card border-0 shadow-sm rounded-4 bg-white text-center p-3 h-100 border-start border-primary border-4">
            <div class="text-primary fw-semibold mb-1">Menunggu</div>
            <div class="fs-2 fw-bold text-primary">{{ $stats['waiting'] }}</div>
        </div>
    </div>
    <div class="col-6 col-lg-2">
        <div class="card border-0 shadow-sm rounded-4 bg-white text-center p-3 h-100 border-start border-warning border-4">
            <div class="text-warning fw-semibold mb-1">Dipanggil</div>
            <div class="fs-2 fw-bold text-warning">{{ $stats['called'] }}</div>
        </div>
    </div>
    <div class="col-6 col-lg-2">
        <div class="card border-0 shadow-sm rounded-4 bg-white text-center p-3 h-100 border-start border-info border-4">
            <div class="text-info fw-semibold mb-1">Dilayani</div>
            <div class="fs-2 fw-bold text-info">{{ $stats['serving'] }}</div>
        </div>
    </div>
    <div class="col-6 col-lg-2">
        <div class="card border-0 shadow-sm rounded-4 bg-white text-center p-3 h-100 border-start border-success border-4">
            <div class="text-success fw-semibold mb-1">Selesai</div>
            <div class="fs-2 fw-bold text-success">{{ $stats['done'] }}</div>
        </div>
    </div>
    <div class="col-6 col-lg-2">
        <div class="card border-0 shadow-sm rounded-4 bg-white text-center p-3 h-100 border-start border-secondary border-4">
            <div class="text-secondary fw-semibold mb-1">Dilewati</div>
            <div class="fs-2 fw-bold text-secondary">{{ $stats['skipped'] }}</div>
        </div>
    </div>
</div>

<div class="row g-4">
    {{-- Antrian Aktif --}}
    <div class="col-12 col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 bg-white h-100">
            <div class="card-header bg-white border-0 pt-4 px-4">
                <h5 class="fw-bold mb-0 text-dark">Sedang Dilayani</h5>
                <small class="text-muted">Status panggilan saat ini</small>
            </div>
            <div class="card-body px-4 pb-4 d-flex flex-column align-items-center justify-content-center text-center">
                @if($currentServing)
                    <div class="bg-light rounded-circle d-flex align-items-center justify-content-center mb-3" style="width: 120px; height: 120px;">
                        <span class="fs-1 fw-bold text-primary">#{{ $currentServing->queue_number }}</span>
                    </div>
                    <h5 class="fw-bold mb-1 text-dark">{{ $currentServing->visit->patient->name }}</h5>
                    <p class="text-muted mb-3">{{ $currentServing->visit->patient->medical_record_number }}</p>
                    
                    <span class="badge {{ $currentServing->status === 'called' ? 'bg-warning text-dark' : 'bg-info' }} px-3 py-2 rounded-pill fw-semibold mb-4">
                        {{ $currentServing->status === 'called' ? 'Dipanggil' : 'Sedang Dilayani' }}
                    </span>

                    <div class="d-flex gap-2 w-100">
                        @if($currentServing->status === 'called')
                            <button type="button" class="btn btn-info text-white rounded-3 w-100 fw-semibold serve-btn" data-id="{{ $currentServing->id }}">
                                <i class="bi bi-play-fill me-1"></i>Mulai Layani
                            </button>
                        @endif
                        <button type="button" class="btn btn-success rounded-3 w-100 fw-semibold done-btn" data-id="{{ $currentServing->id }}">
                            <i class="bi bi-check-circle me-1"></i>Selesai
                        </button>
                    </div>
                @else
                    <div class="bg-light rounded-circle d-flex align-items-center justify-content-center mb-3 text-muted" style="width: 120px; height: 120px;">
                        <i class="bi bi-megaphone fs-1"></i>
                    </div>
                    <h6 class="text-secondary fw-semibold mb-1">Tidak ada panggilan aktif</h6>
                    <p class="text-muted small">Panggil pasien di list antrian untuk mulai</p>
                @endif
            </div>
        </div>
    </div>

    {{-- Daftar Antrian --}}
    <div class="col-12 col-lg-8">
        <div class="card border-0 shadow-sm rounded-4 bg-white h-100">
            <div class="card-header bg-white border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="fw-bold mb-0 text-dark">List Antrian Hari Ini</h5>
                    <small class="text-muted">Tanggal: {{ \Carbon\Carbon::parse($filterDate)->translatedFormat('d M Y') }}</small>
                </div>
                <form method="GET" action="{{ route('queues.index') }}" class="d-flex gap-2">
                    <input type="date" class="form-control form-control-sm" name="date" value="{{ $filterDate }}">
                    <button type="submit" class="btn btn-sm btn-outline-primary rounded-3">Filter</button>
                </form>
            </div>
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 80px;" class="text-center">No. Antrian</th>
                                <th>No. RM</th>
                                <th>Nama Pasien</th>
                                <th>Tipe Kunjungan</th>
                                <th>Status</th>
                                <th class="text-end" style="width: 200px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($queues as $q)
                                <tr>
                                    <td class="text-center fw-bold fs-5 text-dark">#{{ $q->queue_number }}</td>
                                    <td>
                                        <a href="{{ route('patients.show', $q->visit->patient_id) }}" class="fw-semibold text-decoration-none">
                                            {{ $q->visit->patient->medical_record_number }}
                                        </a>
                                    </td>
                                    <td>
                                        <div class="fw-semibold text-dark">{{ $q->visit->patient->name }}</div>
                                        <div class="text-muted small">{{ $q->visit->patient->gender === 'L' ? 'Laki-laki' : 'Perempuan' }}</div>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">
                                            {{ $q->visit->visit_type === 'examination' ? 'Pemeriksaan Dokter' : 'Permintaan Obat' }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($q->status === 'waiting')
                                            <span class="badge bg-primary">Menunggu</span>
                                        @elseif($q->status === 'called')
                                            <span class="badge bg-warning text-dark">Dipanggil</span>
                                        @elseif($q->status === 'serving')
                                            <span class="badge bg-info">Dilayani</span>
                                        @elseif($q->status === 'done')
                                            <span class="badge bg-success">Selesai</span>
                                        @elseif($q->status === 'skipped')
                                            <span class="badge bg-secondary">Dilewati</span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        @if($q->status === 'waiting')
                                            <button type="button" class="btn btn-sm btn-primary call-btn rounded-3 me-1" data-id="{{ $q->id }}" title="Panggil Antrian">
                                                <i class="bi bi-megaphone me-1"></i>Panggil
                                            </button>
                                            <button type="button" class="btn btn-sm btn-outline-danger skip-btn rounded-3" data-id="{{ $q->id }}" title="Lewati Antrian">
                                                <i class="bi bi-skip-forward"></i>
                                            </button>
                                        @elseif($q->status === 'called')
                                            <button type="button" class="btn btn-sm btn-info text-white serve-btn rounded-3 me-1" data-id="{{ $q->id }}">
                                                <i class="bi bi-play-fill me-1"></i>Layani
                                            </button>
                                        @elseif($q->status === 'serving')
                                            <button type="button" class="btn btn-sm btn-success done-btn rounded-3" data-id="{{ $q->id }}">
                                                <i class="bi bi-check-lg me-1"></i>Selesai
                                            </button>
                                        @else
                                            <span class="text-muted small">—</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">
                                        <i class="bi bi-calendar-x fs-3 mb-2 d-block"></i>
                                        Belum ada antrian untuk tanggal ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Modal Walk-In --}}
<div class="modal fade" id="walkInModal" tabindex="-1" aria-labelledby="walkInModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content rounded-4 border-0 shadow-lg">
            <div class="modal-header border-0 pt-4 px-4">
                <h5 class="modal-title fw-bold" id="walkInModalLabel">Pendaftaran Walk-In</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('queues.walk-in') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3 position-relative">
                        <label for="patient-search-input" class="form-label text-secondary fw-semibold">Cari Pasien Terdaftar</label>
                        <input type="text" class="form-control" id="patient-search-input" placeholder="Ketik nama, NIK, atau No. RM pasien..." autocomplete="off" required>
                        <input type="hidden" name="patient_id" id="patient_id_walkin">
                        <div id="patient-results-walkin" class="list-group position-absolute w-100 shadow-sm mt-1" style="z-index: 1060; display: none; max-height: 200px; overflow-y: auto;"></div>
                        
                        <div id="selected-patient-walkin" class="mt-2" style="display: none;">
                            <div class="alert alert-success py-2 px-3 d-flex align-items-center justify-content-between mb-0">
                                <span><i class="bi bi-person-check-fill me-2"></i><strong id="selected-patient-text-walkin"></strong></span>
                                <button type="button" class="btn btn-sm btn-outline-danger" id="clear-patient-walkin"><i class="bi bi-x-lg"></i></button>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="visit_type" class="form-label text-secondary fw-semibold">Tipe Kunjungan</label>
                        <select class="form-select" name="visit_type" id="visit_type" required>
                            <option value="examination" selected>Pemeriksaan Dokter (Umum)</option>
                            <option value="medication_request">Permintaan Obat (Tanpa Pemeriksaan)</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button type="button" class="btn btn-outline-secondary rounded-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-3 px-4 fw-semibold">Daftarkan Antrian</button>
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

    // Autocomplete pencarian pasien walk-in
    $('#patient-search-input').on('input', function() {
        clearTimeout(searchTimeout);
        var q = $(this).val();

        if (q.length < 2) {
            $('#patient-results-walkin').hide().empty();
            return;
        }

        searchTimeout = setTimeout(function() {
            $.getJSON("{{ route('queues.search-patient') }}", { q: q }, function(data) {
                var $results = $('#patient-results-walkin').empty();
                if (data.length === 0) {
                    $results.append('<div class="list-group-item text-muted fst-italic">Pasien tidak ditemukan. Daftarkan di menu Pasien terlebih dahulu.</div>');
                } else {
                    data.forEach(function(p) {
                        $results.append(
                            '<a href="#" class="list-group-item list-group-item-action walkin-patient-option" ' +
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

    // Pilih pasien dari hasil pencarian walk-in
    $(document).on('click', '.walkin-patient-option', function(e) {
        e.preventDefault();
        var id   = $(this).data('id');
        var name = $(this).data('name');
        var rm   = $(this).data('rm');

        $('#patient_id_walkin').val(id);
        $('#selected-patient-text-walkin').text(rm + ' — ' + name);
        $('#selected-patient-walkin').show();
        $('#patient-results-walkin').hide().empty();
        $('#patient-search-input').val('').prop('required', false);
    });

    // Hapus pilihan pasien walk-in
    $('#clear-patient-walkin').on('click', function() {
        $('#patient_id_walkin').val('');
        $('#selected-patient-walkin').hide();
        $('#selected-patient-text-walkin').text('');
        $('#patient-search-input').prop('required', true);
    });

    // Sembunyikan hasil pencarian saat klik di luar
    $(document).on('click', function(e) {
        if (!$(e.target).closest('#patient-search-input, #patient-results-walkin').length) {
            $('#patient-results-walkin').hide();
        }
    });

    // Call Queue
    $('.call-btn').on('click', function() {
        var id = $(this).data('id');
        $.ajax({
            url: "/queues/" + id + "/call",
            type: 'POST',
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            success: function(response) {
                if (response.success) {
                    Swal.fire({
                        title: 'Dipanggil!',
                        text: response.message,
                        icon: 'success',
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => {
                        location.reload();
                    });
                }
            },
            error: function(err) {
                var msg = err.responseJSON?.message || 'Terjadi kesalahan.';
                Swal.fire('Gagal!', msg, 'error');
            }
        });
    });

    // Serve Queue
    $(document).on('click', '.serve-btn', function() {
        var id = $(this).data('id');
        $.ajax({
            url: "/queues/" + id + "/serve",
            type: 'POST',
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            success: function(response) {
                if (response.success) {
                    Swal.fire({
                        title: 'Dilayani!',
                        text: response.message,
                        icon: 'info',
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => {
                        location.reload();
                    });
                }
            },
            error: function(err) {
                var msg = err.responseJSON?.message || 'Terjadi kesalahan.';
                Swal.fire('Gagal!', msg, 'error');
            }
        });
    });

    // Done Queue
    $(document).on('click', '.done-btn', function() {
        var id = $(this).data('id');
        $.ajax({
            url: "/queues/" + id + "/done",
            type: 'POST',
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            success: function(response) {
                if (response.success) {
                    Swal.fire({
                        title: 'Selesai!',
                        text: response.message,
                        icon: 'success',
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => {
                        location.reload();
                    });
                }
            },
            error: function(err) {
                var msg = err.responseJSON?.message || 'Terjadi kesalahan.';
                Swal.fire('Gagal!', msg, 'error');
            }
        });
    });

    // Skip Queue
    $('.skip-btn').on('click', function() {
        var id = $(this).data('id');
        Swal.fire({
            title: 'Lewati Antrian?',
            text: "Antrian ini akan ditandai sebagai dilewati.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ffc107',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Lewati!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "/queues/" + id + "/skip",
                    type: 'POST',
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({
                                title: 'Dilewati!',
                                text: response.message,
                                icon: 'success',
                                timer: 1500,
                                showConfirmButton: false
                            }).then(() => {
                                location.reload();
                            });
                        }
                    },
                    error: function(err) {
                        var msg = err.responseJSON?.message || 'Terjadi kesalahan.';
                        Swal.fire('Gagal!', msg, 'error');
                    }
                });
            }
        });
    });
});
</script>
@endpush
