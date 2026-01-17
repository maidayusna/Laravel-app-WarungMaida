<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reset Password - Warung Herman</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <style>
        body {
            background: linear-gradient(135deg, #1a1a1a 0%, #2d1810 50%, #3d1f14 100%) !important;
            min-height: 100vh;
            display: flex;
            align-items: center;
            font-family: 'Segoe UI', sans-serif;
        }
        .card-reset {
            background: rgba(26, 26, 26, 0.9) !important;
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 69, 0, 0.3) !important;
            box-shadow: 0 25px 50px rgba(0,0,0,0.5) !important;
            border-radius: 20px !important;
            overflow: hidden;
        }
        .card-reset .card-header {
            background: linear-gradient(135deg, #ff4500, #ff8c00) !important;
            border-bottom: none !important;
            padding: 25px !important;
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
        }
        .btn-fire {
            background: linear-gradient(135deg, #ff4500, #ff8c00) !important;
            border: none !important;
            color: white !important;
            font-weight: 700 !important;
            padding: 12px !important;
            border-radius: 12px !important;
            transition: 0.3s;
        }
        .btn-fire:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(255, 69, 0, 0.4);
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card card-reset">
                <div class="card-header text-white text-center">
                    <h4 class="mb-0 fw-bold">Reset Password</h4>
                    <small>Warung Herman Staff Portal</small>
                </div>

                <div class="card-body p-4">
                    @if (session('status'))
                        <div class="alert alert-success border-0 mb-4" style="background: rgba(40, 167, 69, 0.2); color: #28a745;">
                            {{ session('status') }}
                        </div>
                    @endif

                    <p class="text-light opacity-75 mb-4 text-center">Masukkan email Anda untuk menerima link reset password.</p>

                    <form method="POST" action="{{ route('password.email') }}">
                        @csrf
                        <div class="mb-4">
                            <label class="form-label text-secondary small text-uppercase fw-bold">Alamat Email</label>
                            <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autofocus placeholder="email@warungherman.com">
                            @error('email')
                                <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-fire">
                                <i class="bi bi-envelope-fill me-2"></i>Kirim Link Reset
                            </button>
                        </div>
                    </form>
                </div>
                <div class="card-footer bg-transparent border-top border-secondary text-center py-3">
                    <a href="{{ route('login') }}" class="text-decoration-none" style="color: #ff8c00;">Kembali ke Login</a>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>