<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | OverhaulOps CMMS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fira+Code:wght@400;500;600;700&family=Fira+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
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
<body class="min-h-screen flex flex-col justify-center p-4 sm:p-6">
<div class="w-full max-w-5xl mx-auto">
    <!-- Top utility bar -->
    <div class="flex items-center justify-between mb-4">
        <div class="flex items-center gap-2.5">
            <div class="w-8 h-8 rounded-[6px] flex items-center justify-center" style="background-color: var(--accent);">
                <svg class="w-4 h-4 text-white" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
            </div>
            <span class="font-bold text-sm cmms-text-primary">OverhaulOps CMMS</span>
        </div>
        <button type="button" id="theme-toggle" onclick="toggleTheme()" aria-label="Ubah mode tampilan terang atau gelap" aria-pressed="false" class="cmms-btn cmms-btn-secondary !px-3">
            <svg id="icon-sun" class="w-4 h-4 hidden" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707m12.728 0l-.707-.707M6.343 6.343l-.707-.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
            </svg>
            <svg id="icon-moon" class="w-4 h-4" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
            </svg>
            <span id="theme-label" class="text-xs">Mode Gelap</span>
        </button>
    </div>

    <main class="grid lg:grid-cols-12 rounded-[8px] overflow-hidden" style="border: 1px solid var(--border-default);">
        <!-- Left Technical Specification & Demo Role Selector -->
        <section class="lg:col-span-6 p-6 sm:p-9 flex flex-col justify-between" style="background-color: var(--rail-bg); color: var(--rail-ink);">
            <div>
                <h1 class="text-2xl sm:text-[26px] font-bold text-white leading-snug tracking-tight">
                    Sistem Monitoring Pemeliharaan Mesin &amp; Proyek Overhaul Terjadwal
                </h1>
                <p class="mt-3 text-sm leading-relaxed" style="color: var(--rail-muted);">
                    Kelola jadwal Preventive Maintenance, pengajuan dan approval Proyek Overhaul, pembaruan progres tahapan beserta foto bukti dan checklist inspeksi, pemakaian sparepart, hingga laporan PDF dan Excel.
                </p>
            </div>

            <div class="mt-7 pt-6 space-y-2.5" style="border-top: 1px solid var(--rail-border);">
                <div class="text-xs font-semibold uppercase tracking-wide" style="color: var(--rail-muted);">Akun Demo Operasional (Klik untuk mengisi form)</div>

                <button type="button" data-demo-email="admin@overhaulops.test" onclick="fillDemo('admin@overhaulops.test', 'password', this)"
                    class="demo-role-btn w-full text-left p-3.5 rounded-[6px] min-h-[44px] transition-colors border"
                    style="background-color: var(--rail-bg-deep); border-color: var(--rail-border);">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-sm font-semibold text-white">Admin / Planner Maintenance</span>
                        <span class="text-[11px] font-mono px-2 py-0.5 rounded-[4px] bg-[#2C1810] text-[#FB923C] border border-[#9A3412]">admin</span>
                    </div>
                    <div class="text-xs mt-1 leading-relaxed" style="color: var(--rail-muted);">Master mesin &amp; sparepart, jadwal PM, proyek overhaul, verifikasi closing WO, dan laporan.</div>
                </button>

                <button type="button" data-demo-email="manajer@overhaulops.test" onclick="fillDemo('manajer@overhaulops.test', 'password', this)"
                    class="demo-role-btn w-full text-left p-3.5 rounded-[6px] min-h-[44px] transition-colors border"
                    style="background-color: var(--rail-bg-deep); border-color: var(--rail-border);">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-sm font-semibold text-white">Manajer Operasional</span>
                        <span class="text-[11px] font-mono px-2 py-0.5 rounded-[4px] bg-[#451A03] text-[#FCD34D] border border-[#78350F]">manajer</span>
                    </div>
                    <div class="text-xs mt-1 leading-relaxed" style="color: var(--rail-muted);">Pantau status kesiapan mesin, approval rencana dan RAB overhaul, serta cetak laporan.</div>
                </button>

                <button type="button" data-demo-email="teknisi@overhaulops.test" onclick="fillDemo('teknisi@overhaulops.test', 'password', this)"
                    class="demo-role-btn w-full text-left p-3.5 rounded-[6px] min-h-[44px] transition-colors border"
                    style="background-color: var(--rail-bg-deep); border-color: var(--rail-border);">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-sm font-semibold text-white">Teknisi / Mekanik</span>
                        <span class="text-[11px] font-mono px-2 py-0.5 rounded-[4px] bg-[#064E3B] text-[#6EE7B7] border border-[#065F46]">teknisi</span>
                    </div>
                    <div class="text-xs mt-1 leading-relaxed" style="color: var(--rail-muted);">Daftar WO aktif, update progres tahapan + foto bukti, temuan insidental, dan pemakaian sparepart.</div>
                </button>
            </div>
        </section>

        <!-- Right Login Form -->
        <section class="lg:col-span-6 p-6 sm:p-9 flex flex-col justify-center" style="background-color: var(--surface-panel);">
            <div class="mb-6">
                <h2 class="text-xl font-bold cmms-text-primary">Masuk ke Workspace Operasional</h2>
                <p class="text-sm cmms-text-muted mt-1">Gunakan akun sesuai peran kerja Anda di lapangan atau perencanaan.</p>
            </div>

            @if(session('success'))
                <div role="status" class="mb-4 cmms-alert cmms-alert--ok">
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div role="alert" class="mb-4 cmms-alert cmms-alert--danger">
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <form id="login-form" method="POST" action="{{ route('login.attempt') }}" class="space-y-4">
                @csrf
                <div>
                    <label for="email" class="cmms-label">Alamat Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email', 'admin@overhaulops.test') }}" required autofocus
                        class="cmms-input"
                        placeholder="nama@overhaulops.test">
                </div>

                <div>
                    <label for="password" class="cmms-label">Kata Sandi</label>
                    <input id="password" type="password" name="password" value="password" required
                        class="cmms-input"
                        placeholder="Masukkan kata sandi">
                </div>

                <div class="flex flex-wrap items-center justify-between gap-2 text-sm pt-1">
                    <label for="remember" class="inline-flex items-center gap-2 cmms-text-secondary">
                        <input id="remember" type="checkbox" name="remember" class="w-4 h-4 rounded-[4px] accent-[#C2410C]">
                        <span>Ingat sesi saya</span>
                    </label>
                    <span class="text-xs cmms-text-muted">Sandi demo: <code class="cmms-mono-code">password</code></span>
                </div>

                <button type="submit" id="login-submit" class="cmms-btn cmms-btn-primary w-full !min-h-[44px] text-sm mt-2">
                    Masuk ke Sistem
                </button>
            </form>

            <footer class="mt-8 pt-4 text-xs cmms-text-muted flex items-center justify-between" style="border-top: 1px solid var(--border-subtle);">
                <span>OverhaulOps CMMS</span>
                <span class="font-mono">RBAC Aktif</span>
            </footer>
        </section>
    </main>
</div>

<script>
    function highlightDemoButton(email) {
        document.querySelectorAll('.demo-role-btn').forEach(function (btn) {
            const active = btn.dataset.demoEmail === email;
            btn.style.borderColor = active ? '#EA580C' : 'var(--rail-border)';
            btn.style.backgroundColor = active ? '#1E2530' : 'var(--rail-bg-deep)';
        });
    }

    function fillDemo(email, password) {
        document.getElementById('email').value = email;
        document.getElementById('password').value = password;
        highlightDemoButton(email);
    }

    function syncThemeButton() {
        const isDark = document.documentElement.classList.contains('dark');
        const btn = document.getElementById('theme-toggle');
        document.getElementById('icon-sun').classList.toggle('hidden', !isDark);
        document.getElementById('icon-moon').classList.toggle('hidden', isDark);
        document.getElementById('theme-label').textContent = isDark ? 'Mode Terang' : 'Mode Gelap';
        btn.setAttribute('aria-pressed', isDark ? 'true' : 'false');
    }

    function toggleTheme() {
        const isDark = document.documentElement.classList.toggle('dark');
        try { localStorage.setItem('cmms-theme', isDark ? 'dark' : 'light'); } catch (e) {}
        syncThemeButton();
    }

    document.addEventListener('DOMContentLoaded', function () {
        syncThemeButton();
        highlightDemoButton(document.getElementById('email').value);
        document.getElementById('login-form').addEventListener('submit', function () {
            const btn = document.getElementById('login-submit');
            btn.textContent = 'Memverifikasi...';
            btn.disabled = true;
        });
    });
</script>
</body>
</html>
