<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gabung Warung Maida</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <style>
        /* Sinkronisasi dengan Tema Warung Maida */
        body {
            background: linear-gradient(135deg, #1a1a1a 0%, #2d1810 50%, #3d1f14 100%) !important;
            min-height: 100vh;
            display: flex;
            align-items: center;
            font-family: 'Segoe UI', sans-serif;
        }

        .card-register {
            background: rgba(26, 26, 26, 0.9) !important;
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 69, 0, 0.3) !important;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.5) !important;
            border-radius: 20px !important;
            overflow: hidden;
        }

        .card-register .card-header {
            background: linear-gradient(135deg, #ff4500, #ff8c00) !important;
            border-bottom: none !important;
            padding: 25px !important;
        }

        .card-register .card-body {
            color: #e0e0e0;
            padding: 40px !important;
        }

        .form-label {
            color: #b0b0b0 !important;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .form-control {
            background-color: #0f0f0f !important;
            border: 1px solid #333 !important;
            color: #fff !important;
            border-radius: 12px !important;
            padding: 12px 15px !important;
        }

        .form-control:focus {
            border-color: #ff4500 !important;
            box-shadow: 0 0 0 3px rgba(255, 69, 0, 0.2) !important;
            background-color: #151515 !important;
        }

        .btn-fire {
            background: linear-gradient(135deg, #ff4500, #ff8c00) !important;
            border: none !important;
            color: white !important;
            font-weight: 700 !important;
            padding: 12px !important;
            border-radius: 12px !important;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: 0.3s;
        }

        .btn-fire:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(255, 69, 0, 0.4);
            filter: brightness(1.1);
        }

        .card-footer {
            background: rgba(0, 0, 0, 0.2) !important;
            border-top: 1px solid #333 !important;
            padding: 20px !important;
        }

        .text-fire {
            color: #ff8c00 !important;
            text-decoration: none;
        }

        .text-fire:hover {
            text-decoration: underline;
        }

        .flame-icon {
            display: inline-block;
            animation: swing 2s infinite ease-in-out;
        }

        @keyframes swing {
            0%, 100% { transform: rotate(-10deg); }
            50% { transform: rotate(10deg); }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-5">
            <div class="card card-register">

                {{-- HEADER --}}
                <div class="card-header text-white text-center">
                    <h4 class="mb-0 fw-bold">
                        <span class="flame-icon">🔥</span>
                        Gabung Warung Maida
                    </h4>
                    <small style="opacity: 0.9;">Buat akun untuk mulai mengelola</small>
                </div>

                {{-- BODY --}}
                <div class="card-body">
                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        {{-- NAMA --}}
                        <div class="mb-3">
                            <label for="name" class="form-label fw-semibold">Nama Lengkap</label>
                            <input id="name" type="text"
                                class="form-control @error('name') is-invalid @enderror"
                                name="name"
                                placeholder="Masukkan nama Anda"
                                value="{{ old('name') }}"
                                required autofocus>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- EMAIL --}}
                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold">Email </label>
                            <input id="email" type="email"
                                class="form-control @error('email') is-invalid @enderror"
                                name="email"
                                placeholder="email@warungmaida.com"
                                value="{{ old('email') }}"
                                required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- PASSWORD --}}
                        <div class="mb-3">
                            <label for="password" class="form-label fw-semibold">Password</label>
                            <input id="password" type="password"
                                class="form-control @error('password') is-invalid @enderror"
                                name="password"
                                placeholder="••••••••"
                                required>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- KONFIRMASI PASSWORD --}}
                        <div class="mb-4">
                            <label for="password-confirm" class="form-label fw-semibold">Konfirmasi Password</label>
                            <input id="password-confirm" type="password"
                                class="form-control"
                                placeholder="Ulangi password"
                                name="password_confirmation"
                                required>
                        </div>

                        {{-- BUTTON --}}
                        <div class="d-grid">
                            <button type="submit" class="btn btn-fire">
                                <i class="bi bi-person-plus-fill me-1"></i>
                                Daftar Sekarang 🔥
                            </button>
                        </div>
                    </form>
                </div>

                {{-- FOOTER --}}
                <div class="card-footer text-center">
                    <small class="text-muted">
                        Sudah menjadi bagian dari tim?
                        <a href="{{ route('login') }}" class="fw-semibold text-fire">
                            Masuk di sini
                        </a>
                    </small>
                </div>

            </div>
        </div>
    </div>
</div>

</body>
</html>