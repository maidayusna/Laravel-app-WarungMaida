<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Warung Maida - Ayam Geprek') }}</title>
    
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=poppins:400,600,700,800&display=swap" rel="stylesheet" />
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #1a1a1a 0%, #2d1810 50%, #3d1f14 100%);
            background-attachment: fixed;
            overflow-x: hidden;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
        }
        
        /* Efek Cahaya Bara Api */
        body::before {
            content: '';
            position: fixed;
            width: 200%;
            height: 200%;
            background: 
                radial-gradient(circle at 20% 50%, rgba(255, 69, 0, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(255, 140, 0, 0.1) 0%, transparent 50%);
            animation: float 15s ease-in-out infinite;
            z-index: 0;
        }
        
        @keyframes float {
            0%, 100% { transform: translate(0, 0); }
            50% { transform: translate(-20px, 20px); }
        }
        
        .container {
            position: relative;
            z-index: 1;
            width: 95%;
            max-width: 1200px;
            padding: 1rem;
        }
        
        /* Glassmorphism Card */
        .card {
            background: rgba(20, 20, 20, 0.7);
            backdrop-filter: blur(20px);
            border-radius: 40px;
            padding: 4rem;
            box-shadow: 0 25px 50px rgba(0,0,0,0.5);
            border: 1px solid rgba(255, 69, 0, 0.2);
            animation: fadeInUp 0.8s ease-out;
        }
        
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        /* Header & Nav */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 4rem;
            flex-wrap: wrap;
            gap: 1.5rem;
        }
        
        .logo {
            font-size: 1.6rem;
            font-weight: 800;
            letter-spacing: -1px;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        
        .logo-icon {
            width: 55px;
            height: 55px;
            background: linear-gradient(135deg, #ff4500 0%, #ff8c00 100%);
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            box-shadow: 0 8px 20px rgba(255, 69, 0, 0.4);
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% { transform: scale(1); box-shadow: 0 8px 20px rgba(255, 69, 0, 0.4); }
            50% { transform: scale(1.05); box-shadow: 0 12px 30px rgba(255, 69, 0, 0.6); }
            100% { transform: scale(1); box-shadow: 0 8px 20px rgba(255, 69, 0, 0.4); }
        }
        
        .nav { display: flex; gap: 1rem; }
        
        .btn {
            padding: 0.8rem 2.2rem;
            border-radius: 15px;
            text-decoration: none;
            font-weight: 700;
            transition: 0.3s;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 1px;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #ff4500 0%, #ff8c00 100%);
            color: white;
            box-shadow: 0 10px 20px rgba(255, 69, 0, 0.3);
        }
        
        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(255, 69, 0, 0.5);
            filter: brightness(1.1);
        }
        
        .btn-outline {
            background: rgba(255, 255, 255, 0.05);
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .btn-outline:hover {
            background: rgba(255, 255, 255, 0.1);
            border-color: #ff8c00;
        }
        
        /* Main Content */
        .main-content {
            display: grid;
            grid-template-columns: 1.2fr 0.8fr;
            gap: 4rem;
            align-items: center;
        }
        
        .content-left h1 {
            font-size: 3.8rem;
            font-weight: 800;
            line-height: 1.1;
            margin-bottom: 1.5rem;
            text-shadow: 0 4px 20px rgba(0,0,0,0.5);
        }
        
        .gradient-text {
            background: linear-gradient(135deg, #ff4500 0%, #ffc107 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .content-left p {
            color: #b0b0b0;
            font-size: 1.1rem;
            line-height: 1.6;
            margin-bottom: 2.5rem;
            max-width: 600px;
        }
        
        .features {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
        }
        
        .feature-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1.5rem;
            background: rgba(255, 255, 255, 0.03);
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.05);
            transition: 0.3s;
        }
        
        .feature-item:hover {
            background: rgba(255, 69, 0, 0.08);
            transform: translateY(-5px);
            border-color: rgba(255, 69, 0, 0.3);
        }
        
        .feature-icon {
            font-size: 1.8rem;
            filter: drop-shadow(0 0 10px rgba(255,69,0,0.5));
        }
        
        .feature-text h3 { font-size: 1rem; margin-bottom: 0.2rem; color: #fff; }
        .feature-text p { font-size: 0.85rem; margin: 0; color: #888; }
        
        /* Floating Cards */
        .content-right { position: relative; height: 450px; }
        
        .floating-card {
            position: absolute;
            background: rgba(30, 30, 30, 0.8);
            backdrop-filter: blur(15px);
            border-radius: 25px;
            padding: 1.5rem;
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 15px 35px rgba(0,0,0,0.4);
            animation: floatAnim 6s ease-in-out infinite;
            width: 220px;
        }
        
        @keyframes floatAnim {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-20px); }
        }
        
        .f-1 { top: 0; left: 0; animation-delay: 0s; }
        .f-2 { top: 20%; right: 0; animation-delay: 1.5s; border-color: rgba(255, 69, 0, 0.4); }
        .f-3 { bottom: 5%; left: 15%; animation-delay: 3s; }

        .card-val { font-size: 1.8rem; font-weight: 800; color: #ff4500; display: block; margin-top: 5px; }
        .card-label { font-size: 0.8rem; color: #888; text-transform: uppercase; letter-spacing: 1px; }

        /* Responsive */
        @media (max-width: 968px) {
            .main-content { grid-template-columns: 1fr; text-align: center; }
            .content-left p { margin: 0 auto 2.5rem; }
            .features { justify-content: center; }
            .content-right { height: 300px; margin-top: 3rem; }
            .f-1 { left: 10%; } .f-2 { right: 10%; } .f-3 { display: none; }
            .header { justify-content: center; }
            .content-left h1 { font-size: 2.8rem; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="header">
                <div class="logo">
                    <div class="logo-icon">🔥</div>
                    <span>WARUNG Maida</span>
                </div>
                
                @if (Route::has('login'))
                    <nav class="nav">
                        @auth
                            <a href="{{ url('/dashboard') }}" class="btn btn-primary">Dashboard Portal</a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-outline">Login</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="btn btn-primary"> Daftar</a>
                            @endif
                        @endauth
                    </nav>
                @endif
            </div>
        
            <div class="main-content">
                <div class="content-left">
                    <h1>
                        Kelola Bisnis <br><span class="gradient-text">Ayam Geprek</span> Secara Digital
                    </h1>
                    <p>
                        Sistem manajemen stok dan inventaris khusus untuk operasional Warung Maida. Pantau bahan baku, stok ayam, dan laporan harian dengan presisi tinggi.
                    </p>
                    
                    <div class="features">
                        <div class="feature-item">
                            <div class="feature-icon">🍗</div>
                            <div class="feature-text">
                                <h3>Stok Bahan Baku</h3>
                                <p>Pantau persediaan ayam & cabai</p>
                            </div>
                        </div>
                        
                        <div class="feature-item">
                            <div class="feature-icon">📉</div>
                            <div class="feature-text">
                                <h3>Barang Keluar</h3>
                                <p>Catat pemakaian bahan harian</p>
                            </div>
                        </div>
                        
                        <div class="feature-item">
                            <div class="feature-icon">🧾</div>
                            <div class="feature-text">
                                <h3>Laporan Cepat</h3>
                                <p>Analisis kebutuhan gudang</p>
                            </div>
                        </div>
                        
                        <div class="feature-item">
                            <div class="feature-icon">⚡</div>
                            <div class="feature-text">
                                <h3>Real-Time Ops</h3>
                                <p>Data sinkron antar cabang</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="content-right">
                    <div class="floating-card f-1">
                        <span class="card-label">Bahan Masuk</span>
                        <span class="card-val">120 Kg</span>
                        <p style="font-size: 0.7rem; color: #555; margin-top:5px;">Update: Baru saja</p>
                    </div>
                    
                    <div class="floating-card f-2">
                        <span class="card-label">Level Pedas</span>
                        <span class="card-val">MAX 🔥</span>
                        <p style="font-size: 0.7rem; color: #555; margin-top:5px;">Favorit Pelanggan</p>
                    </div>

                    <div class="floating-card f-3">
                        <span class="card-label">Total Staff</span>
                        <span class="card-val">12 Aktif</span>
                        <p style="font-size: 0.7rem; color: #555; margin-top:5px;">Shift Pagi/Malam</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>