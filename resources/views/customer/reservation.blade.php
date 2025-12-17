<x-app-layout title="Reservasi Meja - Café">
    <!-- Reservation Header -->
    <div class="cafe-header p-4 fade-in-up">
        <div class="row align-items-center">
            <div class="col-md-8">
                <div class="cafe-logo">
                    <i class="fas fa-calendar-check me-2"></i>
                    Reservasi Meja
                </div>
                <p class="text-light mb-0 mt-2">Pesan meja Anda sekarang dan nikmati pengalaman dining terbaik</p>
            </div>
            <div class="col-md-4 text-end">
                <button class="btn btn-light me-2" onclick="checkReservation()">
                    <i class="fas fa-search me-2"></i>Cek Reservasi
                </button>
                <a href="{{ url('/customer/menu') }}" class="btn btn-cafe">
                    <i class="fas fa-utensils me-2"></i>Lihat Menu
                </a>
            </div>
        </div>
    </div>

    <!-- Reservation Steps -->
    <div class="content-card mb-4 fade-in-up">
        <div class="row text-center">
            <div class="col-md-3">
                <div class="step-item active" id="step1">
                    <div class="step-number">1</div>
                    <h6>Pilih Tanggal & Waktu</h6>
                    <p class="text-muted small">Tentukan kapan Anda ingin datang</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="step-item" id="step2">
                    <div class="step-number">2</div>
                    <h6>Pilih Meja</h6>
                    <p class="text-muted small">Pilih meja sesuai kebutuhan</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="step-item" id="step3">
                    <div class="step-number">3</div>
                    <h6>Data Pelanggan</h6>
                    <p class="text-muted small">Isi informasi kontak Anda</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="step-item" id="step4">
                    <div class="step-number">4</div>
                    <h6>Konfirmasi</h6>
                    <p class="text-muted small">Review dan konfirmasi reservasi</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Reservation Form -->
    <div class="row">
        <div class="col-lg-8">
            <!-- Step 1: Date & Time Selection -->
            <div class="content-card mb-4 fade-in-up step-content" id="stepContent1">
                <h5 class="h2-title mb-4">
                    <i class="fas fa-calendar me-2"></i>
                    Pilih Tanggal & Waktu
                </h5>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Tanggal Reservasi</label>
                            <input type="date" class="form-control search-box" id="reservationDate" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Jumlah Tamu</label>
                            <select class="form-select search-box" id="guestCount" required>
                                <option value="">Pilih Jumlah Tamu</option>
                                <option value="1">1 orang</option>
                                <option value="2">2 orang</option>
                                <option value="3">3 orang</option>
                                <option value="4">4 orang</option>
                                <option value="5">5 orang</option>
                                <option value="6">6 orang</option>
                                <option value="7">7 orang</option>
                                <option value="8">8+ orang</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold">Pilih Waktu</label>
                    <div class="row">
                        <div class="col-md-4 mb-2">
                            <button class="btn btn-cafe-outline w-100 time-slot" data-time="11:00">
                                <i class="fas fa-sun me-2"></i>11:00 - 13:00<br>
                                <small>Lunch Time</small>
                            </button>
                        </div>
                        <div class="col-md-4 mb-2">
                            <button class="btn btn-cafe-outline w-100 time-slot" data-time="13:30">
                                <i class="fas fa-coffee me-2"></i>13:30 - 15:30<br>
                                <small>Afternoon</small>
                            </button>
                        </div>
                        <div class="col-md-4 mb-2">
                            <button class="btn btn-cafe-outline w-100 time-slot" data-time="16:00">
                                <i class="fas fa-cookie-bite me-2"></i>16:00 - 18:00<br>
                                <small>Tea Time</small>
                            </button>
                        </div>
                        <div class="col-md-4 mb-2">
                            <button class="btn btn-cafe-outline w-100 time-slot" data-time="18:30">
                                <i class="fas fa-utensils me-2"></i>18:30 - 20:30<br>
                                <small>Dinner</small>
                            </button>
                        </div>
                        <div class="col-md-4 mb-2">
                            <button class="btn btn-cafe-outline w-100 time-slot" data-time="21:00">
                                <i class="fas fa-moon me-2"></i>21:00 - 23:00<br>
                                <small>Late Night</small>
                            </button>
                        </div>
                        <div class="col-md-4 mb-2">
                            <button class="btn btn-cafe-outline w-100 time-slot" data-time="custom">
                                <i class="fas fa-clock me-2"></i>Custom<br>
                                <small>Pilih Sendiri</small>
                            </button>
                        </div>
                    </div>
                    <div class="mt-3" id="customTimeInput" style="display: none;">
                        <input type="time" class="form-control search-box" id="customTime" placeholder="Pilih waktu custom">
                    </div>
                </div>

                <div class="text-end">
                    <button class="btn btn-cafe" onclick="nextStep(2)">
                        Lanjut ke Pilih Meja <i class="fas fa-arrow-right ms-2"></i>
                    </button>
                </div>
            </div>

            <!-- Step 2: Table Selection -->
            <div class="content-card mb-4 fade-in-up step-content" id="stepContent2" style="display: none;">
                <h5 class="h2-title mb-4">
                    <i class="fas fa-chair me-2"></i>
                    Pilih Meja Anda
                </h5>

                <!-- Table Filter -->
                <div class="mb-4">
                    <div class="d-flex gap-2 flex-wrap">
                        <button class="btn btn-cafe active" data-filter="all">Semua Meja</button>
                        <button class="btn btn-cafe-outline" data-filter="indoor">Indoor</button>
                        <button class="btn btn-cafe-outline" data-filter="outdoor">Outdoor</button>
                        <button class="btn btn-cafe-outline" data-filter="vip">VIP Area</button>
                    </div>
                </div>

                <!-- Available Tables -->
                <div class="row" id="availableTables">
                    <!-- Table 1 -->
                    <div class="col-lg-4 col-md-6 mb-4 table-option" data-location="indoor" data-capacity="4">
                        <div class="menu-card table-selection-card" data-table="1" onclick="selectTable(1, 4, 'indoor')">
                            <div class="card-body text-center p-4">
                                <div class="table-visual mb-3">
                                    <i class="fas fa-chair fa-3x text-success"></i>
                                </div>
                                <h5 class="card-title">Meja 1</h5>
                                <div class="mb-2">
                                    <span class="badge bg-info">Indoor</span>
                                    <span class="badge bg-secondary">4 Kursi</span>
                                </div>
                                <p class="text-muted small mb-3">Dekat jendela dengan pemandangan taman</p>
                                <div class="price-tag">Tersedia</div>
                            </div>
                        </div>
                    </div>

                    <!-- Table 2 -->
                    <div class="col-lg-4 col-md-6 mb-4 table-option" data-location="outdoor" data-capacity="2">
                        <div class="menu-card table-selection-card" data-table="2" onclick="selectTable(2, 2, 'outdoor')">
                            <div class="card-body text-center p-4">
                                <div class="table-visual mb-3">
                                    <i class="fas fa-chair fa-3x text-success"></i>
                                </div>
                                <h5 class="card-title">Meja 2</h5>
                                <div class="mb-2">
                                    <span class="badge bg-success">Outdoor</span>
                                    <span class="badge bg-secondary">2 Kursi</span>
                                </div>
                                <p class="text-muted small mb-3">Teras outdoor dengan suasana romantis</p>
                                <div class="price-tag">Tersedia</div>
                            </div>
                        </div>
                    </div>

                    <!-- Table 3 -->
                    <div class="col-lg-4 col-md-6 mb-4 table-option" data-location="vip" data-capacity="6">
                        <div class="menu-card table-selection-card" data-table="3" onclick="selectTable(3, 6, 'vip')">
                            <div class="card-body text-center p-4">
                                <div class="table-visual mb-3">
                                    <i class="fas fa-chair fa-3x text-success"></i>
                                </div>
                                <h5 class="card-title">Meja 3</h5>
                                <div class="mb-2">
                                    <span class="badge bg-warning text-dark">VIP Area</span>
                                    <span class="badge bg-secondary">6 Kursi</span>
                                </div>
                                <p class="text-muted small mb-3">Area VIP dengan privasi maksimal</p>
                                <div class="price-tag">Tersedia</div>
                            </div>
                        </div>
                    </div>

                    <!-- Table 4 - Occupied -->
                    <div class="col-lg-4 col-md-6 mb-4 table-option" data-location="indoor" data-capacity="4">
                        <div class="menu-card table-selection-card occupied" data-table="4">
                            <div class="card-body text-center p-4">
                                <div class="table-visual mb-3">
                                    <i class="fas fa-chair fa-3x text-danger"></i>
                                </div>
                                <h5 class="card-title">Meja 4</h5>
                                <div class="mb-2">
                                    <span class="badge bg-info">Indoor</span>
                                    <span class="badge bg-secondary">4 Kursi</span>
                                </div>
                                <p class="text-muted small mb-3">Sudah terisi untuk waktu ini</p>
                                <div class="badge bg-danger">Tidak Tersedia</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-between">
                    <button class="btn btn-cafe-outline" onclick="prevStep(1)">
                        <i class="fas fa-arrow-left me-2"></i> Kembali
                    </button>
                    <button class="btn btn-cafe" onclick="nextStep(3)" id="continueToStep3" disabled>
                        Lanjut ke Data Pelanggan <i class="fas fa-arrow-right ms-2"></i>
                    </button>
                </div>
            </div>

            <!-- Step 3: Customer Information -->
            <div class="content-card mb-4 fade-in-up step-content" id="stepContent3" style="display: none;">
                <h5 class="h2-title mb-4">
                    <i class="fas fa-user me-2"></i>
                    Informasi Pelanggan
                </h5>

                <form id="customerForm">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Nama Lengkap *</label>
                                <input type="text" class="form-control search-box" id="customerName" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Email *</label>
                                <input type="email" class="form-control search-box" id="customerEmail" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Nomor Telepon *</label>
                                <input type="tel" class="form-control search-box" id="customerPhone" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Occasion (Opsional)</label>
                                <select class="form-select search-box" id="occasion">
                                    <option value="">Pilih Occasion</option>
                                    <option value="birthday">Ulang Tahun</option>
                                    <option value="anniversary">Anniversary</option>
                                    <option value="business">Business Meeting</option>
                                    <option value="date">Date</option>
                                    <option value="family">Family Gathering</option>
                                    <option value="other">Lainnya</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Permintaan Khusus (Opsional)</label>
                        <textarea class="form-control search-box" id="specialRequests" rows="4" 
                                  placeholder="Contoh: Dekorasi ulang tahun, makanan vegetarian, dll."></textarea>
                    </div>
                </form>

                <div class="d-flex justify-content-between">
                    <button class="btn btn-cafe-outline" onclick="prevStep(2)">
                        <i class="fas fa-arrow-left me-2"></i> Kembali
                    </button>
                    <button class="btn btn-cafe" onclick="nextStep(4)">
                        Review Reservasi <i class="fas fa-arrow-right ms-2"></i>
                    </button>
                </div>
            </div>

            <!-- Step 4: Confirmation -->
            <div class="content-card mb-4 fade-in-up step-content" id="stepContent4" style="display: none;">
                <h5 class="h2-title mb-4">
                    <i class="fas fa-check-circle me-2"></i>
                    Konfirmasi Reservasi
                </h5>

                <div id="reservationSummary">
                    <!-- Summary will be populated by JavaScript -->
                </div>

                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong>Catatan:</strong> Reservasi Anda akan dikonfirmasi dalam 15 menit. Kami akan mengirim konfirmasi melalui email dan SMS.
                </div>

                <div class="d-flex justify-content-between">
                    <button class="btn btn-cafe-outline" onclick="prevStep(3)">
                        <i class="fas fa-arrow-left me-2"></i> Kembali
                    </button>
                    <button class="btn btn-cafe" onclick="submitReservation()">
                        <i class="fas fa-check me-2"></i> Konfirmasi Reservasi
                    </button>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <div class="content-card fade-in-up">
                <h6 class="h2-title mb-3">Ringkasan Reservasi</h6>
                <div id="reservationPreview">
                    <div class="text-center text-muted py-4">
                        <i class="fas fa-calendar-plus fa-3x mb-3"></i>
                        <p>Mulai pilih tanggal dan waktu untuk melihat ringkasan reservasi</p>
                    </div>
                </div>
            </div>

            <!-- Cafe Info -->
            <div class="content-card mt-4 fade-in-up">
                <h6 class="h2-title mb-3">Informasi Café</h6>
                <div class="mb-3">
                    <i class="fas fa-clock text-cafe me-2"></i>
                    <strong>Jam Operasional:</strong><br>
                    <small class="text-muted">Senin - Minggu: 10:00 - 23:00</small>
                </div>
                <div class="mb-3">
                    <i class="fas fa-map-marker-alt text-cafe me-2"></i>
                    <strong>Alamat:</strong><br>
                    <small class="text-muted">Jl. Café Street No. 123, Jakarta</small>
                </div>
                <div class="mb-3">
                    <i class="fas fa-phone text-cafe me-2"></i>
                    <strong>Telepon:</strong><br>
                    <small class="text-muted">(021) 1234-5678</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Check Reservation Modal -->
    <div class="modal fade" id="checkReservationModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Cek Status Reservasi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Kode Reservasi atau Email</label>
                        <input type="text" class="form-control" id="reservationCode" placeholder="Masukkan kode reservasi atau email">
                    </div>
                    <button class="btn btn-cafe w-100" onclick="searchReservation()">
                        <i class="fas fa-search me-2"></i>Cari Reservasi
                    </button>
                </div>
            </div>
        </div>
    </div>

    <style>
        .step-item {
            padding: 20px;
            transition: all 0.3s ease;
        }
        
        .step-item.active {
            background: linear-gradient(135deg, rgba(139, 94, 60, 0.1), rgba(160, 82, 45, 0.1));
            border-radius: 15px;
        }
        
        .step-number {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #8B5E3C;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            font-weight: bold;
        }
        
        .step-item:not(.active) .step-number {
            background: #ddd;
            color: #666;
        }
        
        .time-slot {
            padding: 15px;
            text-align: center;
            transition: all 0.3s ease;
        }
        
        .time-slot.selected {
            background: linear-gradient(135deg, #8B5E3C, #A0522D);
            color: white;
            border-color: #8B5E3C;
        }
        
        .table-selection-card {
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .table-selection-card:hover:not(.occupied) {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        }
        
        .table-selection-card.selected {
            border: 3px solid #8B5E3C;
            transform: translateY(-5px);
        }
        
        .table-selection-card.occupied {
            opacity: 0.6;
            cursor: not-allowed;
        }
        
        .text-cafe {
            color: #8B5E3C;
        }
    </style>

    <script>
        let currentStep = 1;
        let reservationData = {
            date: '',
            time: '',
            guests: '',
            table: null,
            customer: {}
        };

        // Initialize
        document.addEventListener('DOMContentLoaded', function() {
            // Set minimum date to today
            const dateInput = document.getElementById('reservationDate');
            const today = new Date().toISOString().split('T')[0];
            dateInput.setAttribute('min', today);
            
            // Add event listeners
            setupEventListeners();
        });

        function setupEventListeners() {
            // Date and guest count change
            document.getElementById('reservationDate').addEventListener('change', updatePreview);
            document.getElementById('guestCount').addEventListener('change', updatePreview);
            
            // Time slot selection
            document.querySelectorAll('.time-slot').forEach(btn => {
                btn.addEventListener('click', function() {
                    document.querySelectorAll('.time-slot').forEach(b => {
                        b.classList.remove('selected', 'btn-cafe');
                        b.classList.add('btn-cafe-outline');
                    });
                    this.classList.add('selected', 'btn-cafe');
                    this.classList.remove('btn-cafe-outline');
                    
                    const time = this.dataset.time;
                    if (time === 'custom') {
                        document.getElementById('customTimeInput').style.display = 'block';
                    } else {
                        document.getElementById('customTimeInput').style.display = 'none';
                        reservationData.time = time;
                        updatePreview();
                    }
                });
            });
            
            // Custom time input
            document.getElementById('customTime').addEventListener('change', function() {
                reservationData.time = this.value;
                updatePreview();
            });
            
            // Table filter
            document.querySelectorAll('[data-filter]').forEach(btn => {
                btn.addEventListener('click', function() {
                    const filter = this.dataset.filter;
                    
                    // Update active button
                    document.querySelectorAll('[data-filter]').forEach(b => {
                        b.classList.remove('active', 'btn-cafe');
                        b.classList.add('btn-cafe-outline');
                    });
                    this.classList.add('active', 'btn-cafe');
                    this.classList.remove('btn-cafe-outline');
                    
                    // Filter tables
                    document.querySelectorAll('.table-option').forEach(table => {
                        if (filter === 'all' || table.dataset.location === filter) {
                            table.style.display = 'block';
                        } else {
                            table.style.display = 'none';
                        }
                    });
                });
            });
        }

        function nextStep(step) {
            if (validateCurrentStep()) {
                currentStep = step;
                showStep(step);
                updateStepIndicator();
            }
        }

        function prevStep(step) {
            currentStep = step;
            showStep(step);
            updateStepIndicator();
        }

        function showStep(step) {
            // Hide all steps
            document.querySelectorAll('.step-content').forEach(content => {
                content.style.display = 'none';
            });
            
            // Show current step
            document.getElementById(`stepContent${step}`).style.display = 'block';
        }

        function updateStepIndicator() {
            document.querySelectorAll('.step-item').forEach((item, index) => {
                if (index + 1 <= currentStep) {
                    item.classList.add('active');
                } else {
                    item.classList.remove('active');
                }
            });
        }

        function validateCurrentStep() {
            switch(currentStep) {
                case 1:
                    const date = document.getElementById('reservationDate').value;
                    const guests = document.getElementById('guestCount').value;
                    const timeSelected = document.querySelector('.time-slot.selected');
                    
                    if (!date || !guests || !timeSelected) {
                        alert('Mohon lengkapi tanggal, jumlah tamu, dan waktu reservasi');
                        return false;
                    }
                    
                    reservationData.date = date;
                    reservationData.guests = guests;
                    return true;
                    
                case 2:
                    if (!reservationData.table) {
                        alert('Mohon pilih meja terlebih dahulu');
                        return false;
                    }
                    return true;
                    
                case 3:
                    const name = document.getElementById('customerName').value;
                    const email = document.getElementById('customerEmail').value;
                    const phone = document.getElementById('customerPhone').value;
                    
                    if (!name || !email || !phone) {
                        alert('Mohon lengkapi nama, email, dan nomor telepon');
                        return false;
                    }
                    
                    reservationData.customer = {
                        name: name,
                        email: email,
                        phone: phone,
                        occasion: document.getElementById('occasion').value,
                        specialRequests: document.getElementById('specialRequests').value
                    };
                    
                    generateConfirmationSummary();
                    return true;
            }
            return true;
        }

        function selectTable(tableId, capacity, location) {
            // Remove previous selection
            document.querySelectorAll('.table-selection-card').forEach(card => {
                card.classList.remove('selected');
            });
            
            // Select new table
            const selectedCard = document.querySelector(`[data-table="${tableId}"]`);
            selectedCard.classList.add('selected');
            
            reservationData.table = {
                id: tableId,
                capacity: capacity,
                location: location
            };
            
            // Enable continue button
            document.getElementById('continueToStep3').disabled = false;
            
            updatePreview();
        }

        function updatePreview() {
            const preview = document.getElementById('reservationPreview');
            
            if (reservationData.date || reservationData.time || reservationData.guests || reservationData.table) {
                let html = '<div class="reservation-preview">';
                
                if (reservationData.date) {
                    const dateObj = new Date(reservationData.date);
                    const formattedDate = dateObj.toLocaleDateString('id-ID', { 
                        weekday: 'long', 
                        year: 'numeric', 
                        month: 'long', 
                        day: 'numeric' 
                    });
                    html += `<div class="mb-2"><i class="fas fa-calendar text-cafe me-2"></i><strong>Tanggal:</strong><br><small>${formattedDate}</small></div>`;
                }
                
                if (reservationData.time) {
                    html += `<div class="mb-2"><i class="fas fa-clock text-cafe me-2"></i><strong>Waktu:</strong><br><small>${reservationData.time}</small></div>`;
                }
                
                if (reservationData.guests) {
                    html += `<div class="mb-2"><i class="fas fa-users text-cafe me-2"></i><strong>Jumlah Tamu:</strong><br><small>${reservationData.guests} orang</small></div>`;
                }
                
                if (reservationData.table) {
                    html += `<div class="mb-2"><i class="fas fa-chair text-cafe me-2"></i><strong>Meja:</strong><br><small>Meja ${reservationData.table.id} (${reservationData.table.location})</small></div>`;
                }
                
                html += '</div>';
                preview.innerHTML = html;
            }
        }

        function generateConfirmationSummary() {
            const summary = document.getElementById('reservationSummary');
            const dateObj = new Date(reservationData.date);
            const formattedDate = dateObj.toLocaleDateString('id-ID', { 
                weekday: 'long', 
                year: 'numeric', 
                month: 'long', 
                day: 'numeric' 
            });
            
            let html = `
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="text-cafe">Detail Reservasi</h6>
                        <table class="table table-borderless">
                            <tr><td><strong>Tanggal:</strong></td><td>${formattedDate}</td></tr>
                            <tr><td><strong>Waktu:</strong></td><td>${reservationData.time}</td></tr>
                            <tr><td><strong>Jumlah Tamu:</strong></td><td>${reservationData.guests} orang</td></tr>
                            <tr><td><strong>Meja:</strong></td><td>Meja ${reservationData.table.id} (${reservationData.table.location})</td></tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-cafe">Data Pelanggan</h6>
                        <table class="table table-borderless">
                            <tr><td><strong>Nama:</strong></td><td>${reservationData.customer.name}</td></tr>
                            <tr><td><strong>Email:</strong></td><td>${reservationData.customer.email}</td></tr>
                            <tr><td><strong>Telepon:</strong></td><td>${reservationData.customer.phone}</td></tr>
                            ${reservationData.customer.occasion ? `<tr><td><strong>Occasion:</strong></td><td>${reservationData.customer.occasion}</td></tr>` : ''}
                        </table>
                    </div>
                </div>
            `;
            
            if (reservationData.customer.specialRequests) {
                html += `
                    <div class="mt-3">
                        <h6 class="text-cafe">Permintaan Khusus</h6>
                        <p class="text-muted">${reservationData.customer.specialRequests}</p>
                    </div>
                `;
            }
            
            summary.innerHTML = html;
        }

        function submitReservation() {
            // Generate reservation code
            const reservationCode = 'RSV-' + Date.now().toString().slice(-6);
            
            // Here you would normally send data to server
            alert(`Reservasi berhasil dibuat!\n\nKode Reservasi: ${reservationCode}\n\nKonfirmasi akan dikirim ke email Anda dalam 15 menit.`);
            
            // Reset form and redirect
            setTimeout(() => {
                window.location.href = '/customer/menu';
            }, 2000);
        }

        function checkReservation() {
            new bootstrap.Modal(document.getElementById('checkReservationModal')).show();
        }

        function searchReservation() {
            const code = document.getElementById('reservationCode').value;
            if (!code) {
                alert('Mohon masukkan kode reservasi atau email');
                return;
            }
            
            // Here you would normally search in database
            alert('Fitur pencarian reservasi akan dikembangkan');
        }
    </script>
</x-app-layout>