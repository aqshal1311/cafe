<x-app-layout title="Laporan Penjualan">

<div class="container-fluid mt-4">
    
    {{-- HEADER --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="fw-bold text-primary">
                        <i class="fas fa-chart-line me-2"></i>Laporan Penjualan
                    </h2>
                    <p class="text-muted">Analisis penjualan dan performa bisnis</p>
                </div>
                <a href="{{ route('admin.dashboard-new') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Kembali ke Dashboard
                </a>
            </div>
        </div>
    </div>

    {{-- DATE FILTER --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-body">
                    <form method="GET" action="{{ route('admin.sales-report') }}" class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Tanggal Mulai</label>
                            <input type="date" class="form-control" name="start_date" value="{{ $startDate }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Tanggal Akhir</label>
                            <input type="date" class="form-control" name="end_date" value="{{ $endDate }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">&nbsp;</label>
                            <div>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-search me-2"></i>Filter
                                </button>
                                <a href="{{ route('admin.sales-report') }}" class="btn btn-outline-secondary">Reset</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- SALES SUMMARY --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-calendar-alt me-2"></i>Ringkasan Penjualan Harian
                    </h5>
                </div>
                <div class="card-body">
                    @if($sales_summary->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Tanggal</th>
                                        <th>Total Transaksi</th>
                                        <th>Total Pendapatan</th>
                                        <th>Rata-rata Transaksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($sales_summary as $summary)
                                    <tr>
                                        <td>{{ \Carbon\Carbon::parse($summary->sale_date)->format('d M Y') }}</td>
                                        <td>
                                            <span class="badge bg-info">{{ $summary->total_transactions }}</span>
                                        </td>
                                        <td class="fw-bold text-success">Rp {{ number_format($summary->total_revenue) }}</td>
                                        <td>Rp {{ number_format($summary->average_transaction) }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                                <tfoot class="table-dark">
                                    <tr>
                                        <th>Total</th>
                                        <th>{{ $sales_summary->sum('total_transactions') }} transaksi</th>
                                        <th>Rp {{ number_format($sales_summary->sum('total_revenue')) }}</th>
                                        <th>Rp {{ number_format($sales_summary->avg('average_transaction')) }}</th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    @else
                        <div class="text-center text-muted py-5">
                            <i class="fas fa-chart-line fa-4x mb-3"></i>
                            <h5>Tidak ada data penjualan</h5>
                            <p>Belum ada transaksi pada periode yang dipilih</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        {{-- PAYMENT METHODS --}}
        <div class="col-lg-6">
            <div class="card shadow">
                <div class="card-header bg-success text-white">
                    <h6 class="mb-0">
                        <i class="fas fa-credit-card me-2"></i>Metode Pembayaran
                    </h6>
                </div>
                <div class="card-body">
                    @if($payment_methods->count() > 0)
                        @foreach($payment_methods as $method)
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                <strong>{{ ucfirst(str_replace('_', ' ', $method->payment_method)) }}</strong>
                                <br>
                                <small class="text-muted">{{ $method->count }} transaksi</small>
                            </div>
                            <div class="text-end">
                                <div class="fw-bold">Rp {{ number_format($method->total) }}</div>
                                <div class="progress" style="width: 100px; height: 6px;">
                                    <div class="progress-bar bg-success" 
                                         style="width: {{ ($method->total / $payment_methods->sum('total')) * 100 }}%"></div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    @else
                        <div class="text-center text-muted py-4">
                            <i class="fas fa-credit-card fa-2x mb-2"></i>
                            <p>Belum ada data pembayaran</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- TOP SELLING ITEMS --}}
        <div class="col-lg-6">
            <div class="card shadow">
                <div class="card-header bg-warning text-white">
                    <h6 class="mb-0">
                        <i class="fas fa-trophy me-2"></i>Menu Terlaris
                    </h6>
                </div>
                <div class="card-body">
                    @if($top_items->count() > 0)
                        @foreach($top_items as $index => $item)
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="d-flex align-items-center">
                                <span class="badge bg-{{ $index < 3 ? 'warning' : 'secondary' }} me-2">
                                    {{ $index + 1 }}
                                </span>
                                <div>
                                    <strong>{{ $item->menu_name }}</strong>
                                    <br>
                                    <small class="text-muted">{{ $item->total_quantity }} terjual</small>
                                </div>
                            </div>
                            <div class="text-end">
                                <div class="fw-bold text-success">Rp {{ number_format($item->total_revenue) }}</div>
                            </div>
                        </div>
                        @endforeach
                    @else
                        <div class="text-center text-muted py-4">
                            <i class="fas fa-trophy fa-2x mb-2"></i>
                            <p>Belum ada data penjualan</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- EXPORT OPTIONS --}}
    <div class="row">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-body text-center">
                    <h6 class="mb-3">Export Laporan</h6>
                    <button class="btn btn-outline-success me-2" onclick="exportToExcel()">
                        <i class="fas fa-file-excel me-2"></i>Export ke Excel
                    </button>
                    <button class="btn btn-outline-danger me-2" onclick="exportToPDF()">
                        <i class="fas fa-file-pdf me-2"></i>Export ke PDF
                    </button>
                    <button class="btn btn-outline-primary" onclick="window.print()">
                        <i class="fas fa-print me-2"></i>Print Laporan
                    </button>
                </div>
            </div>
        </div>
    </div>

</div>

<script>
function exportToExcel() {
    alert('Fitur export Excel akan segera tersedia!');
}

function exportToPDF() {
    alert('Fitur export PDF akan segera tersedia!');
}
</script>

<style>
@media print {
    .btn, .card-header {
        display: none !important;
    }
}
</style>

</x-app-layout>