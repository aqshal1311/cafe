<x-app-layout title="Dashboard Café">
    <!-- Welcome Header -->
    <div class="cafe-header p-4 fade-in-up">
        <div class="row align-items-center">
            <div class="col-md-8">
                <div class="cafe-logo">
                    <i class="fas fa-tachometer-alt me-2"></i>
                    Dashboard Café
                </div>
                <p class="text-light mb-0 mt-2">Selamat datang di sistem manajemen café Anda</p>
            </div>
            <div class="col-md-4 text-end">
                <div class="text-light">
                    <i class="fas fa-calendar me-2"></i>
                    {{ date('d F Y') }}
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="row mb-4 fade-in-up">
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="stat-card">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <div class="stat-number">24</div>
                        <div class="text-muted">Total Menu</div>
                    </div>
                    <div class="text-primary">
                        <i class="fas fa-utensils fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="stat-card">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <div class="stat-number">156</div>
                        <div class="text-muted">Pesanan Hari Ini</div>
                    </div>
                    <div class="text-success">
                        <i class="fas fa-shopping-cart fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="stat-card">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <div class="stat-number">Rp 2.4M</div>
                        <div class="text-muted">Pendapatan</div>
                    </div>
                    <div class="text-warning">
                        <i class="fas fa-coins fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="stat-card">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <div class="stat-number">89</div>
                        <div class="text-muted">Pelanggan</div>
                    </div>
                    <div class="text-info">
                        <i class="fas fa-users fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="content-card mb-4 fade-in-up">
        <h4 class="h2-title mb-4">
            <i class="fas fa-bolt me-2"></i>
            Aksi Cepat
        </h4>
        <div class="row">
            <div class="col-lg-3 col-md-6 mb-3">
                <button class="btn btn-cafe w-100 p-3">
                    <i class="fas fa-plus fa-2x mb-2 d-block"></i>
                    Tambah Menu Baru
                </button>
            </div>
            <div class="col-lg-3 col-md-6 mb-3">
                <button class="btn btn-cafe-outline w-100 p-3">
                    <i class="fas fa-list fa-2x mb-2 d-block"></i>
                    Lihat Semua Menu
                </button>
            </div>
            <div class="col-lg-3 col-md-6 mb-3">
                <button class="btn btn-cafe-outline w-100 p-3">
                    <i class="fas fa-chart-bar fa-2x mb-2 d-block"></i>
                    Laporan Penjualan
                </button>
            </div>
            <div class="col-lg-3 col-md-6 mb-3">
                <button class="btn btn-cafe-outline w-100 p-3">
                    <i class="fas fa-cog fa-2x mb-2 d-block"></i>
                    Pengaturan
                </button>
            </div>
        </div>
    </div>

    <!-- Recent Activity & Popular Menu -->
    <div class="row fade-in-up">
        <div class="col-lg-8 mb-4">
            <div class="content-card">
                <h4 class="h2-title mb-4">
                    <i class="fas fa-clock me-2"></i>
                    Aktivitas Terbaru
                </h4>
                <div class="list-group list-group-flush">
                    <div class="list-group-item d-flex align-items-center border-0 px-0">
                        <div class="avatar-sm bg-success rounded-circle d-flex align-items-center justify-content-center me-3">
                            <i class="fas fa-plus text-white"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-1">Menu baru "Cappuccino Premium" ditambahkan</h6>
                            <small class="text-muted">2 menit yang lalu</small>
                        </div>
                    </div>
                    <div class="list-group-item d-flex align-items-center border-0 px-0">
                        <div class="avatar-sm bg-primary rounded-circle d-flex align-items-center justify-content-center me-3">
                            <i class="fas fa-shopping-cart text-white"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-1">Pesanan #1234 - Espresso Double Shot</h6>
                            <small class="text-muted">5 menit yang lalu</small>
                        </div>
                    </div>
                    <div class="list-group-item d-flex align-items-center border-0 px-0">
                        <div class="avatar-sm bg-warning rounded-circle d-flex align-items-center justify-content-center me-3">
                            <i class="fas fa-edit text-white"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-1">Harga "Latte Vanilla" diperbarui</h6>
                            <small class="text-muted">15 menit yang lalu</small>
                        </div>
                    </div>
                    <div class="list-group-item d-flex align-items-center border-0 px-0">
                        <div class="avatar-sm bg-info rounded-circle d-flex align-items-center justify-content-center me-3">
                            <i class="fas fa-star text-white"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-1">Review 5 bintang untuk "Croissant Butter"</h6>
                            <small class="text-muted">1 jam yang lalu</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4 mb-4">
            <div class="content-card">
                <h4 class="h2-title mb-4">
                    <i class="fas fa-fire me-2"></i>
                    Menu Terpopuler
                </h4>
                <div class="space-y-3">
                    <div class="d-flex align-items-center mb-3">
                        <img src="{{ asset('gambar_menu/Cappuccino Classic.jfif') }}" 
                             class="rounded me-3" alt="Menu" style="width: 60px; height: 60px; object-fit: cover;">
                        <div class="flex-grow-1">
                            <h6 class="mb-1">Cappuccino Classic</h6>
                            <small class="text-muted">45 pesanan hari ini</small>
                        </div>
                        <span class="badge bg-warning">🔥</span>
                    </div>
                    <div class="d-flex align-items-center mb-3">
                        <img src="{{ asset('gambar_menu/Croissant Butter.jfif') }}" 
                             class="rounded me-3" alt="Menu" style="width: 60px; height: 60px; object-fit: cover;">
                        <div class="flex-grow-1">
                            <h6 class="mb-1">Croissant Butter</h6>
                            <small class="text-muted">32 pesanan hari ini</small>
                        </div>
                        <span class="badge bg-success">⭐</span>
                    </div>
                    <div class="d-flex align-items-center mb-3">
                        <img src="{{ asset('gambar_menu/vanilla latte.jfif') }}" 
                             class="rounded me-3" alt="Menu" style="width: 60px; height: 60px; object-fit: cover;">
                        <div class="flex-grow-1">
                            <h6 class="mb-1">Latte Vanilla</h6>
                            <small class="text-muted">28 pesanan hari ini</small>
                        </div>
                        <span class="badge bg-info">💎</span>
                    </div>
                </div>
                <div class="text-center mt-3">
                    <button class="btn btn-cafe-outline btn-sm">
                        Lihat Semua
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Chart Section -->
    <div class="content-card fade-in-up">
        <h4 class="h2-title mb-4">
            <i class="fas fa-chart-line me-2"></i>
            Grafik Penjualan Mingguan
        </h4>
        <div class="row">
            <div class="col-12">
                <div class="bg-light rounded p-4 text-center" style="height: 300px;">
                    <div class="d-flex align-items-center justify-content-center h-100">
                        <div>
                            <i class="fas fa-chart-bar fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">Grafik Penjualan</h5>
                            <p class="text-muted">Integrasi dengan Chart.js akan ditampilkan di sini</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .avatar-sm {
            width: 40px;
            height: 40px;
        }
        
        .list-group-item {
            transition: all 0.3s ease;
        }
        
        .list-group-item:hover {
            background-color: rgba(139, 94, 60, 0.05);
            border-radius: 10px;
        }
    </style>
</x-app-layout>