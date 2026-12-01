<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>403 — Akses Ditolak | SIPMAHA Padi</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
<style>
* { font-family: 'Inter', sans-serif; margin: 0; padding: 0; box-sizing: border-box; }
body { min-height: 100vh; background: linear-gradient(135deg, #0f3d22, #1a6b3a); display: flex; align-items: center; justify-content: center; }
.box { background: #fff; border-radius: 20px; padding: 3rem; text-align: center; max-width: 440px; box-shadow: 0 20px 60px rgba(0,0,0,.3); }
.icon { font-size: 5rem; margin-bottom: 1rem; }
h1 { font-size: 4rem; font-weight: 700; color: #c0392b; margin: 0; }
h2 { font-size: 1.3rem; color: #1a2e24; margin: .5rem 0 1rem; }
p { color: #5a7262; font-size: .9rem; margin-bottom: 1.5rem; }
.btn { display: inline-block; padding: .7rem 1.5rem; background: linear-gradient(135deg,#1a6b3a,#2e8b57); color: #fff; border-radius: 10px; text-decoration: none; font-weight: 600; font-size: .9rem; }
</style>
</head>
<body>
<div class="box">
    <div class="icon">🚫</div>
    <h1>403</h1>
    <h2>Akses Ditolak</h2>
    <p>Anda tidak memiliki izin untuk mengakses halaman ini. Pastikan Anda login dengan akun yang sesuai.</p>
    <a href="{{ url()->previous() != url()->current() ? url()->previous() : route('dashboard') }}" class="btn">← Kembali</a>
</div>
</body>
</html>
