<x-app-layout title="Daftar Menu Café">
    <!-- Header Section -->
    <div class="cafe-header p-4 fade-in-up">
        <div class="row align-items-center">
            <div class="col-md-6">
                <div class="cafe-logo">
                    <i class="fas fa-coffee me-2"></i>
                    Daftar Menu Café
                </div>
                <p class="text-light mb-0 mt-2">Nikmati cita rasa terbaik dari koleksi menu kami</p>
            </div>
            <div class="col-md-6 text-end">
                <button class="btn btn-cafe me-2">
                    <i class="fas fa-plus me-2"></i>Tambah Menu
                </button>
                <div class="d-inline-block">
                    <input type="text" class="form-control search-box d-inline-block" 
                           placeholder="Cari menu..." style="width: 200px;">
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row mb-4 fade-in-up">
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-number">{{ count($menus) }}</div>
                <div class="text-muted">Total Menu</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-number">{{ $menus->where('kategori', 'Minuman')->count() }}</div>
                <div class="text-muted">Minuman</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-number">{{ $menus->where('kategori', 'Makanan')->count() }}</div>
                <div class="text-muted">Makanan</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-number">{{ $menus->where('kategori', 'Dessert')->count() }}</div>
                <div class="text-muted">Dessert</div>
            </div>
        </div>
    </div>

    <!-- Tab Navigation -->
    <ul class="nav nav-tabs nav-tabs-custom fade-in-up" id="menuTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="all-tab" data-bs-toggle="tab" data-bs-target="#all" 
                    type="button" role="tab">
                <i class="fas fa-th-large me-2"></i>Semua Menu
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="coffee-tab" data-bs-toggle="tab" data-bs-target="#coffee" 
                    type="button" role="tab">
                <i class="fas fa-coffee me-2"></i>Minuman
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="food-tab" data-bs-toggle="tab" data-bs-target="#food" 
                    type="button" role="tab">
                <i class="fas fa-utensils me-2"></i>Makanan
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="dessert-tab" data-bs-toggle="tab" data-bs-target="#dessert" 
                    type="button" role="tab">
                <i class="fas fa-ice-cream me-2"></i>Dessert
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="popular-tab" data-bs-toggle="tab" data-bs-target="#popular" 
                    type="button" role="tab">
                <i class="fas fa-star me-2"></i>Populer
            </button>
        </li>
    </ul>

    <!-- Tab Content -->
    <div class="tab-content fade-in-up" id="menuTabContent">
        <!-- All Menu Tab -->
        <div class="tab-pane fade show active" id="all" role="tabpanel">
            @if($menus->count() > 0)
                <div class="row">
                    @foreach ($menus as $menu)
                        <div class="col-lg-4 col-md-6 mb-4">
                            <div class="menu-card">
                                @php
                                    $imagePath = 'gambar_menu/' . $menu->nama . '.jfif';
                                    $defaultImage = 'https://via.placeholder.com/300x220/8B5E3C/FFFFFF?text=' . urlencode($menu->nama);
                                @endphp
                                <img src="{{ file_exists(public_path($imagePath)) ? asset($imagePath) : $defaultImage }}" 
                                     alt="{{ $menu->nama }}" class="card-img-top">
                                <div class="card-body p-4">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <h5 class="card-title mb-0 fw-bold">{{ $menu->nama }}</h5>
                                        <span class="badge bg-secondary">{{ $menu->kategori ?? 'Umum' }}</span>
                                    </div>
                                    <p class="card-text text-muted mb-3">{{ $menu->deskripsi }}</p>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="price-tag">Rp {{ number_format($menu->harga) }}</span>
                                        <div>
                                            <button class="btn btn-sm btn-cafe-outline me-2">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="btn btn-sm btn-cafe">
                                                <i class="fas fa-shopping-cart"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="content-card text-center">
                    <i class="fas fa-coffee fa-3x text-muted mb-3"></i>
                    <h4 class="text-muted">Belum ada menu yang ditambahkan</h4>
                    <p class="text-muted">Mulai tambahkan menu untuk café Anda</p>
                    <button class="btn btn-cafe">
                        <i class="fas fa-plus me-2"></i>Tambah Menu Pertama
                    </button>
                </div>
            @endif
        </div>

        <!-- Coffee/Drinks Tab -->
        <div class="tab-pane fade" id="coffee" role="tabpanel">
            <div class="row">
                @foreach ($menus->where('kategori', 'Minuman') as $menu)
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="menu-card">
                            @php
                                $imagePath = 'gambar_menu/' . $menu->nama . '.jfif';
                                $defaultImage = 'https://via.placeholder.com/300x220/8B5E3C/FFFFFF?text=Minuman';
                            @endphp
                            <img src="{{ file_exists(public_path($imagePath)) ? asset($imagePath) : $defaultImage }}" 
                                 alt="{{ $menu->nama }}" class="card-img-top">
                            <div class="card-body p-4">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <h5 class="card-title mb-0 fw-bold">{{ $menu->nama }}</h5>
                                    <i class="fas fa-coffee text-warning"></i>
                                </div>
                                <p class="card-text text-muted mb-3">{{ $menu->deskripsi }}</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="price-tag">Rp {{ number_format($menu->harga) }}</span>
                                    <div>
                                        <button class="btn btn-sm btn-cafe-outline me-2">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn btn-sm btn-cafe">
                                            <i class="fas fa-shopping-cart"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Food Tab -->
        <div class="tab-pane fade" id="food" role="tabpanel">
            <div class="row">
                @foreach ($menus->where('kategori', 'Makanan') as $menu)
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="menu-card">
                            @php
                                $imagePath = 'gambar_menu/' . $menu->nama . '.jfif';
                                $defaultImage = 'https://via.placeholder.com/300x220/8B5E3C/FFFFFF?text=Makanan';
                            @endphp
                            <img src="{{ file_exists(public_path($imagePath)) ? asset($imagePath) : $defaultImage }}" 
                                 alt="{{ $menu->nama }}" class="card-img-top">
                            <div class="card-body p-4">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <h5 class="card-title mb-0 fw-bold">{{ $menu->nama }}</h5>
                                    <i class="fas fa-utensils text-success"></i>
                                </div>
                                <p class="card-text text-muted mb-3">{{ $menu->deskripsi }}</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="price-tag">Rp {{ number_format($menu->harga) }}</span>
                                    <div>
                                        <button class="btn btn-sm btn-cafe-outline me-2">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn btn-sm btn-cafe">
                                            <i class="fas fa-shopping-cart"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Dessert Tab -->
        <div class="tab-pane fade" id="dessert" role="tabpanel">
            <div class="row">
                @foreach ($menus->where('kategori', 'Dessert') as $menu)
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="menu-card">
                            @php
                                $imagePath = 'gambar_menu/' . $menu->nama . '.jfif';
                                $defaultImage = 'https://via.placeholder.com/300x220/8B5E3C/FFFFFF?text=Dessert';
                            @endphp
                            <img src="{{ file_exists(public_path($imagePath)) ? asset($imagePath) : $defaultImage }}" 
                                 alt="{{ $menu->nama }}" class="card-img-top">
                            <div class="card-body p-4">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <h5 class="card-title mb-0 fw-bold">{{ $menu->nama }}</h5>
                                    <i class="fas fa-ice-cream text-info"></i>
                                </div>
                                <p class="card-text text-muted mb-3">{{ $menu->deskripsi }}</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="price-tag">Rp {{ number_format($menu->harga) }}</span>
                                    <div>
                                        <button class="btn btn-sm btn-cafe-outline me-2">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn btn-sm btn-cafe">
                                            <i class="fas fa-shopping-cart"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Popular Tab -->
        <div class="tab-pane fade" id="popular" role="tabpanel">
            <div class="content-card text-center">
                <i class="fas fa-star fa-3x text-warning mb-3"></i>
                <h4 class="h2-title">Menu Populer</h4>
                <p class="text-muted mb-4">Fitur ini akan menampilkan menu berdasarkan rating dan penjualan</p>
                <div class="row">
                    @foreach ($menus->take(6) as $menu)
                        <div class="col-lg-4 col-md-6 mb-4">
                            <div class="menu-card">
                                <div class="position-relative">
                                    @php
                                        $imagePath = 'gambar_menu/' . $menu->nama . '.jfif';
                                        $defaultImage = 'https://via.placeholder.com/300x220/8B5E3C/FFFFFF?text=Popular';
                                    @endphp
                                    <img src="{{ file_exists(public_path($imagePath)) ? asset($imagePath) : $defaultImage }}" 
                                         alt="{{ $menu->nama }}" class="card-img-top">
                                    <span class="position-absolute top-0 start-0 m-2 badge bg-warning text-dark">
                                        <i class="fas fa-star me-1"></i>Populer
                                    </span>
                                </div>
                                <div class="card-body p-4">
                                    <h5 class="card-title mb-2 fw-bold">{{ $menu->nama }}</h5>
                                    <p class="card-text text-muted mb-3">{{ $menu->deskripsi }}</p>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="price-tag">Rp {{ number_format($menu->harga) }}</span>
                                        <div class="text-warning">
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript for enhanced functionality -->
    <script>
        // Search functionality
        document.querySelector('.search-box').addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            const menuCards = document.querySelectorAll('.menu-card');
            
            menuCards.forEach(card => {
                const menuName = card.querySelector('.card-title').textContent.toLowerCase();
                const menuDesc = card.querySelector('.card-text').textContent.toLowerCase();
                
                if (menuName.includes(searchTerm) || menuDesc.includes(searchTerm)) {
                    card.closest('.col-lg-4').style.display = 'block';
                } else {
                    card.closest('.col-lg-4').style.display = 'none';
                }
            });
        });

        // Add animation delay to cards
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.menu-card');
            cards.forEach((card, index) => {
                card.style.animationDelay = `${index * 0.1}s`;
                card.classList.add('fade-in-up');
            });
        });
    </script>
</x-app-layout>
