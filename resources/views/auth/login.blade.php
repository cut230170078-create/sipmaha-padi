<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — SIPMAHA Padi</title>
    <meta name="description" content="Login SIPMAHA Padi - Sistem Informasi Pelaporan Serangan Hama Tanaman Padi Kabupaten Aceh Utara">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; }
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #0f3d22 0%, #1a6b3a 50%, #2e8b57 100%);
            display: flex; align-items: center; justify-content: center;
            position: relative; overflow: hidden;
        }
        body::before {
            content: '';
            position: fixed; inset: 0;
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.04'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }
        .login-card {
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,.3);
            width: 100%; max-width: 440px;
            overflow: hidden;
            position: relative;
            z-index: 1;
        }
        .login-header {
            background: linear-gradient(135deg, #0f3d22, #1a6b3a);
            padding: 2rem 2rem 1.5rem;
            text-align: center;
            color: #fff;
        }
        .login-header .icon-wrap {
            width: 72px; height: 72px;
            background: rgba(255,255,255,.15);
            border-radius: 18px;
            display: flex; align-items: center; justify-content: center;
            font-size: 2.5rem; margin: 0 auto 1rem;
            backdrop-filter: blur(4px);
        }
        .login-header h1 { font-size: 1.5rem; font-weight: 700; margin: 0 0 .25rem; }
        .login-header p { font-size: .82rem; opacity: .8; margin: 0; }
        .login-body { padding: 2rem; }
        .form-label { font-size: .85rem; font-weight: 600; color: #1a2e24; }
        .form-control {
            border-radius: 10px; border: 1.5px solid #dce8e1; padding: .65rem 1rem;
            font-size: .9rem; transition: border-color .2s, box-shadow .2s;
        }
        .form-control:focus {
            border-color: #1a6b3a; box-shadow: 0 0 0 3px rgba(26,107,58,.15);
        }
        .input-group-text {
            background: #f4f7f5; border: 1.5px solid #dce8e1; border-radius: 10px 0 0 10px;
            color: #5a7262;
        }
        .btn-login {
            background: linear-gradient(135deg, #1a6b3a, #2e8b57);
            color: #fff; border: none; border-radius: 10px;
            padding: .75rem; font-size: .95rem; font-weight: 600;
            width: 100%; transition: opacity .2s, transform .1s;
        }
        .btn-login:hover { opacity: .92; transform: translateY(-1px); }
        .login-footer { text-align: center; padding: 0 2rem 1.5rem; font-size: .78rem; color: #5a7262; }
        .demo-accounts { background: #f4f7f5; border-radius: 10px; padding: .85rem 1rem; font-size: .78rem; }
        .demo-accounts table td { padding: .1rem .4rem; }
    </style>
</head>
<body>
<div class="login-card">
    <div class="login-header">
        <div class="icon-wrap">🌾</div>
        <h1>SIPMAHA Padi</h1>
        <p>Sistem Informasi Pelaporan Hama Padi<br>Kabupaten Aceh Utara</p>
    </div>

    <div class="login-body">
        @if(session('success'))
            <div class="alert alert-success py-2 px-3 mb-3 rounded-3" style="font-size:.83rem;">
                <i class="bi bi-check-circle me-1"></i>{{ session('success') }}
            </div>
        @endif
        @if($errors->has('email'))
            <div class="alert alert-danger py-2 px-3 mb-3 rounded-3" style="font-size:.83rem;">
                <i class="bi bi-exclamation-triangle me-1"></i>{{ $errors->first('email') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.post') }}" id="loginForm">
            @csrf
            <div class="mb-3">
                <label class="form-label" for="email">Email</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                    <input type="email" class="form-control" id="email" name="email"
                           value="{{ old('email') }}" required autofocus
                           placeholder="nama@email.com" style="border-radius:0 10px 10px 0;">
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label" for="password">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                    <input type="password" class="form-control" id="password" name="password"
                           required placeholder="Password" style="border-radius:0 10px 10px 0;">
                    <button type="button" class="btn btn-outline-secondary" style="border-radius:0 10px 10px 0;border:1.5px solid #dce8e1;" onclick="togglePwd()">
                        <i class="bi bi-eye" id="eyeIcon"></i>
                    </button>
                </div>
            </div>
            <div class="mb-3 d-flex align-items-center">
                <input class="form-check-input me-2" type="checkbox" name="remember" id="remember">
                <label class="form-check-label" for="remember" style="font-size:.83rem;">Ingat saya</label>
            </div>
            <button type="submit" class="btn-login">
                <i class="bi bi-box-arrow-in-right me-2"></i>Masuk
            </button>
        </form>

        <div class="mt-3 demo-accounts">
            <div class="fw-600 mb-1" style="font-weight:600;color:#1a2e24;">Akun Demo:</div>
            <table>
                <tr><td class="text-muted">Admin</td><td>admin@example.com</td><td class="text-muted">/ password</td></tr>
                <tr><td class="text-muted">Petugas</td><td>petugas@example.com</td><td class="text-muted">/ password</td></tr>
                <tr><td class="text-muted">Petani</td><td>petani@example.com</td><td class="text-muted">/ password</td></tr>
                <tr><td class="text-muted">Pimpinan</td><td>pimpinan@example.com</td><td class="text-muted">/ password</td></tr>
            </table>
        </div>
    </div>
    <div class="login-footer">
        Universitas Malikussaleh · Capstone Project 2025
    </div>
</div>
<script>
function togglePwd() {
    const p = document.getElementById('password');
    const i = document.getElementById('eyeIcon');
    if (p.type === 'password') { p.type = 'text'; i.className = 'bi bi-eye-slash'; }
    else { p.type = 'password'; i.className = 'bi bi-eye'; }
}
</script>
</body>
</html>
