<nav class="app-header navbar navbar-expand bg-body border-bottom">
    <div class="container-fluid">
        <!-- Left navbar links -->
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button">
                    <i class="bi bi-list"></i>
                </a>
            </li>
            <li class="nav-item d-none d-md-inline-block">
                <a href="/dashboard" class="nav-link">Home</a>
            </li>
        </ul>

        <!-- Right navbar links -->
        <ul class="navbar-nav ms-auto">

            <!-- Stock & Expiry Notification Bell (visible to admin & apotek) -->
            @if(auth()->user()->hasAnyRole(['administrator', 'apotek']))
            <li class="nav-item dropdown" id="notif-bell-container">
                <a class="nav-link position-relative" href="#" data-bs-toggle="dropdown" aria-expanded="false" id="notif-bell">
                    <i class="bi bi-bell-fill fs-5 text-warning"></i>
                    <span class="badge bg-danger position-absolute top-0 start-75 translate-middle rounded-pill"
                          id="notif-badge" style="font-size: 0.6rem; display: none;">0</span>
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm" style="min-width: 300px;" id="notif-dropdown">
                    <li class="dropdown-header fw-bold text-muted text-uppercase px-3 py-2" style="font-size: 0.7rem; letter-spacing: 0.05em;">
                        <i class="bi bi-bell me-1"></i> Notifikasi Stok
                    </li>
                    <li><hr class="dropdown-divider my-0"></li>
                    <li id="notif-low-stock" class="d-none">
                        <a class="dropdown-item py-2 d-flex align-items-center gap-2" href="/medicines">
                            <div class="flex-shrink-0 bg-danger-subtle text-danger rounded-circle d-flex align-items-center justify-content-center" style="width:36px;height:36px">
                                <i class="bi bi-exclamation-triangle-fill"></i>
                            </div>
                            <div>
                                <div class="fw-semibold" style="font-size: 0.85rem;">Stok Obat Menipis</div>
                                <small class="text-muted" id="notif-low-stock-text">—</small>
                            </div>
                        </a>
                    </li>
                    <li id="notif-expiring" class="d-none">
                        <a class="dropdown-item py-2 d-flex align-items-center gap-2" href="/stock/batches">
                            <div class="flex-shrink-0 bg-warning-subtle text-warning rounded-circle d-flex align-items-center justify-content-center" style="width:36px;height:36px">
                                <i class="bi bi-clock-history"></i>
                            </div>
                            <div>
                                <div class="fw-semibold" style="font-size: 0.85rem;">Obat Mendekati Expired</div>
                                <small class="text-muted" id="notif-expiring-text">—</small>
                            </div>
                        </a>
                    </li>
                    <li id="notif-empty" class="text-center py-3 text-muted" style="font-size: 0.85rem;">
                        <i class="bi bi-check-circle text-success me-1"></i> Semua stok dalam kondisi baik.
                    </li>
                    <li><hr class="dropdown-divider my-0"></li>
                    <li>
                        <a class="dropdown-item text-center text-primary py-2" href="/dashboard" style="font-size: 0.82rem;">
                            Lihat Dashboard &rarr;
                        </a>
                    </li>
                </ul>
            </li>
            @endif

            <!-- User Menu -->
            <li class="nav-item dropdown user-menu">
                <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                    <i class="bi bi-person-circle fs-5 me-1 text-primary"></i>
                    <span class="d-none d-md-inline fw-semibold">{{ Auth::user()->name }}</span>
                </a>
                <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end shadow-sm">
                    <!-- User image -->
                    <li class="user-header bg-primary text-white text-center py-4">
                        <i class="bi bi-person-circle fs-1 mb-2"></i>
                        <p class="mb-0 fw-semibold">{{ Auth::user()->name }}</p>
                        <small class="text-white-50">Role: {{ ucfirst(Auth::user()->roles->first()->name ?? 'No Role') }}</small>
                    </li>
                    <!-- Menu Footer-->
                    <li class="user-footer bg-light p-3 d-flex justify-content-between">
                        <a href="#" class="btn btn-outline-secondary btn-sm rounded">Profil</a>
                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-danger btn-sm rounded">
                                <i class="bi bi-box-arrow-right me-1"></i>Keluar
                            </button>
                        </form>
                    </li>
                </ul>
            </li>
        </ul>
    </div>
</nav>

<script>
// Fetch notification badge data - inline script (navbar is included, cannot use push)
document.addEventListener('DOMContentLoaded', function () {
    @if(auth()->user()->hasAnyRole(['administrator', 'apotek']))
    fetch('{{ route('api.notifications') }}')
        .then(function(r) { return r.json(); })
        .then(function(data) {
            var badge = document.getElementById('notif-badge');
            var lowStockItem = document.getElementById('notif-low-stock');
            var expiringItem = document.getElementById('notif-expiring');
            var emptyItem = document.getElementById('notif-empty');

            if (data.total > 0) {
                badge.textContent = data.total;
                badge.style.display = 'inline-block';
                if (emptyItem) emptyItem.classList.add('d-none');

                if (data.low_stock_count > 0 && lowStockItem) {
                    lowStockItem.classList.remove('d-none');
                    var el = document.getElementById('notif-low-stock-text');
                    if (el) el.textContent = data.low_stock_count + ' item perlu penambahan stok';
                }
                if (data.expiring_count > 0 && expiringItem) {
                    expiringItem.classList.remove('d-none');
                    var el2 = document.getElementById('notif-expiring-text');
                    if (el2) el2.textContent = data.expiring_count + ' batch akan segera expired';
                }
            }
        })
        .catch(function() {}); // Silently fail if API unavailable
    @endif
});
</script>
