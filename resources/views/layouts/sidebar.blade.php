<aside class="app-sidebar bg-body-dark shadow" data-bs-theme="dark">
    <!-- Sidebar Brand -->
    <div class="sidebar-brand-wrapper">
        <a href="/dashboard" class="brand-link d-flex align-items-center gap-2 ps-3 py-2">
            <img src="{{ asset('images/logo_millennia.png') }}" alt="Logo Klinik Millennia" style="height: 32px; width: auto; object-fit: contain;">
            <span class="brand-text fw-bold text-white fs-5">SIKA Millennia</span>
        </a>
    </div>

    <!-- Sidebar Wrapper -->
    <div class="sidebar-wrapper">
        <nav class="mt-3">
            <!-- Sidebar Menu -->
            <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="menu" data-accordion="false">
                
                @if(auth()->user()->can('dashboard.view'))
                <li class="nav-item">
                    <a href="/dashboard" class="nav-link {{ Request::is('dashboard*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-speedometer2 text-info"></i>
                        <p>Dashboard</p>
                    </a>
                </li>
                @endif

                <!-- Pendaftaran Module -->
                @if(auth()->user()->hasAnyRole(['administrator', 'pendaftaran']))
                <li class="nav-header text-uppercase text-muted fs-8 fw-bold mt-2">Pendaftaran</li>
                <li class="nav-item">
                    <a href="{{ route('reservations.index') }}" class="nav-link {{ Request::is('reservations*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-whatsapp text-success"></i>
                        <p>Reservasi WA</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('queues.index') }}" class="nav-link {{ Request::is('queues*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-list-ol text-warning"></i>
                        <p>Antrian Hari Ini</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('visits.index') }}" class="nav-link {{ Request::is('visits*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-journal-medical text-primary"></i>
                        <p>Kunjungan</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('medication-requests.index') }}" class="nav-link {{ Request::is('medication-requests*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-file-earmark-medical text-danger"></i>
                        <p>Permintaan Obat</p>
                    </a>
                </li>
                @endif

                <!-- Pasien Module -->
                @if(auth()->user()->hasAnyRole(['administrator', 'pendaftaran']))
                <li class="nav-header text-uppercase text-muted fs-8 fw-bold mt-2">Pasien</li>
                <li class="nav-item">
                    <a href="/patients" class="nav-link {{ Request::is('patients*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-people-fill"></i>
                        <p>Daftar Pasien</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('medical-certificates.index') }}" class="nav-link {{ Request::is('medical-certificates*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-file-earmark-medical text-success"></i>
                        <p>Surat Keterangan</p>
                    </a>
                </li>
                @endif

                <!-- Laboratorium Module -->
                @if(auth()->user()->hasAnyRole(['administrator', 'laboratorium']))
                <li class="nav-header text-uppercase text-muted fs-8 fw-bold mt-2">Laboratorium</li>
                <li class="nav-item">
                    <a href="{{ route('lab.index') }}" class="nav-link {{ Request::is('laboratorium*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-heart-pulse text-danger"></i>
                        <p>Pemeriksaan Lab</p>
                    </a>
                </li>
                @endif

                <!-- Apotek Module -->
                @if(auth()->user()->hasAnyRole(['administrator', 'apotek']))
                <li class="nav-header text-uppercase text-muted fs-8 fw-bold mt-2">Apotek</li>
                <li class="nav-item">
                    <a href="{{ route('prescriptions.index') }}" class="nav-link {{ Request::is('prescriptions*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-prescription text-info"></i>
                        <p>Resep Masuk</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('otc-sales.create') }}" class="nav-link {{ Request::is('otc-sales/create') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-cart-fill text-success"></i>
                        <p>Penjualan Bebas</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('otc-sales.index') }}" class="nav-link {{ Request::is('otc-sales') || (Request::is('otc-sales*') && !Request::is('otc-sales/create')) ? 'active' : '' }}">
                        <i class="nav-icon bi bi-clock-history"></i>
                        <p>Riwayat Penjualan</p>
                    </a>
                </li>
                
                <li class="nav-header text-uppercase text-muted fs-8 fw-bold mt-2">Stok Obat</li>
                <li class="nav-item">
                    <a href="/medicines" class="nav-link {{ Request::is('medicines*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-capsule text-danger"></i>
                        <p>Daftar Obat</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="/stock/in" class="nav-link {{ Request::is('stock/in*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-arrow-down-left-circle-fill text-success"></i>
                        <p>Stok Masuk</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="/stock/batches" class="nav-link {{ Request::is('stock/batches*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-box-seam text-warning"></i>
                        <p>Stok per Batch</p>
                    </a>
                </li>
                @endif

                <!-- Pembayaran Module -->
                @if(auth()->user()->hasAnyRole(['administrator', 'pendaftaran', 'apotek']))
                <li class="nav-header text-uppercase text-muted fs-8 fw-bold mt-2">Pembayaran</li>
                 @if(auth()->user()->hasAnyRole(['administrator', 'pendaftaran']))
                <li class="nav-item">
                    <a href="{{ route('payments.registration') }}" class="nav-link {{ Request::is('payments/registration*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-cash-stack text-success"></i>
                        <p>Kasir Pendaftaran</p>
                    </a>
                </li>
                @endif
                @if(auth()->user()->hasAnyRole(['administrator', 'apotek']))
                <li class="nav-item">
                    <a href="{{ route('payments.pharmacy') }}" class="nav-link {{ Request::is('payments/pharmacy*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-cash-stack text-primary"></i>
                        <p>Kasir Apotek</p>
                    </a>
                </li>
                @endif
                @endif

                <!-- Laporan Module -->
                @if(auth()->user()->hasRole('administrator'))
                <li class="nav-header text-uppercase text-muted fs-8 fw-bold mt-2">Laporan</li>
                <li class="nav-item">
                    <a href="{{ route('reports.index') }}" class="nav-link {{ Request::is('reports*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-graph-up-arrow text-info"></i>
                        <p>Laporan & Ekspor</p>
                    </a>
                </li>
                @endif

                <!-- Pengaturan Module -->
                @if(auth()->user()->hasRole('administrator'))
                <li class="nav-header text-uppercase text-muted fs-8 fw-bold mt-2">Pengaturan</li>
                <li class="nav-item">
                    <a href="{{ route('settings.users') }}" class="nav-link {{ Request::is('settings/users*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-person-fill-gear"></i>
                        <p>Manajemen User</p>
                    </a>
                </li>
                <li class="nav-item {{ Request::is('lab-tests*') || Request::is('physiotherapy-services*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ Request::is('lab-tests*') || Request::is('physiotherapy-services*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-gear-fill"></i>
                        <p>Master Lab & Fisio<i class="nav-arrow bi bi-chevron-right"></i></p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('lab-tests.index') }}" class="nav-link {{ Request::is('lab-tests*') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-heart-pulse text-danger"></i>
                                <p>Jenis Tes Lab</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('physiotherapy-services.index') }}" class="nav-link {{ Request::is('physiotherapy-services*') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-bandaid text-success"></i>
                                <p>Layanan Fisioterapi</p>
                            </a>
                        </li>
                    </ul>
                </li>
                <li class="nav-item">
                    <a href="{{ route('settings.clinic') }}" class="nav-link {{ Request::is('settings/clinic*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-hospital"></i>
                        <p>Pengaturan Klinik</p>
                    </a>
                </li>
                @endif

            </ul>
        </nav>
    </div>
</aside>
