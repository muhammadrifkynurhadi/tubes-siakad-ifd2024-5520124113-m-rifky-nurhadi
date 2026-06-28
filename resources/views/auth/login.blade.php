<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SIAKAD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap');

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8fafc;
            background-image: 
                radial-gradient(at 0% 0%, rgba(37, 99, 235, 0.08) 0px, transparent 50%), 
                radial-gradient(at 100% 100%, rgba(37, 99, 235, 0.05) 0px, transparent 50%),
                radial-gradient(at 50% 0%, rgba(37, 99, 235, 0.04) 0px, transparent 50%);
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        .login-card {
            border: 1px solid #e2e8f0;
            border-radius: 24px;
            box-shadow: 0 20px 25px -5px rgba(37, 99, 235, 0.04), 0 8px 10px -6px rgba(0, 0, 0, 0.02);
            background-color: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(12px);
            padding: 2.5rem !important;
        }
        .logo-icon {
            background: linear-gradient(135deg, #2563eb, #1e3a8a);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-size: 3.5rem;
        }
        .form-label {
            font-weight: 600;
            color: #334155;
            font-size: 0.88rem;
        }
        .form-control {
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 0.75rem 1.1rem;
            font-size: 0.95rem;
            background-color: #f8fafc;
            transition: all 0.2s ease;
        }
        .form-control:focus {
            background-color: #ffffff;
            border-color: #2563eb;
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
            outline: none;
        }
        .btn-login {
            background-color: #2563eb;
            border-color: #2563eb;
            color: #ffffff;
            font-weight: 700;
            padding: 0.75rem 1rem;
            border-radius: 12px;
            transition: all 0.2s ease;
        }
        .btn-login:hover {
            background-color: #1d4ed8;
            border-color: #1d4ed8;
            color: #ffffff;
            box-shadow: 0 4px 14px rgba(37, 99, 235, 0.25);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5 col-lg-4">
                <div class="card login-card shadow p-4">
                    <div class="text-center mb-4">
                        <i class="bi bi-mortarboard-fill logo-icon"></i>
                        <h3 class="fw-bold mt-3 mb-0" style="color: #0f172a; letter-spacing: -0.5px;">SIAKAD</h3>
                        <p class="text-muted small mt-1">Sistem Informasi Akademik Sederhana</p>
                    </div>

                    @if ($errors->any())
                        <div class="alert alert-danger py-2 small" style="border: none; border-radius: 10px;">
                            @foreach ($errors->all() as $error)
                                <div>{{ $error }}</div>
                            @endforeach
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login.submit') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <div class="form-check mb-4">
                            <input type="checkbox" name="remember" class="form-check-input" id="remember" style="cursor: pointer;">
                            <label class="form-check-label text-muted small" for="remember" style="cursor: pointer; font-weight: 500;">Ingat saya</label>
                        </div>
                        <button type="submit" class="btn btn-login w-100">Masuk</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
