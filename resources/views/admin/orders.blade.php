<x-app-layout title="Kelola Pesanan">

<div class="container-fluid mt-4">
    
    {{-- HEADER --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="fw-bold text-primary">
                        <i class="fas fa-shopping-cart me-2"></i>Kelola Pesanan
                    </h2>
                    <p class="text-muted">Pantau dan kelola semua pesanan pelanggan</p>
                </div>
                <a href="{{ route('admin.dashboard-new') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Kembali ke Dashboard
                </a>
            </div>
        </div>
    </div>

    {{-- FILTER TABS --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-body">
                    <ul class="nav nav-pills" id="orderTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="all-tab" data-bs-toggle="pill" data-bs-target="#all" type="button">
                                <i class="fas fa-list me-2"></i>Semua Pesanan
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="pending-tab" data-bs-toggle="pill" data-bs-target="#pending" type="button">
                                <i class="fas fa-clock me-2"></i>Menunggu
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="preparing-tab" data-bs-toggle="pill" data-bs-target="#preparing" type="button">
                                <i class="fas fa-utensils me-2"></i>Diproses
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="completed-tab" data-bs-toggle="pill" data-bs-target="#completed" type="button">
                                <i class="fas fa-check me-2"></i>Selesai
                            </button>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    {{-- ORDERS CONTENT --}}
    <div class="row">
        <div class="col-12">
            <div class="tab-content" id="orderTabsContent">
                
                {{-- ALL ORDERS --}}
                <div class="tab-pane fade show active" id="all" role="tabpanel">
                    <div class="card shadow">
                        <div class="card-header bg-primary text-white">
                            <h6 class="mb-0">Semua Pesanan ({{ $orders->count() }})</h6>
                        </div>
                        <div class="card-body">
                            @if($orders->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>No. Pesanan</th>
                                                <th>Pelanggan</th>
                                                <th>Meja</th>
                                                <th>Items</th>
                                                <th>Total</th>
                                                <th>Status</th>
                                                <th>Waktu</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($orders as $order)
                                            <tr>
                                                <td><strong>{{ $order->order_number }}</strong></td>
                                                <td>{{ $order->customer->nama }}</td>
                                                <td>
                                                    @if($order->table_number)
                                                        <span class="badge bg-info">Meja {{ $order->table_number }}</span>
                                                    @else
                                                        <span class="text-muted">-</span>
                                                    @endif
                                                </td>
                                                <td><span class="badge bg-secondary">{{ $order->orderItems->count() }} items</span></td>
                                                <td class="fw-bold">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                                                <td>
                                                    @php
                                                        $statusColors = [
                                                            'pending' => 'warning',
                                                            'confirmed' => 'info',
                                                            'preparing' => 'primary',
                                                            'ready' => 'success',
                                                            'completed' => 'success',
                                                            'cancelled' => 'danger'
                                                        ];
                                                        $statusLabels = [
                                                            'pending' => 'Menunggu',
                                                            'confirmed' => 'Dikonfirmasi',
                                                            'preparing' => 'Diproses',
                                                            'ready' => 'Siap',
                                                            'completed' => 'Selesai',
                                                            'cancelled' => 'Dibatalkan'
                                                        ];
                                                    @endphp
                                                    <span class="badge bg-{{ $statusColors[$order->status] ?? 'secondary' }}">
                                                        {{ $statusLabels[$order->status] ?? ucfirst($order->status) }}
                                                    </span>
                                                </td>
                                                <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                                                <td>
                                                    <div class="btn-group btn-group-sm">
                                                        <button class="btn btn-outline-primary" onclick="viewOrderDetail({{ $order->id }})" title="Lihat Detail">
                                                            <i class="fas fa-eye"></i>
                                                        </button>
                                                        @if($order->status === 'pending')
                                                            <button class="btn btn-outline-success" onclick="updateOrderStatus({{ $order->id }}, 'confirmed')" title="Konfirmasi">
                                                                <i class="fas fa-check"></i>
                                                            </button>
                                                        @elseif($order->status === 'confirmed')
                                                            <button class="btn btn-outline-primary" onclick="updateOrderStatus({{ $order->id }}, 'preparing')" title="Mulai Proses">
                                                                <i class="fas fa-utensils"></i>
                                                            </button>
                                                        @elseif($order->status === 'preparing')
                                                            <button class="btn btn-outline-success" onclick="updateOrderStatus({{ $order->id }}, 'ready')" title="Siap Disajikan">
                                                                <i class="fas fa-bell"></i>
                                                            </button>
                                                        @elseif($order->status === 'ready')
                                                            <button class="btn btn-outline-success" onclick="updateOrderStatus({{ $order->id }}, 'completed')" title="Selesai">
                                                                <i class="fas fa-check-double"></i>
                                                            </button>
                                                        @endif
                                                    </div>
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="text-center py-5">
                                    <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                    <h5 class="text-muted">Belum Ada Pesanan</h5>
                                    <p class="text-muted">Pesanan dari pelanggan akan muncul di sini</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- PENDING ORDERS --}}
                <div class="tab-pane fade" id="pending" role="tabpanel">
                    <div class="card shadow">
                        <div class="card-header bg-warning text-white">
                            <h6 class="mb-0">Pesanan Menunggu Konfirmasi</h6>
                        </div>
                        <div class="card-body">
                            <div id="pendingOrdersContent">
                                <div class="text-center py-4">
                                    <i class="fas fa-clock fa-3x text-warning mb-3"></i>
                                    <h5>Memuat pesanan menunggu...</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- PREPARING ORDERS --}}
                <div class="tab-pane fade" id="preparing" role="tabpanel">
                    <div class="card shadow">
                        <div class="card-header bg-info text-white">
                            <h6 class="mb-0">Pesanan Sedang Diproses</h6>
                        </div>
                        <div class="card-body">
                            <div id="preparingOrdersContent">
                                <div class="text-center py-4">
                                    <i class="fas fa-utensils fa-3x text-info mb-3"></i>
                                    <h5>Memuat pesanan yang diproses...</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- COMPLETED ORDERS --}}
                <div class="tab-pane fade" id="completed" role="tabpanel">
                    <div class="card shadow">
                        <div class="card-header bg-success text-white">
                            <h6 class="mb-0">Pesanan Selesai</h6>
                        </div>
                        <div class="card-body">
                            <div id="completedOrdersContent">
                                <div class="text-center py-4">
                                    <i class="fas fa-check fa-3x text-success mb-3"></i>
                                    <h5>Memuat pesanan selesai...</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

</div>

{{-- ORDER DETAIL MODAL --}}
<div class="modal fade" id="orderDetailModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detail Pesanan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="orderDetailContent">
                <div class="text-center">
                    <div class="spinner-border" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script>
// Real orders data from server
const orders = @json($orders);

function getStatusBadge(status) {
    const badges = {
        'pending': 'bg-warning',
        'confirmed': 'bg-info',
        'preparing': 'bg-primary',
        'ready': 'bg-success',
        'completed': 'bg-success',
        'cancelled': 'bg-danger'
    };
    const labels = {
        'pending': 'Menunggu',
        'confirmed': 'Dikonfirmasi',
        'preparing': 'Diproses',
        'ready': 'Siap',
        'completed': 'Selesai',
        'cancelled': 'Dibatalkan'
    };
    return `<span class="badge ${badges[status] || 'bg-secondary'}">${labels[status] || status}</span>`;
}

function formatCurrency(amount) {
    return 'Rp ' + new Intl.NumberFormat('id-ID').format(amount);
}

function formatDate(dateString) {
    return new Date(dateString).toLocaleString('id-ID');
}

function loadOrdersByStatus(status) {
    const filteredOrders = orders.filter(order => order.status === status);
    const contentId = status + 'OrdersContent';
    const content = document.getElementById(contentId);
    
    if (filteredOrders.length === 0) {
        content.innerHTML = `
            <div class="text-center py-4">
                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                <h5>Tidak ada pesanan ${status}</h5>
            </div>
        `;
        return;
    }
    
    let html = '<div class="row">';
    filteredOrders.forEach(order => {
        html += `
            <div class="col-md-6 mb-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h6 class="card-title">${order.order_number}</h6>
                            ${getStatusBadge(order.status)}
                        </div>
                        <p class="card-text">
                            <strong>Pelanggan:</strong> ${order.customer.nama}<br>
                            ${order.table_number ? `<strong>Meja:</strong> ${order.table_number}<br>` : ''}
                            <strong>Items:</strong> ${order.order_items ? order.order_items.length : 0}<br>
                            <strong>Total:</strong> ${formatCurrency(order.total_amount)}<br>
                            <strong>Waktu:</strong> ${formatDate(order.created_at)}
                        </p>
                        <div class="btn-group btn-group-sm">
                            <button class="btn btn-outline-primary" onclick="viewOrderDetail(${order.id})">
                                <i class="fas fa-eye me-1"></i>Detail
                            </button>
                            ${getStatusActionButton(order.id, order.status)}
                        </div>
                    </div>
                </div>
            </div>
        `;
    });
    html += '</div>';
    content.innerHTML = html;
}

function getStatusActionButton(orderId, currentStatus) {
    const actions = {
        'pending': { status: 'confirmed', label: 'Konfirmasi', icon: 'check', class: 'success' },
        'confirmed': { status: 'preparing', label: 'Mulai Proses', icon: 'utensils', class: 'primary' },
        'preparing': { status: 'ready', label: 'Siap', icon: 'bell', class: 'success' },
        'ready': { status: 'completed', label: 'Selesai', icon: 'check-double', class: 'success' }
    };
    
    const action = actions[currentStatus];
    if (!action) return '';
    
    return `
        <button class="btn btn-outline-${action.class}" onclick="updateOrderStatus(${orderId}, '${action.status}')">
            <i class="fas fa-${action.icon} me-1"></i>${action.label}
        </button>
    `;
}

function viewOrderDetail(orderId) {
    const modal = new bootstrap.Modal(document.getElementById('orderDetailModal'));
    const content = document.getElementById('orderDetailContent');
    
    // Show loading
    content.innerHTML = `
        <div class="text-center py-4">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <p class="mt-2 text-muted">Memuat detail pesanan...</p>
        </div>
    `;
    
    // Fetch order details
    fetch(`/admin/orders/${orderId}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const order = data.order;
                content.innerHTML = `
                    <div class="row">
                        <div class="col-md-6">
                            <h6>Informasi Pesanan</h6>
                            <table class="table table-sm">
                                <tr><td>No. Pesanan:</td><td><strong>${order.order_number}</strong></td></tr>
                                <tr><td>Pelanggan:</td><td>${order.customer.nama}</td></tr>
                                <tr><td>Email:</td><td>${order.customer.email}</td></tr>
                                ${order.table_number ? `<tr><td>Meja:</td><td>Meja ${order.table_number}</td></tr>` : ''}
                                <tr><td>Status:</td><td>${getStatusBadge(order.status)}</td></tr>
                                <tr><td>Waktu Pesan:</td><td>${formatDate(order.created_at)}</td></tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h6>Detail Items</h6>
                            <table class="table table-sm">
                                ${order.order_items ? order.order_items.map(item => `
                                    <tr>
                                        <td>${item.menu_name}</td>
                                        <td>${item.quantity}x</td>
                                        <td>${formatCurrency(item.subtotal)}</td>
                                    </tr>
                                `).join('') : '<tr><td colspan="3">No items</td></tr>'}
                                <tr class="table-light">
                                    <td><strong>Subtotal</strong></td>
                                    <td></td>
                                    <td><strong>${formatCurrency(order.subtotal)}</strong></td>
                                </tr>
                                <tr class="table-light">
                                    <td><strong>Pajak (10%)</strong></td>
                                    <td></td>
                                    <td><strong>${formatCurrency(order.tax_amount)}</strong></td>
                                </tr>
                                <tr class="table-dark">
                                    <td><strong>Total</strong></td>
                                    <td></td>
                                    <td><strong>${formatCurrency(order.total_amount)}</strong></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    ${order.notes ? `
                        <div class="row mt-3">
                            <div class="col-12">
                                <h6>Catatan</h6>
                                <p class="text-muted">${order.notes}</p>
                            </div>
                        </div>
                    ` : ''}
                `;
            } else {
                content.innerHTML = `
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        Gagal memuat detail pesanan
                    </div>
                `;
            }
        })
        .catch(error => {
            content.innerHTML = `
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Terjadi kesalahan saat memuat data
                </div>
            `;
        });
    
    modal.show();
}

function updateOrderStatus(orderId, newStatus) {
    const statusLabels = {
        'confirmed': 'dikonfirmasi',
        'preparing': 'diproses',
        'ready': 'siap disajikan',
        'completed': 'selesai'
    };
    
    if (confirm(`Yakin ingin mengubah status pesanan menjadi ${statusLabels[newStatus] || newStatus}?`)) {
        // Show loading
        const btn = event.target.closest('button');
        const originalHTML = btn.innerHTML;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
        btn.disabled = true;
        
        fetch(`/admin/orders/${orderId}/status`, {
            method: 'PATCH',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ status: newStatus })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Reload page to show updated data
                location.reload();
            } else {
                alert('Gagal mengubah status pesanan: ' + (data.message || 'Silakan coba lagi'));
            }
        })
        .catch(error => {
            alert('Terjadi kesalahan saat mengubah status pesanan');
        })
        .finally(() => {
            btn.innerHTML = originalHTML;
            btn.disabled = false;
        });
    }
}

// Initialize
document.addEventListener('DOMContentLoaded', function() {
    // Tab change handlers
    document.getElementById('pending-tab').addEventListener('click', () => loadOrdersByStatus('pending'));
    document.getElementById('preparing-tab').addEventListener('click', () => loadOrdersByStatus('preparing'));
    document.getElementById('completed-tab').addEventListener('click', () => loadOrdersByStatus('completed'));
});
</script>

</x-app-layout>