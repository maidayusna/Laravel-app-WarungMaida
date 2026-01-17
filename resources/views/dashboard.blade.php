@extends('layouts.dashboard')

@section('content')


{{-- STATISTIK INVENTORY --}}
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h2><i class="fas fa-fire"></i> Dashboard Warung Maida</h2>
            <div class="alert">
                🔥 Selamat datang di Warung Maida - Ayam Geprek Terpedas Se-Indonesia!
            </div>
            <p>
                Gunakan menu di sidebar untuk mengelola data Menu, Pesanan, Pelanggan, Transaksi, dan Laporan Penjualan.
            </p>
            <hr style="border-color: rgba(255, 69, 0, 0.3); margin: 15px 0;">
            <p class="text-muted">
                Sistem ini dibuat untuk pengelolaan <strong>Warung Ayam Geprek Maida</strong> 
            </p>
        </div>

        <!-- Statistics Cards -->
        <div class="stats-grid">
            <div class="stat-card stat-primary">
                <div class="stat-icon">
                    <i class="fas fa-utensils"></i>
                </div>
                <div class="stat-info">
                    <h3 class="stat-number">240</h3>
                    <p class="stat-label">Total Pesanan</p>
                </div>
            </div>

            <div class="stat-card stat-success">
                <div class="stat-icon">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
                <div class="stat-info">
                    <h3 class="stat-number">Rp 8,5Jt</h3>
                    <p class="stat-label">Pendapatan Hari Ini</p>
                </div>
            </div>

            <div class="stat-card stat-warning">
                <div class="stat-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-info">
                    <h3 class="stat-number">50</h3>
                    <p class="stat-label">Pelanggan Aktif</p>
                </div>
            </div>

            <div class="stat-card stat-danger">
                <div class="stat-icon">
                    <i class="fas fa-pepper-hot"></i>
                </div>
                <div class="stat-info">
                    <h3 class="stat-number">5</h3>
                    <p class="stat-label">Menu Tersedia</p>
                </div>
            </div>
        </div>

        <!-- Bottom Section -->
        <div class="bottom-grid">
            <!-- Menu Terlaris -->
            <div class="card">
                <h5><i class="fas fa-fire"></i> Menu Terlaris Hari Ini</h5>
                <ul class="menu-list">
                    <li>
                        <span class="menu-name">
                            <i class="fas fa-drumstick-bite" style="color: #ff6b00;"></i>
                            <span>Ayam Geprek Original</span>
                        </span>
                        <span class="spicy-level">
                            <span class="chili">🌶</span>
                        </span>
                    </li>
                    <li>
                        <span class="menu-name">
                            <i class="fas fa-drumstick-bite" style="color: #ff6b00;"></i>
                            <span>Ayam Penyet</span>
                        </span>
                        <span class="spicy-level">
                            <span class="chili">🌶</span>
                            <span class="chili">🌶</span>
                            <span class="chili">🌶</span>
                        </span>
                    </li>
                    <li>
                        <span class="menu-name">
                            <i class="fas fa-drumstick-bite" style="color: #ff6b00;"></i>
                            <span>Geprek Sambal Matah</span>
                        </span>
                        <span class="spicy-level">
                            <span class="chili">🌶</span>
                            <span class="chili">🌶</span>
                            <span class="chili">🌶</span>
                            <span class="chili">🌶</span>
                        </span>
                    </li>
                    <li>
                        <span class="menu-name">
                            <i class="fas fa-drumstick-bite" style="color: #ff6b00;"></i>
                            <span>Geprek Penyet</span>
                        </span>
                        <span class="spicy-level">
                            <span class="chili">🌶</span>
                        </span>
                    </li>
                    <li>
                        <span class="menu-name">
                            <i class="fas fa-drumstick-bite" style="color: #ff6b00;"></i>
                            <span>Paket Hemat</span>
                        </span>
                        <span class="spicy-level">
                            <span class="chili">🌶</span>
                            <span class="chili">🌶</span>
                        </span>
                    </li>
                </ul>
            </div>

            <!-- Level Kepedasan -->
            <div class="card">
                <h5><i class="fas fa-chart-bar"></i> Statistik Level Kepedasan</h5>
                <div class="spicy-stats">
                    <div class="spicy-item">
                        <div class="spicy-label">
                            <span>🟢 Mild (Level 1-2)</span>
                            <span>25%</span>
                        </div>
                        <div class="progress">
                            <div class="progress-bar bg-success" style="width: 25%;">25%</div>
                        </div>
                    </div>
                    <div class="spicy-item">
                        <div class="spicy-label">
                            <span>🟡 Medium (Level 3-4)</span>
                            <span>45%</span>
                        </div>
                        <div class="progress">
                            <div class="progress-bar bg-warning" style="width: 45%;">45%</div>
                        </div>
                    </div>
                    <div class="spicy-item">
                        <div class="spicy-label">
                            <span>🔴 Extra Hot (Level 5+)</span>
                            <span>30%</span>
                        </div>
                        <div class="progress">
                            <div class="progress-bar bg-danger" style="width: 30%;">30%</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Animasi loading progress bars
        window.addEventListener('load', function() {
            const progressBars = document.querySelectorAll('.progress-bar');
            progressBars.forEach(bar => {
                const width = bar.style.width;
                bar.style.width = '0%';
                setTimeout(() => {
                    bar.style.width = width;
                }, 100);
            });
        });

        // Animasi counter untuk angka
        function animateCounter(element) {
            const target = parseInt(element.textContent.replace(/[^0-9]/g, ''));
            const duration = 2000;
            const step = target / (duration / 16);
            let current = 0;
            
            const isRupiah = element.textContent.includes('Rp');
            
            const timer = setInterval(() => {
                current += step;
                if (current >= target) {
                    current = target;
                    clearInterval(timer);
                }
                
                if (isRupiah) {
                    element.textContent = 'Rp ' + (current / 1000).toFixed(1) + 'Jt';
                } else {
                    element.textContent = Math.floor(current);
                }
            }, 16);
        }

        // Jalankan animasi counter saat halaman dimuat
        window.addEventListener('load', function() {
            document.querySelectorAll('.stat-number').forEach(animateCounter);
        });
    </script>

@endsection
