<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login - {{ config('app.name', 'Warung Maida') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=poppins:400,500,600,700,800&display=swap" rel="stylesheet" />

    <style>
        /* Mengikuti Tema Dark & Fire Warung Maida */
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #1a1a1a 0%, #2d1810 50%, #3d1f14 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            position: relative;
        }

        /* Efek Cahaya Api di Background */
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background: 
                radial-gradient(circle at 20% 30%, rgba(255, 69, 0, 0.1), transparent 40%),
                radial-gradient(circle at 80% 70%, rgba(255, 140, 0, 0.1), transparent 40%);
            animation: float 10s ease-in-out infinite;
            pointer-events: none;
        }

        @keyframes float {
            0%, 100% { transform: translate(0,0); }
            50% { transform: translate(-20px, 15px); }
        }

        .login-container {
            position: relative;
            z-index: 1;
            width: 95%;
            max-width: 900px;
            display: grid;
            grid-template-columns: 1fr 1.1fr;
            background: rgba(26, 26, 26, 0.85);
            backdrop-filter: blur(20px);
            border-radius: 28px;
            border: 1px solid rgba(255, 69, 0, 0.2);
            box-shadow: 0 25px 50px rgba(0,0,0,0.5);
            overflow: hidden;
        }

        /* LEFT SIDE - Branding */
        .login-left {
            background: linear-gradient(180deg, #0f0f0f 0%, #1a1a1a 100%);
            padding: 3rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            color: #fff;
            position: relative;
            border-right: 1px solid rgba(255, 69, 0, 0.1);
        }

        .logo-big {
            width: 110px;
            height: 110px;
            background: linear-gradient(135deg, #ff4500, #ff8c00);
            border-radius: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3.5rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 10px 30px rgba(255, 69, 0, 0.4);
            animation: flameScale 2s infinite;
        }

        @keyframes flameScale {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }

        .login-left h2 {
            font-size: 1.8rem;
            font-weight: 800;
            margin-bottom: .75rem;
            background: linear-gradient(135deg, #ff4500, #ff8c00);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .login-left p {
            font-size: .95rem;
            color: #b0b0b0;
            max-width: 280px;
        }

        .mini-features {
            display: flex;
            gap: 0.8rem;
            margin-top: 2rem;
        }

        .mini {
            background: rgba(255, 69, 0, 0.15);
            border: 1px solid rgba(255, 69, 0, 0.3);
            color: #ff8c00;
            border-radius: 12px;
            padding: .6rem 1rem;
            font-size: .75rem;
            font-weight: 600;
        }

        /* RIGHT SIDE - Form */
        .login-right {
            background: #1a1a1a;
            padding: 3.5rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .login-header { margin-bottom: 2rem; }

        .back-link {
            font-size: .85rem;
            color: #ff6b00;
            text-decoration: none;
            font-weight: 600;
            display: inline-block;
            margin-bottom: .75rem;
            transition: 0.3s;
        }

        .back-link:hover { color: #ff8c00; transform: translateX(-5px); }

        .login-header h1 {
            font-size: 2.2rem;
            font-weight: 800;
            color: #fff;
            letter-spacing: -1px;
        }

        .login-header p { color: #808080; font-size: .95rem; }

        /* Form Inputs */
        .form-group { margin-bottom: 1.4rem; }

        .form-label {
            display: block;
            font-size: .85rem;
            font-weight: 600;
            margin-bottom: .5rem;
            color: #b0b0b0;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .form-input {
            width: 100%;
            padding: 1rem 1.2rem;
            border-radius: 14px;
            border: 1px solid #333;
            background: #0f0f0f;
            color: #fff;
            font-family: inherit;
            font-size: .95rem;
            transition: .3s;
        }

        .form-input:focus {
            outline: none;
            border-color: #ff4500;
            box-shadow: 0 0 0 4px rgba(255, 69, 0, 0.15);
            background: #151515;
        }

        /* Validation */
        .is-invalid { border-color: #dc143c !important; }
        .invalid-feedback {
            font-size: .8rem;
            color: #ff4500;
            margin-top: .4rem;
            display: block;
        }

        .form-check {
            display: flex;
            align-items: center;
            gap: .6rem;
            margin-bottom: 1.8rem;
            color: #808080;
            font-size: .9rem;
            cursor: pointer;
        }

        .form-check input { accent-color: #ff4500; }

        /* Button */
        .btn-login {
            width: 100%;
            padding: 1.1rem;
            border-radius: 14px;
            border: none;
            font-weight: 700;
            font-size: 1rem;
            color: #fff;
            background: linear-gradient(135deg, #ff4500, #ff8c00);
            cursor: pointer;
            transition: .3s;
            text-transform: uppercase;
            letter-spacing: 1px;
            box-shadow: 0 6px 20px rgba(255, 69, 0, 0.3);
        }

        .btn-login:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(255, 69, 0, 0.5);
            filter: brightness(1.1);
        }

        .forgot, .register {
            text-align: center;
            font-size: .85rem;
            margin-top: 1.2rem;
        }

        .forgot a, .register a {
            color: #ff8c00;
            font-weight: 600;
            text-decoration: none;
        }

        .forgot a:hover, .register a:hover { text-decoration: underline; }

        .register {
            border-top: 1px solid #333;
            padding-top: 1.5rem;
            margin-top: 1.5rem;
            color: #666;
        }

        /* RESPONSIVE */
        @media(max-width: 768px) {
            .login-container { grid-template-columns: 1fr; max-width: 450px; }
            .login-left { display: none; }
            .login-right { padding: 2.5rem 2rem; }
        }
    </style>
</head>

<body>
<div class="login-container">

    <div class="login-left">
        <div class="logo-big">🔥</div>
        <h2>Warung Maida</h2>
        <p>Ayam Geprek Terpedas Se-Indonesia. Silahkan masuk untuk mengelola sistem pesanan.</p>

        <div class="mini-features">
            <div class="mini">⚡ Cepat</div>
            <div class="mini">🔥 Pedas</div>
            <div class="mini">📊 Akurat</div>
        </div>
    </div>

    <div class="login-right">
        <div class="login-header">
            <a href="{{ url('/') }}" class="back-link">← Kembali ke Beranda</a>
            <h1>Masuk</h1>
            <p>Admin & Staff Portal</p>
        </div>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="form-group">
                <label class="form-label">Email Address</label>
                <input type="email" 
                       name="email" 
                       value="{{ old('email') }}" 
                       placeholder="nama@email.com"
                       required 
                       autofocus
                       class="form-input @error('email') is-invalid @enderror">
                @error('email')
                <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label">Password</label>
                <input type="password" 
                       name="password" 
                       placeholder="••••••••"
                       required 
                       class="form-input @error('password') is-invalid @enderror">
                @error('password')
                <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-check">
                <input type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                <label for="remember">Ingat Sesi Saya</label>
            </div>

            <button type="submit" class="btn-login">Mulai Mengelola 🔥</button>

            @if (Route::has('password.request'))
            <div class="forgot">
                <a href="{{ route('password.request') }}">Lupa Password?</a>
            </div>
            @endif

            @if (Route::has('register'))
            <div class="register">
                Belum terdaftar? 
                <a href="{{ route('register') }}">Buat Akun</a>
            </div>
            @endif
        </form>
    </div>
</div>
</body>
</html>