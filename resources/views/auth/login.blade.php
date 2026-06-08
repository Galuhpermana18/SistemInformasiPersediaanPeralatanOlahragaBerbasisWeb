<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - {{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { min-height: 100vh; background: linear-gradient(135deg, #14213d, #0f766e); }
        .login-card { max-width: 430px; border: 0; border-radius: 8px; box-shadow: 0 20px 50px rgba(0,0,0,.22); }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center p-3">
    <div class="card login-card w-100">
        <div class="card-body p-4 p-md-5">
            <div class="text-center mb-4">
                <div class="bg-primary text-white rounded-2 d-inline-flex align-items-center justify-content-center mb-3" style="width:58px;height:58px;">
                    <i class="bi bi-trophy fs-2"></i>
                </div>
                <h1 class="h4 mb-1">Jewepe Sport Inventory</h1>
                <p class="text-muted mb-0">Masuk untuk mengelola persediaan olahraga.</p>
            </div>
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger">Email atau password tidak sesuai.</div>
            @endif
            <form action="{{ route('login.process') }}" method="POST">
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
                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                    <label class="form-check-label" for="remember">Ingat saya</label>
                </div>
                <button class="btn btn-primary w-100"><i class="bi bi-box-arrow-in-right me-1"></i> Login</button>
            </form>
        </div>
    </div>
</body>
</html>
