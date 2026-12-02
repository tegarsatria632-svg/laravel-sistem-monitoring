<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 Akses Ditolak | OverhaulOps CMMS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fira+Code:wght@400;600;700&family=Fira+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script>
        (function () {
            try {
                if (localStorage.getItem('cmms-theme') === 'dark') {
                    document.documentElement.classList.add('dark');
                }
            } catch (e) {}
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex items-center justify-center p-4">
<main class="max-w-md w-full cmms-panel p-8 text-center">
    <div class="w-14 h-14 mx-auto rounded-[6px] flex items-center justify-center font-mono font-bold text-xl" style="background-color: var(--status-danger-bg); color: var(--status-danger-fg); border: 1px solid var(--status-danger-border);">403</div>
    <h1 class="mt-4 text-xl font-bold cmms-text-primary">Akses Tidak Diizinkan</h1>
    <p class="mt-2 text-sm cmms-text-secondary">{{ $exception->getMessage() ?: 'Peran akun Anda tidak memiliki hak akses ke halaman ini.' }}</p>
    <div class="mt-6 flex justify-center">
        @auth
            <a href="{{ route(auth()->user()->homeRoute()) }}" class="cmms-btn cmms-btn-primary">Kembali ke Beranda Saya</a>
        @else
            <a href="{{ route('login') }}" class="cmms-btn cmms-btn-primary">Ke Halaman Login</a>
        @endauth
    </div>
</main>
</body>
</html>
