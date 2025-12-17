<x-app-layout title="Admin Panel - Café Management">
    <!-- Admin Header -->
    <div class="cafe-header p-4 fade-in-up">
        <div class="row align-items-center">
            <div class="col-md-6">
                <div class="cafe-logo">
                    <i class="fas fa-user-shield me-2"></i>
                    Admin Panel
                </div>
                <p class="text-light mb-0 mt-2">Kelola seluruh aspek café Anda dari sini</p>
            </div>
            <div class="col-md-6 text-end">
                <button class="btn btn-light me-2">
                    <i class="fas fa-download me-2"></i>Export Data
                </button>
                <button class="btn btn-cafe">
                    <i class="fas fa-cog me-2"></i>Pengaturan
                </button>
            </div>
        </div>
    </div>

    <!-- Tab Navigation -->
    <ul class="nav nav-tabs nav-tabs-custom fade-in-up" id="adminTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="overview-tab" data-bs-toggle="tab" data-bs-target="#overview" 
                    type="button" role="tab">
                <i class="fas fa-chart-pie me-2"></i>Overview
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="menu-management-tab" data-bs-toggle="tab" data-bs-target="#menu-management" 
                    type="button" role="tab">
                <i class="fas fa-utensils me-2"></i>Kelola Menu
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="orders-tab" data-bs-toggle="tab" data-bs-target="#orders" 
                    type="button" role="tab">
                <i class="fas fa-shopping-cart me-2"></i>Pesanan
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="customers-tab" data-bs-toggle="tab" data-bs-target="#customers" 
                    type="button" role="tab">
                <i class="fas fa-users me-2"></i>Pelanggan
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="tables-tab" data-bs-toggle="tab" data-bs-target="#tables" 
                    type="button" role="tab">
                <i class="fas fa-chair me-2"></i>Kelola Meja
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="reservations-tab" data-bs-toggle="tab" data-bs-target="#reservations" 
                    type="button" role="tab">
                <i class="fas fa-calendar-check me-2"></i>Reservasi
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="reports-tab" data-bs-toggle="tab" data-bs-target="#reports" 
                    type="button" role="tab">
                <i class="fas fa-chart-bar me-2"></i>Laporan
            </button>
        </li>
    </ul>

    <!-- Tab Content -->
    <div class="tab-content fade-in-up" id="adminTabContent">
        <!-- Overview Tab -->
        <div class="tab-pane fade show active" id="overview" role="tabpanel">
            <!-- Key Metrics -->
            <div class="row mb-4">
                <div class="col-lg-3 col-md-6 mb-3">
                    <div class="stat-card">
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1">
                                <div class="stat-number">Rp 15.2M</div>
                                <div class="text-muted">Pendapatan Bulan Ini</div>
                                <small class="text-success">
                                    <i class="fas fa-arrow-up"></i> +12.5%
                                </small>
                            </div>
                            <div class="text-success">
                                <i class="fas fa-money-bill-wave fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-3">
                    <div class="stat-card">
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1">
                                <div class="stat-number">1,247</div>
                                <div class="text-muted">Total Pesanan</div>
                                <small class="text-success">
                                    <i class="fas fa-arrow-up"></i> +8.3%
                                </small>
                            </div>
                            <div class="text-primary">
                                <i class="fas fa-shopping-bag fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-3">
                    <div class="stat-card">
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1">
                                <div class="stat-number">342</div>
                                <div class="text-muted">Pelanggan Aktif</div>
                                <small class="text-warning">
                                    <i class="fas fa-minus"></i> -2.1%
                                </small>
                            </div>
                            <div class="text-info">
                                <i class="fas fa-user-friends fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-3">
                    <div class="stat-card">
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1">
                                <div class="stat-number">4.8</div>
                                <div class="text-muted">Rating Rata-rata</div>
                                <small class="text-success">
                                    <i class="fas fa-star text-warning"></i> Excellent
                                </small>
                            </div>
                            <div class="text-warning">
                                <i class="fas fa-star fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Charts Row -->
            <div class="row">
                <div class="col-lg-8 mb-4">
                    <div class="content-card">
                        <h5 class="h2-title mb-4">Tren Penjualan</h5>
                        <div class="bg-light rounded p-4 text-center" style="height: 300px;">
                            <div class="d-flex align-items-center justify-content-center h-100">
                                <div>
                                    <i class="fas fa-chart-line fa-3x text-muted mb-3"></i>
                                    <h6 class="text-muted">Grafik Tren Penjualan</h6>
                                    <p class="text-muted small">Chart.js integration</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="content-card">
                        <h5 class="h2-title mb-4">Kategori Terpopuler</h5>
                        <div class="bg-light rounded p-4 text-center" style="height: 300px;">
                            <div class="d-flex align-items-center justify-content-center h-100">
                                <div>
                                    <i class="fas fa-chart-pie fa-3x text-muted mb-3"></i>
                                    <h6 class="text-muted">Pie Chart</h6>
                                    <p class="text-muted small">Kategori menu</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Menu Management Tab -->
        <div class="tab-pane fade" id="menu-management" role="tabpanel">
            <div class="content-card">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="h2-title mb-0">Manajemen Menu</h5>
                    <button class="btn btn-cafe">
                        <i class="fas fa-plus me-2"></i>Tambah Menu Baru
                    </button>
                </div>
                
                <!-- Filter and Search -->
                <div class="row mb-4">
                    <div class="col-md-4">
                        <select class="form-select">
                            <option>Semua Kategori</option>
                            <option>Minuman</option>
                            <option>Makanan</option>
                            <option>Dessert</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <select class="form-select">
                            <option>Semua Status</option>
                            <option>Aktif</option>
                            <option>Tidak Aktif</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <input type="text" class="form-control search-box" placeholder="Cari menu...">
                    </div>
                </div>

                <!-- Menu Table -->
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Gambar</th>
                                <th>Nama Menu</th>
                                <th>Kategori</th>
                                <th>Harga</th>
                                <th>Status</th>
                                <th>Terjual</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <img src="{{ asset('gambar_menu/Cappuccino Classic.jfif') }}" 
                                         class="rounded" alt="Menu" style="width: 50px; height: 50px; object-fit: cover;">
                                </td>
                                <td>
                                    <strong>Cappuccino Classic</strong>
                                    <br><small class="text-muted">Kopi dengan foam susu</small>
                                </td>
                                <td><span class="badge bg-info">Minuman</span></td>
                                <td><strong>Rp 25,000</strong></td>
                                <td><span class="badge bg-success">Aktif</span></td>
                                <td>156</td>
                                <td>
                                    <button class="btn btn-sm btn-cafe-outline me-1">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-danger">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <img src="{{ asset('gambar_menu/Croissant Butter.jfif') }}" 
                                         class="rounded" alt="Menu" style="width: 50px; height: 50px; object-fit: cover;">
                                </td>
                                <td>
                                    <strong>Croissant Butter</strong>
                                    <br><small class="text-muted">Pastry dengan mentega</small>
                                </td>
                                <td><span class="badge bg-warning">Makanan</span></td>
                                <td><strong>Rp 18,000</strong></td>
                                <td><span class="badge bg-success">Aktif</span></td>
                                <td>89</td>
                                <td>
                                    <button class="btn btn-sm btn-cafe-outline me-1">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-danger">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Orders Tab -->
        <div class="tab-pane fade" id="orders" role="tabpanel">
            <div class="content-card">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="h2-title mb-0">Manajemen Pesanan</h5>
                    <div>
                        <button class="btn btn-cafe-outline me-2">
                            <i class="fas fa-filter me-2"></i>Filter
                        </button>
                        <button class="btn btn-cafe">
                            <i class="fas fa-plus me-2"></i>Pesanan Baru
                        </button>
                    </div>
                </div>

                <!-- Order Status Cards -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="stat-card text-center">
                            <div class="stat-number text-warning">12</div>
                            <div class="text-muted">Menunggu</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card text-center">
                            <div class="stat-number text-info">8</div>
                            <div class="text-muted">Diproses</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card text-center">
                            <div class="stat-number text-primary">5</div>
                            <div class="text-muted">Siap</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card text-center">
                            <div class="stat-number text-success">156</div>
                            <div class="text-muted">Selesai</div>
                        </div>
                    </div>
                </div>

                <!-- Orders Table -->
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>ID Pesanan</th>
                                <th>Pelanggan</th>
                                <th>Menu</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Waktu</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><strong>#ORD-001</strong></td>
                                <td>
                                    <div>
                                        <strong>John Doe</strong>
                                        <br><small class="text-muted">Meja 5</small>
                                    </div>
                                </td>
                                <td>
                                    <small>
                                        2x Cappuccino<br>
                                        1x Croissant
                                    </small>
                                </td>
                                <td><strong>Rp 68,000</strong></td>
                                <td><span class="badge bg-warning">Menunggu</span></td>
                                <td>
                                    <small>14:30</small>
                                    <br><small class="text-muted">5 menit lalu</small>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-success me-1">
                                        <i class="fas fa-check"></i>
                                    </button>
                                    <button class="btn btn-sm btn-cafe-outline">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Customers Tab -->
        <div class="tab-pane fade" id="customers" role="tabpanel">
            <div class="content-card">
                <h5 class="h2-title mb-4">Data Pelanggan</h5>
                <div class="bg-light rounded p-5 text-center">
                    <i class="fas fa-users fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">Fitur Manajemen Pelanggan</h5>
                    <p class="text-muted">Kelola data pelanggan, program loyalitas, dan riwayat pembelian</p>
                    <button class="btn btn-cafe">
                        <i class="fas fa-plus me-2"></i>Tambah Pelanggan
                    </button>
                </div>
            </div>
        </div>

        <!-- Tables Management Tab -->
        <div class="tab-pane fade" id="tables" role="tabpanel">
            <div class="content-card">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="h2-title mb-0">Manajemen Meja</h5>
                    <button class="btn btn-cafe" data-bs-toggle="modal" data-bs-target="#addTableModal">
                        <i class="fas fa-plus me-2"></i>Tambah Meja
                    </button>
                </div>

                <!-- Table Status Overview -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="stat-card text-center">
                            <div class="stat-number text-success">8</div>
                            <div class="text-muted">Tersedia</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card text-center">
                            <div class="stat-number text-warning">4</div>
                            <div class="text-muted">Terisi</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card text-center">
                            <div class="stat-number text-info">2</div>
                            <div class="text-muted">Reserved</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card text-center">
                            <div class="stat-number text-danger">1</div>
                            <div class="text-muted">Maintenance</div>
                        </div>
                    </div>
                </div>

                <!-- Tables Grid -->
                <div class="row" id="tablesGrid">
                    <!-- Table 1 -->
                    <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                        <div class="menu-card table-card" data-table="1" data-status="available">
                            <div class="card-body text-center p-4">
                                <div class="table-icon mb-3">
                                    <i class="fas fa-chair fa-3x text-success"></i>
                                </div>
                                <h5 class="card-title">Meja 1</h5>
                                <p class="text-muted mb-2">Kapasitas: 4 orang</p>
                                <span class="badge bg-success mb-3">Tersedia</span>
                                <div class="d-flex gap-2 justify-content-center">
                                    <button class="btn btn-sm btn-cafe-outline" onclick="editTable(1)">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-sm btn-warning" onclick="changeTableStatus(1, 'occupied')">
                                        <i class="fas fa-user"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Table 2 -->
                    <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                        <div class="menu-card table-card" data-table="2" data-status="occupied">
                            <div class="card-body text-center p-4">
                                <div class="table-icon mb-3">
                                    <i class="fas fa-chair fa-3x text-warning"></i>
                                </div>
                                <h5 class="card-title">Meja 2</h5>
                                <p class="text-muted mb-2">Kapasitas: 2 orang</p>
                                <span class="badge bg-warning mb-3">Terisi</span>
                                <div class="d-flex gap-2 justify-content-center">
                                    <button class="btn btn-sm btn-cafe-outline" onclick="editTable(2)">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-sm btn-success" onclick="changeTableStatus(2, 'available')">
                                        <i class="fas fa-check"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Table 3 -->
                    <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                        <div class="menu-card table-card" data-table="3" data-status="reserved">
                            <div class="card-body text-center p-4">
                                <div class="table-icon mb-3">
                                    <i class="fas fa-chair fa-3x text-info"></i>
                                </div>
                                <h5 class="card-title">Meja 3</h5>
                                <p class="text-muted mb-2">Kapasitas: 6 orang</p>
                                <span class="badge bg-info mb-3">Reserved</span>
                                <div class="d-flex gap-2 justify-content-center">
                                    <button class="btn btn-sm btn-cafe-outline" onclick="viewReservation(3)">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button class="btn btn-sm btn-success" onclick="changeTableStatus(3, 'available')">
                                        <i class="fas fa-check"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Table 4 -->
                    <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                        <div class="menu-card table-card" data-table="4" data-status="maintenance">
                            <div class="card-body text-center p-4">
                                <div class="table-icon mb-3">
                                    <i class="fas fa-chair fa-3x text-danger"></i>
                                </div>
                                <h5 class="card-title">Meja 4</h5>
                                <p class="text-muted mb-2">Kapasitas: 4 orang</p>
                                <span class="badge bg-danger mb-3">Maintenance</span>
                                <div class="d-flex gap-2 justify-content-center">
                                    <button class="btn btn-sm btn-cafe-outline" onclick="editTable(4)">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-sm btn-success" onclick="changeTableStatus(4, 'available')">
                                        <i class="fas fa-wrench"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Reservations Tab -->
        <div class="tab-pane fade" id="reservations" role="tabpanel">
            <div class="content-card">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="h2-title mb-0">Manajemen Reservasi</h5>
                    <div>
                        <button class="btn btn-cafe-outline me-2">
                            <i class="fas fa-calendar me-2"></i>Hari Ini
                        </button>
                        <button class="btn btn-cafe" data-bs-toggle="modal" data-bs-target="#addReservationModal">
                            <i class="fas fa-plus me-2"></i>Tambah Reservasi
                        </button>
                    </div>
                </div>

                <!-- Reservation Stats -->
                <div class="row mb-4">
                    <div class="col-md-4">
                        <div class="stat-card text-center">
                            <div class="stat-number text-info">12</div>
                            <div class="text-muted">Reservasi Hari Ini</div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stat-card text-center">
                            <div class="stat-number text-warning">5</div>
                            <div class="text-muted">Menunggu Konfirmasi</div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stat-card text-center">
                            <div class="stat-number text-success">7</div>
                            <div class="text-muted">Dikonfirmasi</div>
                        </div>
                    </div>
                </div>

                <!-- Reservations Table -->
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>ID Reservasi</th>
                                <th>Nama Pelanggan</th>
                                <th>Meja</th>
                                <th>Tanggal & Waktu</th>
                                <th>Jumlah Tamu</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><strong>#RSV-001</strong></td>
                                <td>
                                    <div>
                                        <strong>John Doe</strong>
                                        <br><small class="text-muted">john@email.com</small>
                                    </div>
                                </td>
                                <td>Meja 3</td>
                                <td>
                                    <div>16 Des 2024</div>
                                    <small class="text-muted">19:00 - 21:00</small>
                                </td>
                                <td>4 orang</td>
                                <td><span class="badge bg-warning">Menunggu</span></td>
                                <td>
                                    <button class="btn btn-sm btn-success me-1" onclick="confirmReservation('RSV-001')">
                                        <i class="fas fa-check"></i>
                                    </button>
                                    <button class="btn btn-sm btn-cafe-outline me-1" onclick="editReservation('RSV-001')">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-danger" onclick="cancelReservation('RSV-001')">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>#RSV-002</strong></td>
                                <td>
                                    <div>
                                        <strong>Jane Smith</strong>
                                        <br><small class="text-muted">jane@email.com</small>
                                    </div>
                                </td>
                                <td>Meja 1</td>
                                <td>
                                    <div>16 Des 2024</div>
                                    <small class="text-muted">18:30 - 20:30</small>
                                </td>
                                <td>2 orang</td>
                                <td><span class="badge bg-success">Dikonfirmasi</span></td>
                                <td>
                                    <button class="btn btn-sm btn-cafe-outline me-1" onclick="viewReservationDetails('RSV-002')">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-danger" onclick="cancelReservation('RSV-002')">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Reports Tab -->
        <div class="tab-pane fade" id="reports" role="tabpanel">
            <div class="content-card">
                <h5 class="h2-title mb-4">Laporan & Analitik</h5>
                
                <!-- Report Cards -->
                <div class="row">
                    <div class="col-md-4 mb-4">
                        <div class="stat-card text-center p-4">
                            <i class="fas fa-chart-line fa-3x text-primary mb-3"></i>
                            <h6>Laporan Penjualan</h6>
                            <p class="text-muted small">Analisis penjualan harian, mingguan, bulanan</p>
                            <button class="btn btn-cafe-outline btn-sm">Lihat Detail</button>
                        </div>
                    </div>
                    <div class="col-md-4 mb-4">
                        <div class="stat-card text-center p-4">
                            <i class="fas fa-utensils fa-3x text-success mb-3"></i>
                            <h6>Performa Menu</h6>
                            <p class="text-muted small">Menu terlaris dan analisis preferensi</p>
                            <button class="btn btn-cafe-outline btn-sm">Lihat Detail</button>
                        </div>
                    </div>
                    <div class="col-md-4 mb-4">
                        <div class="stat-card text-center p-4">
                            <i class="fas fa-money-bill-wave fa-3x text-warning mb-3"></i>
                            <h6>Laporan Keuangan</h6>
                            <p class="text-muted small">Pendapatan, pengeluaran, dan profit</p>
                            <button class="btn btn-cafe-outline btn-sm">Lihat Detail</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Table Modal -->
    <div class="modal fade" id="addTableModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Meja Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="addTableForm">
                        <div class="mb-3">
                            <label class="form-label">Nomor Meja</label>
                            <input type="number" class="form-control" id="tableNumber" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Kapasitas</label>
                            <select class="form-select" id="tableCapacity" required>
                                <option value="">Pilih Kapasitas</option>
                                <option value="2">2 orang</option>
                                <option value="4">4 orang</option>
                                <option value="6">6 orang</option>
                                <option value="8">8 orang</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Lokasi</label>
                            <select class="form-select" id="tableLocation">
                                <option value="indoor">Indoor</option>
                                <option value="outdoor">Outdoor</option>
                                <option value="vip">VIP Area</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Catatan</label>
                            <textarea class="form-control" id="tableNotes" rows="3" placeholder="Catatan khusus untuk meja ini..."></textarea>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-cafe" onclick="saveTable()">Simpan Meja</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Reservation Modal -->
    <div class="modal fade" id="addReservationModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Reservasi Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="addReservationForm">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Nama Pelanggan</label>
                                    <input type="text" class="form-control" id="customerName" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Email</label>
                                    <input type="email" class="form-control" id="customerEmail" required>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Nomor Telepon</label>
                                    <input type="tel" class="form-control" id="customerPhone" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Jumlah Tamu</label>
                                    <select class="form-select" id="guestCount" required>
                                        <option value="">Pilih Jumlah</option>
                                        <option value="1">1 orang</option>
                                        <option value="2">2 orang</option>
                                        <option value="3">3 orang</option>
                                        <option value="4">4 orang</option>
                                        <option value="5">5 orang</option>
                                        <option value="6">6 orang</option>
                                        <option value="7">7 orang</option>
                                        <option value="8">8 orang</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Tanggal</label>
                                    <input type="date" class="form-control" id="reservationDate" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Waktu</label>
                                    <input type="time" class="form-control" id="reservationTime" required>
                                </div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Pilih Meja</label>
                            <select class="form-select" id="selectedTable" required>
                                <option value="">Pilih Meja</option>
                                <option value="1">Meja 1 (4 orang)</option>
                                <option value="3">Meja 3 (6 orang)</option>
                                <option value="5">Meja 5 (2 orang)</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Permintaan Khusus</label>
                            <textarea class="form-control" id="specialRequests" rows="3" placeholder="Permintaan khusus dari pelanggan..."></textarea>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-cafe" onclick="saveReservation()">Simpan Reservasi</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Table Management Functions
        function editTable(tableId) {
            alert(`Edit meja ${tableId} - Fitur akan dikembangkan`);
        }

        function changeTableStatus(tableId, newStatus) {
            const tableCard = document.querySelector(`[data-table="${tableId}"]`);
            const icon = tableCard.querySelector('.fa-chair');
            const badge = tableCard.querySelector('.badge');
            
            // Update visual status
            icon.className = 'fas fa-chair fa-3x';
            badge.className = 'badge mb-3';
            
            switch(newStatus) {
                case 'available':
                    icon.classList.add('text-success');
                    badge.classList.add('bg-success');
                    badge.textContent = 'Tersedia';
                    break;
                case 'occupied':
                    icon.classList.add('text-warning');
                    badge.classList.add('bg-warning');
                    badge.textContent = 'Terisi';
                    break;
                case 'reserved':
                    icon.classList.add('text-info');
                    badge.classList.add('bg-info');
                    badge.textContent = 'Reserved';
                    break;
                case 'maintenance':
                    icon.classList.add('text-danger');
                    badge.classList.add('bg-danger');
                    badge.textContent = 'Maintenance';
                    break;
            }
            
            tableCard.setAttribute('data-status', newStatus);
            updateTableStats();
        }

        function updateTableStats() {
            // Update statistics based on current table statuses
            const tables = document.querySelectorAll('.table-card');
            const stats = { available: 0, occupied: 0, reserved: 0, maintenance: 0 };
            
            tables.forEach(table => {
                const status = table.getAttribute('data-status');
                if (stats.hasOwnProperty(status)) {
                    stats[status]++;
                }
            });
            
            // Update stat cards (this would normally update from server)
            console.log('Updated stats:', stats);
        }

        function saveTable() {
            const tableNumber = document.getElementById('tableNumber').value;
            const capacity = document.getElementById('tableCapacity').value;
            const location = document.getElementById('tableLocation').value;
            
            if (!tableNumber || !capacity) {
                alert('Mohon lengkapi semua field yang wajib diisi');
                return;
            }
            
            // Here you would normally send data to server
            alert(`Meja ${tableNumber} berhasil ditambahkan!`);
            bootstrap.Modal.getInstance(document.getElementById('addTableModal')).hide();
            
            // Reset form
            document.getElementById('addTableForm').reset();
        }

        // Reservation Management Functions
        function confirmReservation(reservationId) {
            if (confirm(`Konfirmasi reservasi ${reservationId}?`)) {
                // Update status in UI
                const row = document.querySelector(`td:contains('${reservationId}')`);
                if (row) {
                    const badge = row.closest('tr').querySelector('.badge');
                    badge.className = 'badge bg-success';
                    badge.textContent = 'Dikonfirmasi';
                }
                alert(`Reservasi ${reservationId} berhasil dikonfirmasi!`);
            }
        }

        function editReservation(reservationId) {
            alert(`Edit reservasi ${reservationId} - Fitur akan dikembangkan`);
        }

        function cancelReservation(reservationId) {
            if (confirm(`Batalkan reservasi ${reservationId}?`)) {
                alert(`Reservasi ${reservationId} berhasil dibatalkan!`);
                // Remove row or update status
            }
        }

        function viewReservation(tableId) {
            alert(`Lihat detail reservasi untuk Meja ${tableId}`);
        }

        function viewReservationDetails(reservationId) {
            alert(`Lihat detail reservasi ${reservationId}`);
        }

        function saveReservation() {
            const customerName = document.getElementById('customerName').value;
            const customerEmail = document.getElementById('customerEmail').value;
            const customerPhone = document.getElementById('customerPhone').value;
            const guestCount = document.getElementById('guestCount').value;
            const reservationDate = document.getElementById('reservationDate').value;
            const reservationTime = document.getElementById('reservationTime').value;
            const selectedTable = document.getElementById('selectedTable').value;
            
            if (!customerName || !customerEmail || !customerPhone || !guestCount || !reservationDate || !reservationTime || !selectedTable) {
                alert('Mohon lengkapi semua field yang wajib diisi');
                return;
            }
            
            // Here you would normally send data to server
            alert(`Reservasi untuk ${customerName} berhasil ditambahkan!`);
            bootstrap.Modal.getInstance(document.getElementById('addReservationModal')).hide();
            
            // Reset form
            document.getElementById('addReservationForm').reset();
        }

        // Set minimum date to today
        document.addEventListener('DOMContentLoaded', function() {
            const dateInput = document.getElementById('reservationDate');
            if (dateInput) {
                const today = new Date().toISOString().split('T')[0];
                dateInput.setAttribute('min', today);
            }
        });
    </script>
</x-app-layout>