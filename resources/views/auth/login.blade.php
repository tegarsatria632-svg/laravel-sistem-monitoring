<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Sistem Monitoring Maintenance & Proyek Overhaul</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-950 text-slate-100 flex items-center justify-center p-4">
<div class="w-full max-w-5xl grid lg:grid-cols-12 bg-slate-900 rounded-2xl overflow-hidden shadow-2xl border border-slate-800">
    <!-- Left Branding Panel -->
    <div class="lg:col-span-6 p-8 sm:p-10 bg-gradient-to-br from-slate-900 via-blue-950 to-slate-900 flex flex-col justify-between border-b lg:border-b-0 lg:border-r border-slate-800">
        <div>
            <div class="inline-flex items-center gap-2.5 px-3 py-1.5 rounded-full bg-blue-500/15 border border-blue-400/30 text-blue-300 text-xs font-semibold">
                <span class="w-2 h-2 rounded-full bg-blue-400 animate-pulse"></span>
                Laravel CMMS • Role-Based Access Control
            </div>
            <h1 class="mt-5 text-2xl sm:text-3xl font-extrabold text-white leading-tight">
                Sistem Monitoring Pemeliharaan Mesin &amp; Proyek Overhaul Terjadwal
            </h1>
            <p class="mt-3 text-sm text-slate-300 leading-relaxed">
                Platform terintegrasi untuk penjadwalan Preventive Maintenance, perencanaan &amp; approval Proyek Overhaul, pelacakan progres tahapan lengkap dengan bukti foto &amp; checklist inspeksi, pencatatan sparepart, hingga laporan PDF/Excel.
            </p>
        </div>

        <div class="mt-8 space-y-3">
            <div class="text-xs font-semibold uppercase tracking-wider text-slate-400">Pilih Akun Demo (Klik untuk mengisi otomatis)</div>

            <button type="button" onclick="fillDemo('admin@overhaulops.test', 'password')"
                class="w-full text-left p-3.5 rounded-xl bg-slate-800/70 hover:bg-slate-800 border border-slate-700/80 hover:border-blue-500/60 transition cursor-pointer group">
                <div class="flex items-center justify-between">
                    <span class="text-sm font-bold text-white group-hover:text-blue-300">Admin / Planner Maintenance</span>
                    <span class="text-[11px] font-mono px-2 py-0.5 rounded bg-blue-500/20 text-blue-300">admin</span>
                </div>
                <div class="text-xs text-slate-400 mt-1">Master Mesin &amp; Sparepart • Jadwal PM • Buat Overhaul &amp; Alokasi Teknisi • Verifikasi Closing WO • Dashboard &amp; Laporan</div>
            </button>

            <button type="button" onclick="fillDemo('manajer@overhaulops.test', 'password')"
                class="w-full text-left p-3.5 rounded-xl bg-slate-800/70 hover:bg-slate-800 border border-slate-700/80 hover:border-amber-500/60 transition cursor-pointer group">
                <div class="flex items-center justify-between">
                    <span class="text-sm font-bold text-white group-hover:text-amber-300">Manajer Operasional</span>
                    <span class="text-[11px] font-mono px-2 py-0.5 rounded bg-amber-500/20 text-amber-300">manajer</span>
                </div>
                <div class="text-xs text-slate-400 mt-1">Pantau Dashboard Status Mesin &amp; Progres • Approval Rencana &amp; Estimasi Overhaul • Cetak Laporan PDF/Excel</div>
            </button>

            <button type="button" onclick="fillDemo('teknisi@overhaulops.test', 'password')"
                class="w-full text-left p-3.5 rounded-xl bg-slate-800/70 hover:bg-slate-800 border border-slate-700/80 hover:border-emerald-500/60 transition cursor-pointer group">
                <div class="flex items-center justify-between">
                    <span class="text-sm font-bold text-white group-hover:text-emerald-300">Teknisi / Mekanik</span>
                    <span class="text-[11px] font-mono px-2 py-0.5 rounded bg-emerald-500/20 text-emerald-300">teknisi</span>
                </div>
                <div class="text-xs text-slate-400 mt-1">Lihat Jadwal &amp; WO • Update Progres + Foto Bukti &amp; Checklist • Lapor Temuan Insidental • Catat Sparepart &amp; Biaya</div>
            </button>
        </div>
    </div>

    <!-- Right Login Form -->
    <div class="lg:col-span-6 p-8 sm:p-10 bg-white text-slate-800 flex flex-col justify-center">
        <div class="mb-6">
            <h2 class="text-2xl font-bold text-slate-900">Login &amp; Autentikasi Role</h2>
            <p class="text-sm text-slate-500 mt-1">Masuk menggunakan akun sesuai peran operasional Anda.</p>
        </div>

        @if(session('success'))
            <div class="mb-4 p-3.5 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-4 p-3.5 rounded-lg bg-rose-50 border border-rose-200 text-rose-700 text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.attempt') }}" class="space-y-5">
            @csrf
            <div>
                <label for="email" class="block text-sm font-semibold text-slate-700 mb-1.5">Alamat Email</label>
                <input id="email" type="email" name="email" value="{{ old('email', 'admin@overhaulops.test') }}" required autofocus
                    class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-none text-sm"
                    placeholder="nama@overhaulops.test">
            </div>

            <div>
                <label for="password" class="block text-sm font-semibold text-slate-700 mb-1.5">Kata Sandi</label>
                <input id="password" type="password" name="password" value="password" required
                    class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-none text-sm"
                    placeholder="••••••••">
            </div>

            <div class="flex items-center justify-between text-sm">
                <label class="inline-flex items-center gap-2 text-slate-600 cursor-pointer">
                    <input type="checkbox" name="remember" class="rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                    <span>Ingat sesi saya</span>
                </label>
                <span class="text-xs text-slate-400">Password demo: <code class="font-mono text-slate-600">password</code></span>
            </div>

            <button type="submit"
                class="w-full py-3 px-4 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-semibold text-sm shadow-lg shadow-blue-600/25 transition cursor-pointer">
                Masuk ke Sistem
            </button>
        </form>

        <div class="mt-8 pt-6 border-t border-slate-100 text-xs text-slate-400 flex items-center justify-between">
            <span>OverhaulOps CMMS v1.0</span>
            <span>Laravel 12 • RBAC Active</span>
        </div>
    </div>
</div>

<script>
    function fillDemo(email, password) {
        document.getElementById('email').value = email;
        document.getElementById('password').value = password;
    }
</script>
</body>
</html>
