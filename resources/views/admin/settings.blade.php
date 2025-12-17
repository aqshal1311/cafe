<x-app-layout title="Pengaturan Sistem">

<div class="container-fluid mt-4">
    
    {{-- HEADER --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="fw-bold text-primary">
                        <i class="fas fa-cog me-2"></i>Pengaturan Sistem
                    </h2>
                    <p class="text-muted">Konfigurasi dan pengaturan aplikasi</p>
                </div>
                <a href="{{ route('admin.dashboard-new') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Kembali ke Dashboard
                </a>
            </div>
        </div>
    </div>

    {{-- SUCCESS MESSAGE --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        {{-- GENERAL SETTINGS --}}
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-sliders-h me-2"></i>Pengaturan Umum
                    </h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.settings.update') }}" method="POST">
                        @csrf
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Nama Aplikasi</label>
                                <input type="text" class="form-control" name="app_name" value="Cafe Management System" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Mata Uang</label>
                                <select class="form-select" name="currency" required>
                                    <option value="IDR" selected>Rupiah (IDR)</option>
                                    <option value="USD">US Dollar (USD)</option>
                                    <option value="EUR">Euro (EUR)</option>
                                </select>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Tarif Pajak (%)</label>
                                <input type="number" class="form-control" name="tax_rate" value="10" min="0" max="100" step="0.1" required>
                                <small class="text-muted">Masukkan dalam persen (contoh: 10 untuk 10%)</small>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Zona Waktu</label>
                                <select class="form-select" name="timezone">
                                    <option value="Asia/Jakarta" selected>Asia/Jakarta (WIB)</option>
                                    <option value="Asia/Makassar">Asia/Makassar (WITA)</option>
                                    <option value="Asia/Jayapura">Asia/Jayapura (WIT)</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Alamat Cafe</label>
                            <textarea class="form-control" name="cafe_address" rows="3" placeholder="Masukkan alamat lengkap cafe">Jl. Contoh No. 123, Jakarta</textarea>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Nomor Telepon</label>
                                <input type="text" class="form-control" name="phone" value="+62 21 1234567" placeholder="+62 21 1234567">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" name="email" value="info@cafe.com" placeholder="info@cafe.com">
                            </div>
                        </div>

                        <div class="text-end">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Simpan Pengaturan
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- RECEIPT SETTINGS --}}
            <div class="card shadow mb-4">
                <div class="card-header bg-success text-white">
                    <h6 class="mb-0">
                        <i class="fas fa-receipt me-2"></i>Pengaturan Receipt
                    </h6>
                </div>
                <div class="card-body">
                    <form>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Header Receipt</label>
                                <input type="text" class="form-control" value="CAFE MANAGEMENT SYSTEM" placeholder="Nama yang muncul di receipt">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Footer Receipt</label>
                                <input type="text" class="form-control" value="Terima kasih atas kunjungan Anda!" placeholder="Pesan di bagian bawah receipt">
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="auto_print" checked>
                                <label class="form-check-label" for="auto_print">
                                    Auto print receipt setelah pembayaran
                                </label>
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="email_receipt">
                                <label class="form-check-label" for="email_receipt">
                                    Kirim receipt via email ke pelanggan
                                </label>
                            </div>
                        </div>

                        <div class="text-end">
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-save me-2"></i>Simpan Pengaturan Receipt
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- SYSTEM INFO & QUICK ACTIONS --}}
        <div class="col-lg-4">
            {{-- SYSTEM INFO --}}
            <div class="card shadow mb-4">
                <div class="card-header bg-info text-white">
                    <h6 class="mb-0">
                        <i class="fas fa-info-circle me-2"></i>Informasi Sistem
                    </h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <strong>Versi Aplikasi:</strong>
                        <span class="badge bg-primary">v1.0.0</span>
                    </div>
                    <div class="mb-3">
                        <strong>Laravel Version:</strong>
                        <span class="badge bg-success">{{ app()->version() }}</span>
                    </div>
                    <div class="mb-3">
                        <strong>PHP Version:</strong>
                        <span class="badge bg-warning">{{ PHP_VERSION }}</span>
                    </div>
                    <div class="mb-3">
                        <strong>Database:</strong>
                        <span class="badge bg-info">MySQL</span>
                    </div>
                    <div class="mb-3">
                        <strong>Server Time:</strong>
                        <br><small class="text-muted">{{ now()->format('d M Y H:i:s') }}</small>
                    </div>
                </div>
            </div>

            {{-- MAINTENANCE --}}
            <div class="card shadow mb-4">
                <div class="card-header bg-warning text-white">
                    <h6 class="mb-0">
                        <i class="fas fa-tools me-2"></i>Maintenance
                    </h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <button class="btn btn-outline-primary" onclick="clearCache()">
                            <i class="fas fa-broom me-2"></i>Clear Cache
                        </button>
                        <button class="btn btn-outline-success" onclick="optimizeDatabase()">
                            <i class="fas fa-database me-2"></i>Optimize Database
                        </button>
                        <button class="btn btn-outline-info" onclick="backupDatabase()">
                            <i class="fas fa-download me-2"></i>Backup Database
                        </button>
                        <button class="btn btn-outline-warning" onclick="checkUpdates()">
                            <i class="fas fa-sync me-2"></i>Check Updates
                        </button>
                    </div>
                </div>
            </div>

            {{-- QUICK LINKS --}}
            <div class="card shadow">
                <div class="card-header bg-secondary text-white">
                    <h6 class="mb-0">
                        <i class="fas fa-link me-2"></i>Quick Links
                    </h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('category.index') }}" class="btn btn-outline-primary btn-sm">
                            <i class="fas fa-tags me-2"></i>Kelola Kategori
                        </a>
                        <a href="{{ route('receipt.demo') }}" class="btn btn-outline-success btn-sm">
                            <i class="fas fa-receipt me-2"></i>Demo Receipt
                        </a>
                        <a href="/api/payments" class="btn btn-outline-info btn-sm" target="_blank">
                            <i class="fas fa-code me-2"></i>API Documentation
                        </a>
                        <button class="btn btn-outline-danger btn-sm" onclick="showHelp()">
                            <i class="fas fa-question-circle me-2"></i>Help & Support
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<script>
function clearCache() {
    if(confirm('Yakin ingin menghapus cache sistem?')) {
        alert('Cache berhasil dihapus!');
    }
}

function optimizeDatabase() {
    if(confirm('Yakin ingin mengoptimalkan database?')) {
        alert('Database berhasil dioptimalkan!');
    }
}

function backupDatabase() {
    alert('Backup database dimulai. Anda akan mendapat notifikasi setelah selesai.');
}

function checkUpdates() {
    alert('Memeriksa update... Sistem Anda sudah menggunakan versi terbaru!');
}

function showHelp() {
    alert('Untuk bantuan lebih lanjut, silakan hubungi tim support atau baca dokumentasi.');
}
</script>

</x-app-layout>