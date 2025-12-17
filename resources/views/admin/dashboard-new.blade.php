<x-app-layout title="Dashboard Admin">

<div class="container-fluid mt-4">
    
    {{-- ENHANCED HEADER --}}
    <div class="dashboard-header">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <div class="header-content">
                    <h1 class="dashboard-title">
                        <i class="fas fa-tachometer-alt me-3"></i>
                        Dashboard Admin
                    </h1>
                    <p class="dashboard-subtitle">Selamat datang kembali! Kelola cafe Anda dengan mudah</p>
                    <div class="dashboard-time">
                        <i class="fas fa-clock me-2"></i>
                        <span id="currentTime"></span>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 text-end">
                <div class="header-actions">
                    <div class="quick-stats">
                        <div class="quick-stat-item">
                            <span class="quick-number">{{ $stats['today_orders'] }}</span>
                            <span class="quick-label">Pesanan Hari Ini</span>
                        </div>
                        <div class="quick-stat-item">
                            <span class="quick-number">Rp {{ number_format($stats['today_revenue'] / 1000) }}K</span>
                            <span class="quick-label">Pendapatan Hari Ini</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ENHANCED STATISTICS CARDS --}}
    <div class="stats-dashboard-grid">
        <div class="dashboard-stat-card stat-menus">
            <div class="stat-card-header">
                <div class="stat-icon">
                    <i class="fas fa-utensils"></i>
                </div>
                <div class="stat-badge">Menu</div>
            </div>
            <div class="stat-card-body">
                <div class="stat-main-number">{{ $stats['total_menus'] }}</div>
                <div class="stat-label">Total Menu Tersedia</div>
                <div class="stat-progress">
                    <div class="progress-bar" style="width: 85%"></div>
                </div>
                <div class="stat-change positive">
                    <i class="fas fa-arrow-up"></i>
                    <span>+3 menu baru</span>
                </div>
            </div>
        </div>

        <div class="dashboard-stat-card stat-orders">
            <div class="stat-card-header">
                <div class="stat-icon">
                    <i class="fas fa-shopping-cart"></i>
                </div>
                <div class="stat-badge">Pesanan</div>
            </div>
            <div class="stat-card-body">
                <div class="stat-main-number">{{ $stats['total_orders'] }}</div>
                <div class="stat-label">Total Pesanan</div>
                <div class="stat-progress">
                    <div class="progress-bar" style="width: 92%"></div>
                </div>
                <div class="stat-change positive">
                    <i class="fas fa-arrow-up"></i>
                    <span>+{{ $stats['today_orders'] }} hari ini</span>
                </div>
            </div>
        </div>

        <div class="dashboard-stat-card stat-customers">
            <div class="stat-card-header">
                <div class="stat-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-badge">Pelanggan</div>
            </div>
            <div class="stat-card-body">
                <div class="stat-main-number">{{ $stats['total_customers'] }}</div>
                <div class="stat-label">Total Pelanggan</div>
                <div class="stat-progress">
                    <div class="progress-bar" style="width: 78%"></div>
                </div>
                <div class="stat-change positive">
                    <i class="fas fa-arrow-up"></i>
                    <span>+12% bulan ini</span>
                </div>
            </div>
        </div>

        <div class="dashboard-stat-card stat-revenue">
            <div class="stat-card-header">
                <div class="stat-icon">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
                <div class="stat-badge">Pendapatan</div>
            </div>
            <div class="stat-card-body">
                <div class="stat-main-number">Rp {{ number_format($stats['total_revenue'] / 1000000, 1) }}M</div>
                <div class="stat-label">Total Pendapatan</div>
                <div class="stat-progress">
                    <div class="progress-bar" style="width: 95%"></div>
                </div>
                <div class="stat-change positive">
                    <i class="fas fa-arrow-up"></i>
                    <span>+Rp {{ number_format($stats['today_revenue'] / 1000) }}K hari ini</span>
                </div>
            </div>
        </div>
    </div>

    {{-- QUICK ACTIONS --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header bg-gradient-primary text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-bolt me-2"></i>Aksi Cepat
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-3 col-md-6 mb-3">
                            <a href="{{ route('menu.create') }}" class="btn btn-outline-primary btn-lg w-100 h-100 d-flex flex-column justify-content-center align-items-center text-decoration-none">
                                <i class="fas fa-plus-circle fa-3x mb-2"></i>
                                <span class="fw-bold">Tambah Menu Baru</span>
                                <small class="text-muted">Buat menu baru untuk cafe</small>
                            </a>
                        </div>

                        <div class="col-lg-3 col-md-6 mb-3">
                            <a href="{{ route('menu.index') }}" class="btn btn-outline-success btn-lg w-100 h-100 d-flex flex-column justify-content-center align-items-center text-decoration-none">
                                <i class="fas fa-list fa-3x mb-2"></i>
                                <span class="fw-bold">Lihat Semua Menu</span>
                                <small class="text-muted">Kelola daftar menu</small>
                            </a>
                        </div>

                        <div class="col-lg-3 col-md-6 mb-3">
                            <a href="{{ route('admin.sales-report') }}" class="btn btn-outline-info btn-lg w-100 h-100 d-flex flex-column justify-content-center align-items-center text-decoration-none">
                                <i class="fas fa-chart-line fa-3x mb-2"></i>
                                <span class="fw-bold">Laporan Penjualan</span>
                                <small class="text-muted">Analisis penjualan</small>
                            </a>
                        </div>

                        <div class="col-lg-3 col-md-6 mb-3">
                            <a href="{{ route('admin.settings') }}" class="btn btn-outline-warning btn-lg w-100 h-100 d-flex flex-column justify-content-center align-items-center text-decoration-none">
                                <i class="fas fa-cog fa-3x mb-2"></i>
                                <span class="fw-bold">Pengaturan</span>
                                <small class="text-muted">Konfigurasi sistem</small>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- TODAY'S SUMMARY --}}
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header bg-gradient-success text-white">
                    <h6 class="mb-0">
                        <i class="fas fa-calendar-day me-2"></i>Ringkasan Hari Ini
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-6">
                            <div class="border-end">
                                <h4 class="text-success">{{ $stats['today_orders'] }}</h4>
                                <small class="text-muted">Pesanan Hari Ini</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <h4 class="text-success">Rp {{ number_format($stats['today_revenue']) }}</h4>
                            <small class="text-muted">Pendapatan Hari Ini</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header bg-gradient-danger text-white">
                    <h6 class="mb-0">
                        <i class="fas fa-exclamation-triangle me-2"></i>Perlu Perhatian
                    </h6>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="text-danger mb-0">{{ $stats['pending_orders'] }}</h5>
                            <small class="text-muted">Pesanan Menunggu</small>
                        </div>
                        <div>
                            <a href="{{ route('admin.orders') }}" class="btn btn-sm btn-outline-danger">
                                Lihat Detail
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- RECENT ORDERS & POPULAR MENUS --}}
    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow">
                <div class="card-header">
                    <h6 class="mb-0">
                        <i class="fas fa-clock me-2"></i>Pesanan Terbaru
                    </h6>
                </div>
                <div class="card-body">
                    @if($recent_orders->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>No. Pesanan</th>
                                        <th>Pelanggan</th>
                                        <th>Total</th>
                                        <th>Status</th>
                                        <th>Waktu</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recent_orders as $order)
                                    <tr>
                                        <td><strong>{{ $order->order_number }}</strong></td>
                                        <td>{{ $order->customer->nama }}</td>
                                        <td>Rp {{ number_format($order->total_amount) }}</td>
                                        <td>
                                            <span class="badge bg-{{ $order->status == 'completed' ? 'success' : ($order->status == 'pending' ? 'warning' : 'info') }}">
                                                {{ ucfirst($order->status) }}
                                            </span>
                                        </td>
                                        <td>{{ $order->created_at->diffForHumans() }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center text-muted py-4">
                            <i class="fas fa-inbox fa-3x mb-3"></i>
                            <p>Belum ada pesanan</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow">
                <div class="card-header">
                    <h6 class="mb-0">
                        <i class="fas fa-star me-2"></i>Menu Populer
                    </h6>
                </div>
                <div class="card-body">
                    @if($popular_menus->count() > 0)
                        @foreach($popular_menus as $menu)
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                <strong>{{ $menu->menu_name }}</strong>
                                <br>
                                <small class="text-muted">{{ $menu->total_ordered }} kali dipesan</small>
                            </div>
                            <div class="text-end">
                                <span class="badge bg-primary">{{ $menu->total_ordered }}</span>
                            </div>
                        </div>
                        @endforeach
                    @else
                        <div class="text-center text-muted py-4">
                            <i class="fas fa-chart-bar fa-2x mb-2"></i>
                            <p>Belum ada data</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

</div>

<style>
/* Enhanced Dashboard Styles */
.dashboard-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 2rem 0;
    margin: -1.5rem -15px 2rem -15px;
    border-radius: 0 0 30px 30px;
}

.dashboard-title {
    font-size: 2.8rem;
    font-weight: 700;
    margin-bottom: 0.5rem;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
}

.dashboard-subtitle {
    font-size: 1.2rem;
    opacity: 0.9;
    margin-bottom: 1rem;
}

.dashboard-time {
    font-size: 1rem;
    opacity: 0.8;
    background: rgba(255,255,255,0.1);
    padding: 8px 15px;
    border-radius: 20px;
    display: inline-block;
}

.quick-stats {
    display: flex;
    gap: 1.5rem;
    justify-content: flex-end;
}

.quick-stat-item {
    text-align: center;
    background: rgba(255,255,255,0.1);
    padding: 1rem;
    border-radius: 15px;
    backdrop-filter: blur(10px);
}

.quick-number {
    display: block;
    font-size: 1.5rem;
    font-weight: 700;
    color: #ffd700;
}

.quick-label {
    font-size: 0.8rem;
    opacity: 0.8;
}

.stats-dashboard-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 1.5rem;
    margin-bottom: 2rem;
}

.dashboard-stat-card {
    background: white;
    border-radius: 20px;
    padding: 0;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    transition: all 0.3s ease;
    overflow: hidden;
    position: relative;
}

.dashboard-stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 20px 40px rgba(0,0,0,0.15);
}

.stat-card-header {
    padding: 1.5rem 1.5rem 0 1.5rem;
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
}

.stat-icon {
    width: 60px;
    height: 60px;
    border-radius: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    color: white;
}

.stat-menus .stat-icon { background: linear-gradient(45deg, #667eea, #764ba2); }
.stat-orders .stat-icon { background: linear-gradient(45deg, #f093fb, #f5576c); }
.stat-customers .stat-icon { background: linear-gradient(45deg, #4facfe, #00f2fe); }
.stat-revenue .stat-icon { background: linear-gradient(45deg, #43e97b, #38f9d7); }

.stat-badge {
    background: rgba(0,0,0,0.05);
    color: #666;
    padding: 5px 12px;
    border-radius: 15px;
    font-size: 0.8rem;
    font-weight: 600;
}

.stat-card-body {
    padding: 0 1.5rem 1.5rem 1.5rem;
}

.stat-main-number {
    font-size: 2.5rem;
    font-weight: 700;
    color: #2c3e50;
    margin: 1rem 0 0.5rem 0;
}

.stat-label {
    color: #6c757d;
    font-weight: 500;
    margin-bottom: 1rem;
}

.stat-progress {
    background: #f8f9fa;
    height: 6px;
    border-radius: 3px;
    overflow: hidden;
    margin-bottom: 1rem;
}

.progress-bar {
    height: 100%;
    border-radius: 3px;
    transition: width 0.3s ease;
}

.stat-menus .progress-bar { background: linear-gradient(45deg, #667eea, #764ba2); }
.stat-orders .progress-bar { background: linear-gradient(45deg, #f093fb, #f5576c); }
.stat-customers .progress-bar { background: linear-gradient(45deg, #4facfe, #00f2fe); }
.stat-revenue .progress-bar { background: linear-gradient(45deg, #43e97b, #38f9d7); }

.stat-change {
    display: flex;
    align-items: center;
    gap: 5px;
    font-size: 0.85rem;
    font-weight: 500;
}

.stat-change.positive {
    color: #28a745;
}

.stat-change.negative {
    color: #dc3545;
}

.bg-gradient-primary {
    background: linear-gradient(45deg, #007bff, #0056b3);
}
.bg-gradient-success {
    background: linear-gradient(45deg, #28a745, #1e7e34);
}
.bg-gradient-danger {
    background: linear-gradient(45deg, #dc3545, #bd2130);
}
.text-lg {
    font-size: 1.5rem;
}
.btn:hover {
    transform: translateY(-2px);
    transition: all 0.3s ease;
}

/* Enhanced Quick Actions */
.card {
    border: none;
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    transition: all 0.3s ease;
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 20px 40px rgba(0,0,0,0.15);
}

.card-header {
    border-radius: 20px 20px 0 0 !important;
    border-bottom: none;
    padding: 1.5rem;
}

.btn-outline-primary:hover,
.btn-outline-success:hover,
.btn-outline-info:hover,
.btn-outline-warning:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
}

/* Responsive */
@media (max-width: 768px) {
    .dashboard-title { font-size: 2rem; }
    .quick-stats { 
        flex-direction: column; 
        gap: 1rem;
        margin-top: 1rem;
    }
    .stats-dashboard-grid { grid-template-columns: 1fr; }
    .dashboard-header { margin: -1.5rem -15px 1rem -15px; }
}
</style>

<script>
// Real-time clock
function updateTime() {
    const now = new Date();
    const options = { 
        weekday: 'long', 
        year: 'numeric', 
        month: 'long', 
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    };
    document.getElementById('currentTime').textContent = now.toLocaleDateString('id-ID', options);
}

// Update time immediately and then every minute
updateTime();
setInterval(updateTime, 60000);

// Animate progress bars on load
document.addEventListener('DOMContentLoaded', function() {
    const progressBars = document.querySelectorAll('.progress-bar');
    progressBars.forEach(bar => {
        const width = bar.style.width;
        bar.style.width = '0%';
        setTimeout(() => {
            bar.style.width = width;
        }, 500);
    });
});
</script>

</x-app-layout>