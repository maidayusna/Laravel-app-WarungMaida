<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Verifikasi Email - Warung Maida</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <style>
        /* Sinkronisasi Tema Warung Maida */
        body {
            background: linear-gradient(135deg, #1a1a1a 0%, #2d1810 50%, #3d1f14 100%) !important;
            min-height: 100vh;
            display: flex;
            align-items: center;
            font-family: 'Segoe UI', sans-serif;
        }

        .card-verify {
            background: rgba(26, 26, 26, 0.9) !important;
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 69, 0, 0.3) !important;
            box-shadow: 0 25px 50px rgba(0,0,0,0.5) !important;
            border-radius: 20px !important;
            overflow: hidden;
        }

        .card-verify .card-header {
            background: linear-gradient(135deg, #ff4500, #ff8c00) !important;
            border-bottom: none !important;
            padding: 20px !important;
        }

        .card-verify .card-body {
            color: #e0e0e0;
            padding: 40px !important;
        }

        .icon-box {
            width: 80px;
            height: 80px;
            background: rgba(255, 69, 0, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            border: 2px solid rgba(255, 69, 0, 0.2);
        }

        .icon-box i {
            color: #ff8c00;
            font-size: 2.5rem;
        }

        .alert-fire {
            background: rgba(50, 205, 50, 0.15) !important;
            border: 1px solid #32cd32 !important;
            color: #32cd32 !important;
            border-radius: 12px !important;
            font-weight: 500;
        }

        .btn-outline-fire {
            color: #ff8c00 !important;
            border: 2px solid #ff8c00 !important;
            background: transparent !important;
            font-weight: 700 !important;
            border-radius: 12px !important;
            padding: 10px 20px !important;
            transition: 0.3s;
            text-transform: uppercase;
            font-size: 12px;
            letter-spacing: 1px;
        }

        .btn-outline-fire:hover {
            background: linear-gradient(135deg, #ff4500, #ff8c00) !important;
            color: white !important;
            border-color: transparent !important;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 69, 0, 0.3);
        }

        .card-footer {
            background: rgba(0, 0, 0, 0.2) !important;
            border-top: 1px solid #333 !important;
            padding: 15px !important;
            color: #888 !important;
        }

        .text-highlight {
            color: #ff8c00;
            font-weight: 600;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-6">
            <div class="card card-verify shadow">

                {{-- HEADER --}}
                <div class="card-header text-white text-center">
                    <h5 class="mb-0 fw-bold text-uppercase" style="letter-spacing: 1px;">
                        <i class="bi bi-shield-lock-fill me-2"></i>
                        Verifikasi Keamanan
                    </h5>
                    <small style="opacity: 0.9;">Warung Maida - Ayam Geprek</small>
                </div>

                {{-- BODY --}}
                <div class="card-body text-center">

                    {{-- ALERT BERHASIL --}}
                    @if (session('resent'))
                        <div class="alert alert-fire mb-4">
                            <i class="bi bi-check-circle-fill me-1"></i>
                            Link verifikasi baru telah dikirim ke email Anda.
                        </div>
                    @endif

                    <div class="icon-box">
                        <i class="bi bi-envelope-open-heart"></i>
                    </div>

                    <h4 class="mb-3 fw-bold text-white">Cek Kotak Masuk Anda</h4>

                    <p class="mb-2">
                        Sebelum memulai pesanan, silakan <span class="text-highlight">verifikasi email</span> Anda.
                    </p>

                    <p class="text-muted mb-4" style="font-size: 0.9rem;">
                        Kami telah mengirimkan link aktivasi ke email Anda. Jika tidak ada di kotak masuk, silakan periksa folder <span class="badge bg-dark text-warning">Spam</span>.
                    </p>

                    {{-- RESEND --}}
                    <form class="d-inline" method="POST" action="{{ route('verification.resend') }}">
                        @csrf
                        <button type="submit" class="btn btn-outline-fire">
                            <i class="bi bi-send-fill me-2"></i>
                            Kirim Ulang Link Verifikasi
                        </button>
                    </form>
                </div>

                {{-- FOOTER --}}
                <div class="card-footer text-center">
                    <small>
                        © {{ date('Y') }} Staff Portal | Warung Maida 🔥
                    </small>
                </div>

            </div>
        </div>
    </div>
</div>

</body>
</html>