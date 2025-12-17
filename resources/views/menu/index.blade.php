<x-app-layout title="Kelola Menu Café">

<!-- Enhanced Admin Header -->
<div class="admin-header">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <div class="header-content">
                    <h1 class="admin-title">
                        <i class="fas fa-utensils me-3"></i>
                        Kelola Menu Café
                    </h1>
                    <p class="admin-subtitle">Kelola semua menu dan kategori cafe Anda dengan mudah</p>
                    <div class="breadcrumb-nav">
                        <span class="breadcrumb-item">
                            <i class="fas fa-home me-1"></i>Dashboard
                        </span>
                        <i class="fas fa-chevron-right mx-2"></i>
                        <span class="breadcrumb-item active">Menu Management</span>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 text-end">
                <div class="header-actions">
                    <a href="{{ route('menu.create') }}" class="btn btn-primary-custom">
                        <i class="fas fa-plus me-2"></i>Tambah Menu Baru
                    </a>
                    <button class="btn btn-danger-custom" id="bulkDeleteBtn" style="display: none;">
                        <i class="fas fa-trash me-2"></i>Hapus Terpilih
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container mt-4">

    {{-- ENHANCED SEARCH & FILTER BAR --}}
    <div class="admin-controls-card">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="search-section">
                    <h6 class="control-title">
                        <i class="fas fa-search me-2"></i>Pencarian Menu
                    </h6>
                    <form method="GET" action="{{ route('menu.search') }}">
                        <div class="search-wrapper">
                            <input type="text" name="q" class="search-input-admin" 
                                   placeholder="Cari berdasarkan nama, kategori, atau deskripsi..."
                                   value="{{ request('q') }}">
                            <button class="search-btn" type="submit">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="filter-section">
                    <h6 class="control-title">
                        <i class="fas fa-filter me-2"></i>Filter Kategori
                    </h6>
                    <form method="GET" action="{{ route('menu.index') }}" class="filter-form">
                        <div class="filter-wrapper">
                            <select name="category" class="filter-select" onchange="this.form.submit()">
                                <option value="">-- Semua Kategori --</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}"
                                        {{ request('category') == $cat->id ? 'selected' : '' }}>
                                        {{ $cat->nama }}
                                    </option>
                                @endforeach
                            </select>
                            @if(request('category') || request('q'))
                                <a href="{{ route('menu.index') }}" class="reset-btn">
                                    <i class="fas fa-times"></i>
                                </a>
                            @endif
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- BULK ACTIONS --}}
    <div class="content-card mb-4" id="bulkActionsCard" style="display: none;">
        <form id="bulkForm" method="POST" action="{{ route('menu.bulk-delete') }}">
            @csrf
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span id="selectedCount">0</span> menu terpilih
                </div>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-outline-primary" onclick="selectAll()">
                        <i class="fas fa-check-square me-1"></i>Pilih Semua
                    </button>
                    <button type="button" class="btn btn-outline-secondary" onclick="deselectAll()">
                        <i class="fas fa-square me-1"></i>Batal Pilih
                    </button>
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus menu yang dipilih?')">
                        <i class="fas fa-trash me-1"></i>Hapus Terpilih
                    </button>
                </div>
            </div>
        </form>
    </div>

    {{-- SUCCESS MESSAGE --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- ENHANCED STATISTICS --}}
    <div class="stats-grid">
        <div class="stat-card-modern stat-primary">
            <div class="stat-icon">
                <i class="fas fa-utensils"></i>
            </div>
            <div class="stat-content">
                <div class="stat-number">{{ $menus->count() }}</div>
                <div class="stat-label">Total Menu</div>
                <div class="stat-trend">
                    <i class="fas fa-arrow-up"></i>
                    <span>+12% dari bulan lalu</span>
                </div>
            </div>
        </div>

        <div class="stat-card-modern stat-success">
            <div class="stat-icon">
                <i class="fas fa-tags"></i>
            </div>
            <div class="stat-content">
                <div class="stat-number">{{ $categories->count() }}</div>
                <div class="stat-label">Kategori</div>
                <div class="stat-trend">
                    <i class="fas fa-minus"></i>
                    <span>Stabil</span>
                </div>
            </div>
        </div>

        <div class="stat-card-modern stat-warning">
            <div class="stat-icon">
                <i class="fas fa-coins"></i>
            </div>
            <div class="stat-content">
                <div class="stat-number">Rp {{ number_format($menus->avg('harga') ?? 0) }}</div>
                <div class="stat-label">Harga Rata-rata</div>
                <div class="stat-trend">
                    <i class="fas fa-arrow-up"></i>
                    <span>+5% dari bulan lalu</span>
                </div>
            </div>
        </div>

        <div class="stat-card-modern stat-info">
            <div class="stat-icon">
                <i class="fas fa-crown"></i>
            </div>
            <div class="stat-content">
                <div class="stat-number">Rp {{ number_format($menus->max('harga') ?? 0) }}</div>
                <div class="stat-label">Harga Tertinggi</div>
                <div class="stat-trend">
                    <i class="fas fa-star"></i>
                    <span>Menu Premium</span>
                </div>
            </div>
        </div>
    </div>

    {{-- MENU GRID --}}
    @if($menus->count() == 0)
        <div class="content-card text-center py-5">
            <i class="fas fa-utensils fa-4x text-muted mb-3"></i>
            <h4 class="text-muted">
                @if(request('q'))
                    Tidak ada menu yang ditemukan untuk "{{ request('q') }}"
                @elseif(request('category'))
                    Tidak ada menu dalam kategori ini
                @else
                    Belum ada menu yang ditambahkan
                @endif
            </h4>
            <p class="text-muted">
                @if(request('q') || request('category'))
                    Coba ubah kata kunci pencarian atau filter kategori
                @else
                    Mulai dengan menambahkan menu pertama Anda
                @endif
            </p>
            <a href="{{ route('menu.create') }}" class="btn btn-cafe mt-3">
                <i class="fas fa-plus me-2"></i>Tambah Menu Pertama
            </a>
        </div>
    @else
        <div class="row">
            @foreach($menus as $menu)
                <div class="col-xl-3 col-lg-4 col-md-6 mb-4">
                    <div class="menu-card position-relative">
                        
                        {{-- CHECKBOX FOR BULK SELECTION --}}
                        <div class="position-absolute top-0 start-0 p-2">
                            <input type="checkbox" class="form-check-input menu-checkbox" 
                                   value="{{ $menu->id }}" name="menu_ids[]" form="bulkForm">
                        </div>

                        {{-- MENU IMAGE --}}
                        <div class="menu-image-container">
                            @if($menu->gambar)
                                <img src="{{ asset('gambar_menu/'.$menu->gambar) }}" 
                                     class="menu-image" alt="{{ $menu->nama }}">
                            @else
                                <div class="menu-image-placeholder">
                                    <i class="fas fa-image fa-3x text-muted"></i>
                                    <p class="text-muted mt-2">Tidak ada gambar</p>
                                </div>
                            @endif
                            
                            {{-- QUICK ACTIONS OVERLAY --}}
                            <div class="menu-overlay">
                                <div class="d-flex gap-2">
                                    <button class="btn btn-sm btn-light" onclick="viewMenu({{ $menu->id }})" title="Lihat Detail">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <a href="{{ route('menu.edit', $menu->id) }}" class="btn btn-sm btn-warning" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <button class="btn btn-sm btn-info" onclick="duplicateMenu({{ $menu->id }})" title="Duplikasi">
                                        <i class="fas fa-copy"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        {{-- MENU INFO --}}
                        <div class="p-3">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h6 class="menu-title mb-0">{{ $menu->nama }}</h6>
                                <span class="badge bg-primary">{{ $menu->kategori }}</span>
                            </div>
                            
                            <div class="price-tag mb-2">
                                Rp {{ number_format($menu->harga) }}
                            </div>
                            
                            @if($menu->deskripsi)
                                <p class="text-muted small mb-3">{{ Str::limit($menu->deskripsi, 80) }}</p>
                            @endif

                            {{-- ACTION BUTTONS --}}
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('menu.edit', $menu->id) }}" class="btn btn-outline-warning">
                                        <i class="fas fa-edit me-1"></i>Edit
                                    </a>
                                    <button class="btn btn-outline-info" onclick="duplicateMenu({{ $menu->id }})">
                                        <i class="fas fa-copy me-1"></i>Copy
                                    </button>
                                </div>
                                
                                <form action="{{ route('menu.destroy', $menu->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button onclick="return confirm('Yakin hapus menu {{ $menu->nama }}?')"
                                            class="btn btn-outline-danger btn-sm">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

</div>

{{-- MENU DETAIL MODAL --}}
<div class="modal fade" id="menuDetailModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detail Menu</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="menuDetailContent">
                <div class="text-center">
                    <div class="spinner-border" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                <button type="button" class="btn btn-warning" id="editMenuBtn">
                    <i class="fas fa-edit me-2"></i>Edit Menu
                </button>
            </div>
        </div>
    </div>
</div>

<style>
/* Enhanced Admin Styles */
.admin-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 2rem 0;
    margin-bottom: 2rem;
}

.admin-title {
    font-size: 2.5rem;
    font-weight: 700;
    margin-bottom: 0.5rem;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
}

.admin-subtitle {
    font-size: 1.1rem;
    opacity: 0.9;
    margin-bottom: 1rem;
}

.breadcrumb-nav {
    display: flex;
    align-items: center;
    font-size: 0.9rem;
    opacity: 0.8;
}

.breadcrumb-item.active {
    color: #ffd700;
}

.header-actions {
    display: flex;
    gap: 1rem;
    flex-wrap: wrap;
}

.btn-primary-custom {
    background: linear-gradient(45deg, #28a745, #20c997);
    border: none;
    padding: 12px 25px;
    border-radius: 25px;
    font-weight: 600;
    color: white;
    transition: all 0.3s ease;
}

.btn-primary-custom:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(40, 167, 69, 0.3);
}

.btn-danger-custom {
    background: linear-gradient(45deg, #dc3545, #c82333);
    border: none;
    padding: 12px 25px;
    border-radius: 25px;
    font-weight: 600;
    color: white;
    transition: all 0.3s ease;
}

.btn-danger-custom:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(220, 53, 69, 0.3);
}

.admin-controls-card {
    background: white;
    border-radius: 20px;
    padding: 2rem;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    margin-bottom: 2rem;
    border: 1px solid #e9ecef;
}

.control-title {
    color: #495057;
    font-weight: 600;
    margin-bottom: 1rem;
}

.search-wrapper {
    position: relative;
    display: flex;
}

.search-input-admin {
    flex: 1;
    padding: 12px 20px;
    border: 2px solid #e9ecef;
    border-radius: 25px 0 0 25px;
    font-size: 1rem;
    transition: all 0.3s ease;
}

.search-input-admin:focus {
    outline: none;
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

.search-btn {
    background: linear-gradient(45deg, #667eea, #764ba2);
    border: none;
    padding: 12px 20px;
    border-radius: 0 25px 25px 0;
    color: white;
    cursor: pointer;
    transition: all 0.3s ease;
}

.search-btn:hover {
    background: linear-gradient(45deg, #5a6fd8, #6a4190);
}

.filter-wrapper {
    display: flex;
    align-items: center;
    gap: 10px;
}

.filter-select {
    flex: 1;
    padding: 12px 20px;
    border: 2px solid #e9ecef;
    border-radius: 25px;
    font-size: 1rem;
    transition: all 0.3s ease;
}

.filter-select:focus {
    outline: none;
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

.reset-btn {
    background: #dc3545;
    color: white;
    border: none;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    text-decoration: none;
    transition: all 0.3s ease;
}

.reset-btn:hover {
    background: #c82333;
    transform: scale(1.1);
    color: white;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 1.5rem;
    margin-bottom: 2rem;
}

.stat-card-modern {
    background: white;
    border-radius: 20px;
    padding: 2rem;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}

.stat-card-modern::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: var(--accent-color);
}

.stat-card-modern:hover {
    transform: translateY(-5px);
    box-shadow: 0 20px 40px rgba(0,0,0,0.15);
}

.stat-primary { --accent-color: linear-gradient(45deg, #667eea, #764ba2); }
.stat-success { --accent-color: linear-gradient(45deg, #28a745, #20c997); }
.stat-warning { --accent-color: linear-gradient(45deg, #ffc107, #fd7e14); }
.stat-info { --accent-color: linear-gradient(45deg, #17a2b8, #6f42c1); }

.stat-icon {
    width: 60px;
    height: 60px;
    border-radius: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    color: white;
    margin-bottom: 1rem;
}

.stat-primary .stat-icon { background: linear-gradient(45deg, #667eea, #764ba2); }
.stat-success .stat-icon { background: linear-gradient(45deg, #28a745, #20c997); }
.stat-warning .stat-icon { background: linear-gradient(45deg, #ffc107, #fd7e14); }
.stat-info .stat-icon { background: linear-gradient(45deg, #17a2b8, #6f42c1); }

.stat-number {
    font-size: 2rem;
    font-weight: 700;
    color: #2c3e50;
    margin-bottom: 0.5rem;
}

.stat-label {
    color: #6c757d;
    font-weight: 500;
    margin-bottom: 0.5rem;
}

.stat-trend {
    display: flex;
    align-items: center;
    gap: 5px;
    font-size: 0.85rem;
    color: #28a745;
}

.stat-trend i {
    font-size: 0.8rem;
}

.menu-image-container {
    position: relative;
    height: 200px;
    overflow: hidden;
    border-radius: 15px 15px 0 0;
}

.menu-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.menu-image-placeholder {
    width: 100%;
    height: 100%;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #f8f9fa, #e9ecef);
}

.menu-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0,0,0,0.8);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.menu-card:hover .menu-overlay {
    opacity: 1;
}

.menu-card:hover .menu-image {
    transform: scale(1.05);
}

.menu-title {
    font-weight: 600;
    color: #2c3e50;
}

.menu-checkbox {
    transform: scale(1.2);
}

.menu-card {
    background: white;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    transition: all 0.3s ease;
    border: 1px solid #e9ecef;
}

.menu-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 20px 40px rgba(0,0,0,0.15);
}

/* Responsive */
@media (max-width: 768px) {
    .admin-title { font-size: 2rem; }
    .header-actions { justify-content: center; }
    .stats-grid { grid-template-columns: 1fr; }
    .admin-controls-card .row { flex-direction: column; }
    .admin-controls-card .col-lg-6 { margin-bottom: 1rem; }
}
</style>

<script>
// Bulk selection functionality
document.addEventListener('DOMContentLoaded', function() {
    const checkboxes = document.querySelectorAll('.menu-checkbox');
    const bulkDeleteBtn = document.getElementById('bulkDeleteBtn');
    const bulkActionsCard = document.getElementById('bulkActionsCard');
    const selectedCount = document.getElementById('selectedCount');

    checkboxes.forEach(checkbox => {
        checkbox.addEventListener('change', updateBulkActions);
    });

    function updateBulkActions() {
        const checkedBoxes = document.querySelectorAll('.menu-checkbox:checked');
        const count = checkedBoxes.length;
        
        selectedCount.textContent = count;
        
        if (count > 0) {
            bulkDeleteBtn.style.display = 'block';
            bulkActionsCard.style.display = 'block';
        } else {
            bulkDeleteBtn.style.display = 'none';
            bulkActionsCard.style.display = 'none';
        }
    }
});

function selectAll() {
    const checkboxes = document.querySelectorAll('.menu-checkbox');
    checkboxes.forEach(checkbox => {
        checkbox.checked = true;
    });
    updateBulkActions();
}

function deselectAll() {
    const checkboxes = document.querySelectorAll('.menu-checkbox');
    checkboxes.forEach(checkbox => {
        checkbox.checked = false;
    });
    updateBulkActions();
}

function updateBulkActions() {
    const checkedBoxes = document.querySelectorAll('.menu-checkbox:checked');
    const count = checkedBoxes.length;
    
    document.getElementById('selectedCount').textContent = count;
    
    if (count > 0) {
        document.getElementById('bulkDeleteBtn').style.display = 'block';
        document.getElementById('bulkActionsCard').style.display = 'block';
    } else {
        document.getElementById('bulkDeleteBtn').style.display = 'none';
        document.getElementById('bulkActionsCard').style.display = 'none';
    }
}

function viewMenu(menuId) {
    const modal = new bootstrap.Modal(document.getElementById('menuDetailModal'));
    const content = document.getElementById('menuDetailContent');
    const editBtn = document.getElementById('editMenuBtn');
    
    // Set edit button URL
    editBtn.onclick = () => {
        window.location.href = `/menu-cafe/edit/${menuId}`;
    };
    
    // Show loading
    content.innerHTML = `
        <div class="text-center py-4">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <p class="mt-2 text-muted">Memuat detail menu...</p>
        </div>
    `;
    
    // Fetch menu details
    fetch(`/menu-cafe/details/${menuId}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const menu = data.menu;
                content.innerHTML = `
                    <div class="row">
                        <div class="col-md-6">
                            ${menu.gambar ? 
                                `<img src="${menu.gambar}" class="img-fluid rounded" alt="${menu.nama}">` :
                                `<div class="bg-light rounded d-flex align-items-center justify-content-center" style="height: 200px;">
                                    <div class="text-center text-muted">
                                        <i class="fas fa-image fa-3x mb-2"></i>
                                        <p>Tidak ada gambar</p>
                                    </div>
                                </div>`
                            }
                        </div>
                        <div class="col-md-6">
                            <h4>${menu.nama}</h4>
                            <div class="mb-3">
                                <span class="badge bg-primary fs-6">${menu.kategori}</span>
                            </div>
                            <div class="mb-3">
                                <h5 class="text-success">Rp ${new Intl.NumberFormat('id-ID').format(menu.harga)}</h5>
                            </div>
                            ${menu.deskripsi ? `<p class="text-muted">${menu.deskripsi}</p>` : ''}
                            <hr>
                            <div class="small text-muted">
                                <p><strong>ID:</strong> ${menu.id}</p>
                                <p><strong>Dibuat:</strong> ${menu.created_at}</p>
                                <p><strong>Terakhir diupdate:</strong> ${menu.updated_at}</p>
                            </div>
                        </div>
                    </div>
                `;
            } else {
                content.innerHTML = `
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        Gagal memuat detail menu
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

function duplicateMenu(menuId) {
    if (confirm('Yakin ingin menduplikasi menu ini?')) {
        // Create a form and submit it
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/menu-cafe/duplicate/${menuId}`;
        
        const csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        
        form.appendChild(csrfToken);
        document.body.appendChild(form);
        form.submit();
    }
}
</script>

</x-app-layout>