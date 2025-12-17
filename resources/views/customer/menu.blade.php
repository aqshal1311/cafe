<x-app-layout title="Menu Café - Pesan Sekarang">
    
    <!-- Enhanced Customer Header with Gradient Background -->
    <div class="hero-section">
        <div class="hero-overlay"></div>
        <div class="container position-relative">
            <div class="row align-items-center min-vh-50">
                <div class="col-lg-6">
                    <div class="hero-content">
                        <h1 class="hero-title">
                            <i class="fas fa-coffee me-3"></i>
                            Menu Café Premium
                        </h1>
                        <p class="hero-subtitle">Nikmati pengalaman kuliner terbaik dengan menu pilihan chef kami</p>
                        <div class="hero-stats">
                            <div class="stat-item">
                                <span class="stat-number">{{ $menus->count() }}</span>
                                <span class="stat-label">Menu Tersedia</span>
                            </div>
                            <div class="stat-item">
                                <span class="stat-number">{{ $categories->count() }}</span>
                                <span class="stat-label">Kategori</span>
                            </div>
                            <div class="stat-item">
                                <span class="stat-number">4.9</span>
                                <span class="stat-label">Rating</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 text-end">
                    <div class="hero-actions">
                        <button class="btn btn-hero btn-cart me-3" id="cartBtn">
                            <i class="fas fa-shopping-cart me-2"></i>
                            Keranjang 
                            <span class="badge bg-white text-dark ms-2" id="cartCount">0</span>
                        </button>
                        <a href="{{ url('/customer/reservation') }}" class="btn btn-hero btn-reservation">
                            <i class="fas fa-calendar-check me-2"></i>Reservasi Meja
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Enhanced Filter Section -->
    <div class="container my-5">
        <div class="filter-section">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <div class="category-filters">
                        <h5 class="filter-title mb-3">
                            <i class="fas fa-filter me-2"></i>Pilih Kategori
                        </h5>
                        <div class="category-buttons">
                            <button class="category-btn active" data-filter="all">
                                <div class="category-icon">
                                    <i class="fas fa-th-large"></i>
                                </div>
                                <span>Semua Menu</span>
                                <div class="category-count">{{ $menus->count() }}</div>
                            </button>
                            @foreach($categories as $category)
                            <button class="category-btn" data-filter="{{ strtolower($category->nama) }}">
                                <div class="category-icon">
                                    @if(strtolower($category->nama) == 'beverages')
                                        <i class="fas fa-coffee"></i>
                                    @elseif(strtolower($category->nama) == 'main course')
                                        <i class="fas fa-utensils"></i>
                                    @elseif(strtolower($category->nama) == 'desserts')
                                        <i class="fas fa-ice-cream"></i>
                                    @else
                                        <i class="fas fa-utensils"></i>
                                    @endif
                                </div>
                                <span>{{ $category->nama }}</span>
                                <div class="category-count">{{ $menus->where('kategori', $category->nama)->count() }}</div>
                            </button>
                            @endforeach
                        </div>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="search-section">
                        <h5 class="filter-title mb-3">
                            <i class="fas fa-search me-2"></i>Cari Menu
                        </h5>
                        <div class="search-wrapper">
                            <input type="text" class="search-input" placeholder="Cari menu favorit Anda..." id="menuSearch">
                            <div class="search-icon">
                                <i class="fas fa-search"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Enhanced Menu Grid -->
    <div class="container mb-5">
        <div class="menu-grid" id="menuGrid">
            @forelse($menus as $menu)
            <div class="menu-item-wrapper" data-category="{{ strtolower($menu->kategori) }}">
                <div class="premium-menu-card">
                    <div class="menu-image-container">
                        @if($menu->gambar)
                            <img src="{{ asset("gambar_menu/{$menu->gambar}") }}" 
                                 alt="{{ $menu->nama }}" class="menu-image">
                        @else
                            <div class="menu-image-placeholder">
                                <i class="fas fa-utensils"></i>
                            </div>
                        @endif
                        
                        <!-- Dynamic badges -->
                        @if($loop->index % 4 == 0)
                            <div class="menu-badge badge-organic">
                                <i class="fas fa-leaf"></i>
                                <span>Organic</span>
                            </div>
                        @elseif($loop->index % 4 == 1)
                            <div class="menu-badge badge-popular">
                                <i class="fas fa-fire"></i>
                                <span>Popular</span>
                            </div>
                        @elseif($loop->index % 4 == 2)
                            <div class="menu-badge badge-fresh">
                                <i class="fas fa-clock"></i>
                                <span>Fresh</span>
                            </div>
                        @else
                            <div class="menu-badge badge-special">
                                <i class="fas fa-star"></i>
                                <span>Special</span>
                            </div>
                        @endif

                        <!-- Hover overlay -->
                        <div class="menu-overlay">
                            <button class="overlay-btn btn-info" onclick="showDetails('{{ $menu->id }}')">
                                <i class="fas fa-info-circle"></i>
                            </button>
                            <button class="overlay-btn btn-heart" onclick="toggleFavorite('{{ $menu->id }}')">
                                <i class="fas fa-heart"></i>
                            </button>
                        </div>
                    </div>

                    <div class="menu-content">
                        <div class="menu-header">
                            <h3 class="menu-title">{{ $menu->nama }}</h3>
                            <div class="menu-rating">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fas fa-star {{ $i <= 4 ? 'active' : '' }}"></i>
                                @endfor
                                <span class="rating-text">{{ number_format(4.5 + $loop->index * 0.1, 1) }}</span>
                            </div>
                        </div>

                        <p class="menu-description">
                            {{ $menu->deskripsi ?: 'Hidangan istimewa yang disiapkan dengan bahan-bahan berkualitas tinggi oleh chef berpengalaman kami.' }}
                        </p>

                        <div class="menu-category">
                            <span class="category-tag">{{ $menu->kategori }}</span>
                        </div>

                        <div class="menu-footer">
                            <div class="price-section">
                                <span class="price">Rp {{ number_format($menu->harga, 0, ',', '.') }}</span>
                            </div>
                            <button class="add-to-cart-btn" onclick="addToCart('{{ $menu->id }}', '{{ $menu->nama }}', {{ $menu->harga }})">
                                <i class="fas fa-plus"></i>
                                <span>Tambah</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="empty-state">
                <div class="empty-icon">
                    <i class="fas fa-utensils"></i>
                </div>
                <h3>Belum Ada Menu Tersedia</h3>
                <p>Menu akan segera ditambahkan oleh chef kami</p>
            </div>
            @endforelse
        </div>
    </div>

    <!-- Table Selection Modal -->
    <div class="modal fade" id="tableModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Pilih Meja Anda</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-4 mb-3" onclick="selectTable(1)">
                            <div class="stat-card text-center table-option" data-table="1">
                                <i class="fas fa-chair fa-2x mb-2 text-success"></i>
                                <div><strong>Meja 1</strong></div>
                                <small class="text-success">Tersedia</small>
                            </div>
                        </div>
                        <div class="col-4 mb-3" onclick="selectTable(2)">
                            <div class="stat-card text-center table-option" data-table="2">
                                <i class="fas fa-chair fa-2x mb-2 text-danger"></i>
                                <div><strong>Meja 2</strong></div>
                                <small class="text-danger">Terisi</small>
                            </div>
                        </div>
                        <div class="col-4 mb-3" onclick="selectTable(3)">
                            <div class="stat-card text-center table-option" data-table="3">
                                <i class="fas fa-chair fa-2x mb-2 text-success"></i>
                                <div><strong>Meja 3</strong></div>
                                <small class="text-success">Tersedia</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Cart Sidebar -->
    <div class="offcanvas offcanvas-end" tabindex="-1" id="cartSidebar">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title">Keranjang Pesanan</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
        </div>
        <div class="offcanvas-body">
            <div id="cartItems">
                <div class="text-center text-muted py-5">
                    <i class="fas fa-shopping-cart fa-3x mb-3"></i>
                    <p>Keranjang Anda masih kosong</p>
                </div>
            </div>
            <div class="mt-auto">
                <div class="border-top pt-3">
                    <div class="d-flex justify-content-between mb-3">
                        <strong>Total: </strong>
                        <strong id="cartTotal">Rp 0</strong>
                    </div>
                    <button class="btn btn-cafe w-100" onclick="checkout()">
                        <i class="fas fa-credit-card me-2"></i>Pesan Sekarang
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Enhanced Styles -->
    <style>
        /* Hero Section */
        .hero-section {
            background: linear-gradient(135deg, #8B4513 0%, #D2691E 50%, #CD853F 100%);
            position: relative;
            overflow: hidden;
        }

        .hero-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.3);
        }

        .min-vh-50 {
            min-height: 50vh;
        }

        .hero-content {
            color: white;
            z-index: 2;
        }

        .hero-title {
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }

        .hero-subtitle {
            font-size: 1.3rem;
            margin-bottom: 2rem;
            opacity: 0.9;
        }

        .hero-stats {
            display: flex;
            gap: 2rem;
        }

        .stat-item {
            text-align: center;
        }

        .stat-number {
            display: block;
            font-size: 2rem;
            font-weight: 700;
            color: #FFD700;
        }

        .stat-label {
            font-size: 0.9rem;
            opacity: 0.8;
        }

        .btn-hero {
            padding: 12px 30px;
            border-radius: 50px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s ease;
            border: 2px solid white;
        }

        .btn-cart {
            background: rgba(255,255,255,0.1);
            color: white;
            backdrop-filter: blur(10px);
        }

        .btn-reservation {
            background: white;
            color: #8B4513;
        }

        .btn-hero:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }

        /* Filter Section */
        .filter-section {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
            margin-top: -50px;
            position: relative;
            z-index: 10;
        }

        .filter-title {
            color: #8B4513;
            font-weight: 600;
        }

        .category-buttons {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .category-btn {
            background: white;
            border: 2px solid #e9ecef;
            border-radius: 15px;
            padding: 1rem;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            min-width: 120px;
        }

        .category-btn:hover,
        .category-btn.active {
            border-color: #8B4513;
            background: #8B4513;
            color: white;
            transform: translateY(-5px);
        }

        .category-icon {
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
        }

        .category-count {
            background: rgba(139, 69, 19, 0.1);
            color: #8B4513;
            padding: 2px 8px;
            border-radius: 10px;
            font-size: 0.8rem;
            margin-top: 0.5rem;
        }

        .category-btn.active .category-count {
            background: rgba(255,255,255,0.2);
            color: white;
        }

        .search-wrapper {
            position: relative;
        }

        .search-input {
            width: 100%;
            padding: 15px 50px 15px 20px;
            border: 2px solid #e9ecef;
            border-radius: 50px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .search-input:focus {
            outline: none;
            border-color: #8B4513;
            box-shadow: 0 0 0 3px rgba(139, 69, 19, 0.1);
        }

        .search-icon {
            position: absolute;
            right: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: #8B4513;
        }

        /* Menu Grid */
        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 2rem;
            padding: 2rem 0;
        }

        .premium-menu-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            position: relative;
        }

        .premium-menu-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 50px rgba(0,0,0,0.15);
        }

        .menu-image-container {
            position: relative;
            height: 250px;
            overflow: hidden;
        }

        .menu-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .premium-menu-card:hover .menu-image {
            transform: scale(1.1);
        }

        .menu-image-placeholder {
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #f8f9fa, #e9ecef);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            color: #8B4513;
        }

        .menu-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            padding: 8px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .badge-organic { background: #28a745; color: white; }
        .badge-popular { background: #ff6b35; color: white; }
        .badge-fresh { background: #17a2b8; color: white; }
        .badge-special { background: #ffc107; color: #212529; }

        .menu-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.7);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 1rem;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .premium-menu-card:hover .menu-overlay {
            opacity: 1;
        }

        .overlay-btn {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            border: none;
            color: white;
            font-size: 1.2rem;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-info { background: #17a2b8; }
        .btn-heart { background: #dc3545; }

        .overlay-btn:hover {
            transform: scale(1.1);
        }

        .menu-content {
            padding: 1.5rem;
        }

        .menu-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 1rem;
        }

        .menu-title {
            font-size: 1.3rem;
            font-weight: 700;
            color: #2c3e50;
            margin: 0;
        }

        .menu-rating {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .menu-rating .fa-star {
            color: #ddd;
            font-size: 0.9rem;
        }

        .menu-rating .fa-star.active {
            color: #ffc107;
        }

        .rating-text {
            font-size: 0.9rem;
            color: #666;
            margin-left: 5px;
        }

        .menu-description {
            color: #666;
            line-height: 1.6;
            margin-bottom: 1rem;
        }

        .category-tag {
            background: rgba(139, 69, 19, 0.1);
            color: #8B4513;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .menu-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 1.5rem;
        }

        .price {
            font-size: 1.5rem;
            font-weight: 700;
            color: #8B4513;
        }

        .add-to-cart-btn {
            background: #8B4513;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 25px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .add-to-cart-btn:hover {
            background: #A0522D;
            transform: translateY(-2px);
        }

        .empty-state {
            grid-column: 1 / -1;
            text-align: center;
            padding: 4rem 2rem;
        }

        .empty-icon {
            font-size: 4rem;
            color: #8B4513;
            margin-bottom: 1rem;
        }

        .empty-state h3 {
            color: #2c3e50;
            margin-bottom: 1rem;
        }

        .empty-state p {
            color: #666;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .hero-title { font-size: 2.5rem; }
            .hero-stats { flex-direction: column; gap: 1rem; }
            .category-buttons { justify-content: center; }
            .menu-grid { grid-template-columns: 1fr; }
        }
    </style>

    <script>
        let cart = [];
        let selectedTable = null;

        // Enhanced Filter functionality
        document.querySelectorAll('[data-filter]').forEach(btn => {
            btn.addEventListener('click', function() {
                const filter = this.dataset.filter;
                
                // Update active button
                document.querySelectorAll('[data-filter]').forEach(b => {
                    b.classList.remove('active');
                });
                this.classList.add('active');
                
                // Filter items with animation
                document.querySelectorAll('.menu-item-wrapper').forEach(item => {
                    if (filter === 'all' || item.dataset.category === filter) {
                        item.style.display = 'block';
                        setTimeout(() => {
                            item.style.opacity = '1';
                            item.style.transform = 'translateY(0)';
                        }, 100);
                    } else {
                        item.style.opacity = '0';
                        item.style.transform = 'translateY(20px)';
                        setTimeout(() => {
                            item.style.display = 'none';
                        }, 300);
                    }
                });
            });
        });

        // Search functionality
        document.getElementById('menuSearch').addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            document.querySelectorAll('.menu-item-wrapper').forEach(item => {
                const menuTitle = item.querySelector('.menu-title').textContent.toLowerCase();
                const menuDescription = item.querySelector('.menu-description').textContent.toLowerCase();
                
                if (menuTitle.includes(searchTerm) || menuDescription.includes(searchTerm)) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
        });

        // Cart functionality
        function addToCart(id, name, price) {
            const existingItem = cart.find(item => item.id === id);
            if (existingItem) {
                existingItem.quantity += 1;
            } else {
                cart.push({ id, name, price, quantity: 1 });
            }
            updateCartUI();
        }

        function updateCartUI() {
            const cartCount = document.getElementById('cartCount');
            const cartItems = document.getElementById('cartItems');
            const cartTotal = document.getElementById('cartTotal');
            
            const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
            const totalPrice = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
            
            cartCount.textContent = totalItems;
            cartTotal.textContent = `Rp ${totalPrice.toLocaleString()}`;
            
            if (cart.length === 0) {
                cartItems.innerHTML = `
                    <div class="text-center text-muted py-5">
                        <i class="fas fa-shopping-cart fa-3x mb-3"></i>
                        <p>Keranjang Anda masih kosong</p>
                    </div>
                `;
            } else {
                cartItems.innerHTML = cart.map(item => `
                    <div class="d-flex align-items-center mb-3 p-3 bg-light rounded">
                        <div class="flex-grow-1">
                            <h6 class="mb-1">${item.name}</h6>
                            <small class="text-muted">Rp ${item.price.toLocaleString()}</small>
                        </div>
                        <div class="d-flex align-items-center">
                            <button class="btn btn-sm btn-outline-secondary" onclick="updateQuantity('${item.id}', -1)">-</button>
                            <span class="mx-2">${item.quantity}</span>
                            <button class="btn btn-sm btn-outline-secondary" onclick="updateQuantity('${item.id}', 1)">+</button>
                        </div>
                    </div>
                `).join('');
            }
        }

        function updateQuantity(id, change) {
            const item = cart.find(item => item.id === id);
            if (item) {
                item.quantity += change;
                if (item.quantity <= 0) {
                    cart = cart.filter(item => item.id !== id);
                }
                updateCartUI();
            }
        }

        function selectTable(tableNumber) {
            if (document.querySelector(`[data-table="${tableNumber}"] .text-danger`)) {
                alert('Meja ini sudah terisi. Silakan pilih meja lain.');
                return;
            }
            
            selectedTable = tableNumber;
            document.querySelectorAll('.table-option').forEach(option => {
                option.classList.remove('border-primary');
            });
            document.querySelector(`[data-table="${tableNumber}"]`).classList.add('border-primary');
            
            setTimeout(() => {
                bootstrap.Modal.getInstance(document.getElementById('tableModal')).hide();
            }, 500);
        }

        function showDetails(menuId) {
            alert('Detail menu akan ditampilkan di sini');
        }

        function checkout() {
            if (cart.length === 0) {
                alert('Keranjang Anda masih kosong!');
                return;
            }
            
            if (!selectedTable) {
                // Show table selection modal
                new bootstrap.Modal(document.getElementById('tableModal')).show();
                return;
            }
            
            // Show customer info modal
            showCustomerInfoModal();
        }

        function showCustomerInfoModal() {
            const modal = document.createElement('div');
            modal.className = 'modal fade';
            modal.innerHTML = `
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Informasi Pelanggan</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <form id="customerForm">
                                <div class="mb-3">
                                    <label class="form-label">Nama Lengkap *</label>
                                    <input type="text" class="form-control" id="customerName" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Email (Opsional)</label>
                                    <input type="email" class="form-control" id="customerEmail">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Catatan Pesanan</label>
                                    <textarea class="form-control" id="orderNotes" rows="3" placeholder="Catatan khusus untuk pesanan Anda..."></textarea>
                                </div>
                                <div class="alert alert-info">
                                    <strong>Ringkasan Pesanan:</strong><br>
                                    Meja: ${selectedTable}<br>
                                    Total Item: ${cart.reduce((sum, item) => sum + item.quantity, 0)}<br>
                                    Total Harga: Rp ${cart.reduce((sum, item) => sum + (item.price * item.quantity), 0).toLocaleString()}
                                </div>
                            </form>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="button" class="btn btn-cafe" onclick="submitOrder()">Pesan Sekarang</button>
                        </div>
                    </div>
                </div>
            `;
            
            document.body.appendChild(modal);
            const bootstrapModal = new bootstrap.Modal(modal);
            bootstrapModal.show();
            
            // Remove modal from DOM when hidden
            modal.addEventListener('hidden.bs.modal', () => {
                document.body.removeChild(modal);
            });
        }

        function submitOrder() {
            const customerName = document.getElementById('customerName').value;
            const customerEmail = document.getElementById('customerEmail').value;
            const orderNotes = document.getElementById('orderNotes').value;
            
            if (!customerName.trim()) {
                alert('Nama pelanggan harus diisi!');
                return;
            }
            
            // Prepare order data
            const orderData = {
                customer_name: customerName,
                customer_email: customerEmail,
                table_number: selectedTable,
                notes: orderNotes,
                items: cart.map(item => ({
                    menu_id: item.id,
                    quantity: item.quantity
                }))
            };
            
            // Show loading
            const submitBtn = event.target;
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Memproses...';
            submitBtn.disabled = true;
            
            // Submit order
            fetch('{{ route("customer.order.store") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify(orderData)
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    // Close modal
                    bootstrap.Modal.getInstance(document.querySelector('.modal.show')).hide();
                    
                    // Show success message
                    showOrderSuccess(data.order);
                    
                    // Clear cart
                    cart = [];
                    selectedTable = null;
                    updateCartUI();
                } else {
                    // Show detailed error message
                    let errorMessage = 'Terjadi kesalahan: ';
                    if (data.errors) {
                        // Laravel validation errors
                        const errorList = Object.values(data.errors).flat();
                        errorMessage += errorList.join(', ');
                    } else {
                        errorMessage += (data.message || 'Silakan coba lagi');
                    }
                    alert(errorMessage);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat memproses pesanan. Silakan coba lagi.');
            })
            .finally(() => {
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            });
        }

        function showOrderSuccess(order) {
            const modal = document.createElement('div');
            modal.className = 'modal fade';
            modal.innerHTML = `
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header bg-success text-white">
                            <h5 class="modal-title">
                                <i class="fas fa-check-circle me-2"></i>Pesanan Berhasil!
                            </h5>
                        </div>
                        <div class="modal-body text-center">
                            <div class="mb-4">
                                <i class="fas fa-check-circle fa-4x text-success mb-3"></i>
                                <h4>Terima Kasih!</h4>
                                <p class="text-muted">Pesanan Anda telah berhasil dibuat</p>
                            </div>
                            <div class="alert alert-info">
                                <strong>No. Pesanan:</strong> ${order.order_number}<br>
                                <strong>Meja:</strong> ${order.table_number}<br>
                                <strong>Total:</strong> Rp ${parseInt(order.total_amount).toLocaleString()}<br>
                                <strong>Status:</strong> <span class="badge bg-warning">Menunggu Konfirmasi</span>
                            </div>
                            <p class="small text-muted">
                                Pesanan Anda sedang diproses. Silakan tunggu konfirmasi dari staff kami.
                            </p>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-success" data-bs-dismiss="modal">OK</button>
                        </div>
                    </div>
                </div>
            `;
            
            document.body.appendChild(modal);
            const bootstrapModal = new bootstrap.Modal(modal);
            bootstrapModal.show();
            
            // Remove modal from DOM when hidden
            modal.addEventListener('hidden.bs.modal', () => {
                document.body.removeChild(modal);
            });
        }

        // Favorite functionality
        function toggleFavorite(menuId) {
            // Add to favorites logic here
            console.log('Toggle favorite for menu:', menuId);
        }

        // Initialize cart button
        document.getElementById('cartBtn').addEventListener('click', function() {
            new bootstrap.Offcanvas(document.getElementById('cartSidebar')).show();
        });

        // Smooth scroll animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        // Observe menu items for animation
        document.querySelectorAll('.menu-item-wrapper').forEach(item => {
            item.style.opacity = '0';
            item.style.transform = 'translateY(30px)';
            item.style.transition = 'all 0.6s ease';
            observer.observe(item);
        });
    </script>
</x-app-layout>