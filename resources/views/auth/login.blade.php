<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — StockIn Monitor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background: #1a1a2e; min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .login-card { background: #fff; border-radius: 16px; padding: 2.5rem; width: 100%; max-width: 400px; box-shadow: 0 20px 60px rgba(0,0,0,0.3); }
        .brand { text-align: center; margin-bottom: 2rem; }
        .brand i { font-size: 40px; color: #378ADD; }
        .brand h4 { font-weight: 600; margin-top: 8px; color: #1a1a2e; }
        .brand p { font-size: 13px; color: #888; }
        .btn-login { background: #378ADD; border: none; width: 100%; padding: 10px; border-radius: 8px; font-size: 15px; }
        .btn-login:hover { background: #185FA5; }
        .form-control { border-radius: 8px; padding: 10px 14px; }
        .form-control:focus { border-color: #378ADD; box-shadow: 0 0 0 3px rgba(55,138,221,0.15); }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="brand">
            <i class="bi bi-box-seam"></i>
            <h4>StockIn Monitor</h4>
            <p>Sistem Monitoring Barang Masuk</p>
        </div>

        @if($errors->any())
        <div class="alert alert-danger py-2 mb-3">
            <i class="bi bi-exclamation-circle"></i> {{ $errors->first() }}
        </div>
        @endif

        <form method="POST" action="/login">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-500">Email</label>
                <input type="email" name="email" class="form-control" placeholder="email@example.com" value="{{ old('email') }}" required autofocus>
            </div>
            <div class="mb-4">
                <label class="form-label fw-500">Password</label>
                <input type="password" name="password" class="form-control" placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn btn-login text-white">
                <i class="bi bi-box-arrow-in-right"></i> Masuk
            </button>
        </form>
    </div>
</body>
</html>