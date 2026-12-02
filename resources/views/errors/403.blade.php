<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 Akses Ditolak — OverhaulOps CMMS</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 flex items-center justify-center p-4">
<div class="max-w-md w-full bg-white rounded-2xl border border-slate-200 p-8 text-center shadow-lg">
    <div class="w-14 h-14 mx-auto rounded-2xl bg-rose-100 text-rose-600 flex items-center justify-center font-extrabold text-xl">403</div>
    <h1 class="mt-4 text-xl font-bold text-slate-900">Akses Tidak Diizinkan</h1>
    <p class="mt-2 text-sm text-slate-600">{{ $exception->getMessage() ?: 'Role Anda tidak memiliki hak akses ke halaman ini.' }}</p>
    <div class="mt-6 flex justify-center gap-3">
        @auth
            <a href="{{ route(auth()->user()->homeRoute()) }}" class="px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold">Kembali ke Beranda Saya</a>
        @else
            <a href="{{ route('login') }}" class="px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold">Halaman Login</a>
        @endauth
    </div>
</div>
</body>
</html>
