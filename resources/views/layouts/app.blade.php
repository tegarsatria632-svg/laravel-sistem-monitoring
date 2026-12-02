<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') | OverhaulOps CMMS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fira+Code:wght@400;500;600;700&family=Fira+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script>
        (function () {
            try {
                var saved = localStorage.getItem('cmms-theme');
                if (saved === 'dark') {
                    document.documentElement.classList.add('dark');
                }
            } catch (e) {}
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen antialiased">
@php
    $user = auth()->user();
    $pendingApprovalsCount = $user && $user->isManajer()
        ? \App\Models\OverhaulProject::where('status', 'pending_approval')->count()
        : 0;
    $pendingVerificationsCount = $user && $user->isAdmin()
        ? \App\Models\WorkOrder::where('status', 'waiting_verification')->count()
        : 0;

    $navLink = function (bool $active): string {
        return $active
            ? 'flex items-center justify-between gap-2 min-h-[44px] px-3 py-2 rounded-[6px] text-sm font-semibold text-white bg-[#1E2530] border-l-2 border-[#EA580C] transition-colors duration-150'
            : 'flex items-center justify-between gap-2 min-h-[44px] px-3 py-2 rounded-[6px] text-sm font-medium text-[#CBD5E1] hover:bg-[#1E2530] hover:text-white border-l-2 border-transparent transition-colors duration-150';
    };
@endphp

<a href="#main-content" class="skip-link">Lewati ke konten utama</a>

<div class="min-h-screen flex">
    <!-- Mobile backdrop -->
    <div id="sidebar-backdrop" onclick="closeSidebar()" class="fixed inset-0 bg-black/60 z-30 hidden lg:hidden" aria-hidden="true"></div>

    <!-- Architectural Graphite Navigation Rail -->
    <aside id="sidebar" aria-label="Navigasi utama" class="fixed lg:sticky lg:top-0 lg:h-screen inset-y-0 left-0 z-40 w-68 flex flex-col transform -translate-x-full lg:translate-x-0 transition-transform duration-200 shrink-0" style="background-color: var(--rail-bg); color: var(--rail-ink); border-right: 1px solid var(--rail-border);">
        <!-- Brand -->
        <div class="h-16 px-4 flex items-center justify-between" style="border-bottom: 1px solid var(--rail-border);">
            <a href="{{ route($user->homeRoute()) }}" class="flex items-center gap-3 min-h-[44px]">
                <div class="w-9 h-9 rounded-[6px] flex items-center justify-center shrink-0" style="background-color: var(--accent);">
                    <svg class="w-5 h-5 text-white" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </div>
                <div class="min-w-0">
                    <div class="font-bold text-white tracking-tight leading-none text-[15px]">OverhaulOps</div>
                    <div class="text-[11px] mt-1 font-mono" style="color: var(--rail-muted);">CMMS Maintenance</div>
                </div>
            </a>
            <button type="button" onclick="closeSidebar()" aria-label="Tutup menu navigasi" class="lg:hidden min-w-[44px] min-h-[44px] inline-flex items-center justify-center rounded-[6px] text-[#CBD5E1] hover:text-white hover:bg-[#1E2530]">
                <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <!-- Role Strip -->
        <div class="px-4 py-3" style="border-bottom: 1px solid var(--rail-border); background-color: var(--rail-bg-deep);">
            <div class="text-[11px] font-semibold uppercase tracking-wide" style="color: var(--rail-muted);">Peran Aktif</div>
            <div class="mt-1 flex items-center gap-2">
                <span class="inline-block h-2 w-2 rounded-[2px] {{ $user->isAdmin() ? 'bg-[#EA580C]' : ($user->isManajer() ? 'bg-amber-400' : 'bg-emerald-400') }}" aria-hidden="true"></span>
                <span class="text-xs font-semibold text-white">{{ $user->roleLabel() }}</span>
            </div>
        </div>

        <!-- Navigation Menu -->
        <nav aria-label="Menu modul" class="flex-1 overflow-y-auto px-3 py-4 space-y-5">
            @if($user->isAdmin() || $user->isManajer())
                <div>
                    <div class="px-3 mb-1.5 text-[11px] font-semibold uppercase tracking-wide" style="color: var(--rail-muted);">Monitoring</div>
                    <a href="{{ route('dashboard') }}" class="{{ $navLink(request()->routeIs('dashboard')) }}" @if(request()->routeIs('dashboard')) aria-current="page" @endif>
                        <span class="flex items-center gap-2.5 min-w-0">
                            <svg class="w-4 h-4 shrink-0" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                            <span class="truncate">Dashboard Status Mesin</span>
                        </span>
                    </a>
                </div>
            @endif

            @if($user->isAdmin())
                <div>
                    <div class="px-3 mb-1.5 text-[11px] font-semibold uppercase tracking-wide" style="color: var(--rail-muted);">Data Master</div>
                    <div class="space-y-1">
                        <a href="{{ route('master.machines.index') }}" class="{{ $navLink(request()->routeIs('master.machines.*')) }}" @if(request()->routeIs('master.machines.*')) aria-current="page" @endif>
                            <span class="flex items-center gap-2.5 min-w-0">
                                <svg class="w-4 h-4 shrink-0" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                                <span class="truncate">Mesin &amp; Komponen</span>
                            </span>
                        </a>
                        <a href="{{ route('master.spareparts.index') }}" class="{{ $navLink(request()->routeIs('master.spareparts.*')) }}" @if(request()->routeIs('master.spareparts.*')) aria-current="page" @endif>
                            <span class="flex items-center gap-2.5 min-w-0">
                                <svg class="w-4 h-4 shrink-0" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                                <span class="truncate">Stok Sparepart</span>
                            </span>
                        </a>
                    </div>
                </div>

                <div>
                    <div class="px-3 mb-1.5 text-[11px] font-semibold uppercase tracking-wide" style="color: var(--rail-muted);">Perencanaan &amp; Eksekusi</div>
                    <div class="space-y-1">
                        <a href="{{ route('preventive.index') }}" class="{{ $navLink(request()->routeIs('preventive.*')) }}" @if(request()->routeIs('preventive.*')) aria-current="page" @endif>
                            <span class="flex items-center gap-2.5 min-w-0">
                                <svg class="w-4 h-4 shrink-0" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                <span class="truncate">Jadwal Preventive (PM)</span>
                            </span>
                        </a>
                        <a href="{{ route('overhaul.index') }}" class="{{ $navLink(request()->routeIs('overhaul.*')) }}" @if(request()->routeIs('overhaul.*')) aria-current="page" @endif>
                            <span class="flex items-center gap-2.5 min-w-0">
                                <svg class="w-4 h-4 shrink-0" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                                <span class="truncate">Proyek Overhaul</span>
                            </span>
                        </a>
                        <a href="{{ route('work-orders.index') }}" class="{{ $navLink(request()->routeIs('work-orders.*')) }}" @if(request()->routeIs('work-orders.*')) aria-current="page" @endif>
                            <span class="flex items-center gap-2.5 min-w-0">
                                <svg class="w-4 h-4 shrink-0" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                <span class="truncate">Work Order (WO)</span>
                            </span>
                        </a>
                        <a href="{{ route('verifications.index') }}" class="{{ $navLink(request()->routeIs('verifications.*')) }}" @if(request()->routeIs('verifications.*')) aria-current="page" @endif>
                            <span class="flex items-center gap-2.5 min-w-0">
                                <svg class="w-4 h-4 shrink-0" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <span class="truncate">Verifikasi Closing WO</span>
                            </span>
                            @if($pendingVerificationsCount > 0)
                                <span class="px-2 py-0.5 text-xs font-mono font-bold rounded-[4px] bg-amber-500 text-[#11161C]">{{ $pendingVerificationsCount }}</span>
                            @endif
                        </a>
                    </div>
                </div>
            @endif

            @if($user->isManajer())
                <div>
                    <div class="px-3 mb-1.5 text-[11px] font-semibold uppercase tracking-wide" style="color: var(--rail-muted);">Otorisasi Proyek</div>
                    <a href="{{ route('approvals.index') }}" class="{{ $navLink(request()->routeIs('approvals.*')) }}" @if(request()->routeIs('approvals.*')) aria-current="page" @endif>
                        <span class="flex items-center gap-2.5 min-w-0">
                            <svg class="w-4 h-4 shrink-0" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/></svg>
                            <span class="truncate">Approval Overhaul</span>
                        </span>
                        @if($pendingApprovalsCount > 0)
                            <span class="px-2 py-0.5 text-xs font-mono font-bold rounded-[4px] bg-amber-500 text-[#11161C]">{{ $pendingApprovalsCount }}</span>
                        @endif
                    </a>
                </div>
            @endif

            @if($user->isAdmin() || $user->isManajer())
                <div>
                    <div class="px-3 mb-1.5 text-[11px] font-semibold uppercase tracking-wide" style="color: var(--rail-muted);">Pelaporan</div>
                    <a href="{{ route('reports.index') }}" class="{{ $navLink(request()->routeIs('reports.*')) }}" @if(request()->routeIs('reports.*')) aria-current="page" @endif>
                        <span class="flex items-center gap-2.5 min-w-0">
                            <svg class="w-4 h-4 shrink-0" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            <span class="truncate">Laporan PDF / Excel</span>
                        </span>
                    </a>
                </div>
            @endif

            @if($user->isTeknisi())
                <div>
                    <div class="px-3 mb-1.5 text-[11px] font-semibold uppercase tracking-wide" style="color: var(--rail-muted);">Tugas Lapangan</div>
                    <div class="space-y-1">
                        <a href="{{ route('technician.work-orders.index') }}" class="{{ $navLink(request()->routeIs('technician.work-orders.*')) }}" @if(request()->routeIs('technician.work-orders.*')) aria-current="page" @endif>
                            <span class="flex items-center gap-2.5 min-w-0">
                                <svg class="w-4 h-4 shrink-0" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                                <span class="truncate">Jadwal &amp; Work Order</span>
                            </span>
                        </a>
                        <a href="{{ route('technician.spareparts.index') }}" class="{{ $navLink(request()->routeIs('technician.spareparts.*')) }}" @if(request()->routeIs('technician.spareparts.*')) aria-current="page" @endif>
                            <span class="flex items-center gap-2.5 min-w-0">
                                <svg class="w-4 h-4 shrink-0" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <span class="truncate">Catat Sparepart &amp; Biaya</span>
                            </span>
                        </a>
                    </div>
                </div>
            @endif
        </nav>

        <!-- Profile Footer -->
        <div class="p-3.5" style="border-top: 1px solid var(--rail-border); background-color: var(--rail-bg-deep);">
            <div class="flex items-center justify-between gap-2">
                <div class="min-w-0">
                    <div class="text-sm font-semibold text-white truncate">{{ $user->name }}</div>
                    <div class="text-xs font-mono truncate" style="color: var(--rail-muted);">{{ $user->employee_code ?? $user->email }}</div>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" aria-label="Keluar dari sistem" title="Keluar" class="min-w-[44px] min-h-[44px] inline-flex items-center justify-center rounded-[6px] text-[#CBD5E1] hover:text-rose-300 hover:bg-[#1E2530] transition-colors">
                        <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- Main Workspace -->
    <div class="flex-1 flex flex-col min-w-0">
        <!-- Compact Sticky Header -->
        <header class="sticky top-0 z-20 px-4 sm:px-6 lg:px-8 py-3 flex flex-wrap items-center justify-between gap-3" style="background-color: var(--surface-panel); border-bottom: 1px solid var(--border-default);">
            <div class="flex items-center gap-3 min-w-0 flex-1">
                <button type="button" id="menu-toggle" onclick="openSidebar()" aria-label="Buka menu navigasi" aria-expanded="false" aria-controls="sidebar"
                    class="lg:hidden inline-flex items-center gap-1.5 min-h-[44px] px-3 rounded-[6px] text-xs font-semibold shrink-0"
                    style="background-color: var(--surface-subtle); color: var(--ink-primary); border: 1px solid var(--border-default);">
                    <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    <span>Menu</span>
                </button>
                <div class="min-w-0">
                    <h1 class="text-base sm:text-lg font-bold leading-tight truncate cmms-text-primary">@yield('header', 'Dashboard')</h1>
                    @hasSection('subheader')
                        <p class="text-xs mt-0.5 truncate cmms-text-muted">@yield('subheader')</p>
                    @endif
                </div>
            </div>

            <div class="flex items-center flex-wrap gap-2 shrink-0">
                @yield('header-actions')

                <button type="button" id="theme-toggle" onclick="toggleTheme()" aria-label="Ubah mode tampilan terang atau gelap" aria-pressed="false"
                    class="cmms-btn cmms-btn-secondary !px-3" title="Ganti Light / Dark mode">
                    <svg id="icon-sun" class="w-4 h-4 hidden" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707m12.728 0l-.707-.707M6.343 6.343l-.707-.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                    <svg id="icon-moon" class="w-4 h-4" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                    </svg>
                    <span id="theme-label" class="hidden sm:inline text-xs">Gelap</span>
                </button>

                <span class="hidden xl:inline-flex items-center px-2.5 py-1.5 rounded-[4px] text-xs font-mono font-medium" style="background-color: var(--surface-subtle); color: var(--ink-secondary); border: 1px solid var(--border-default);">
                    {{ now()->translatedFormat('d M Y') }}
                </span>
            </div>
        </header>

        <!-- Page Body -->
        <main id="main-content" class="flex-1 px-4 py-5 sm:px-6 lg:px-8 lg:py-7 max-w-7xl w-full mx-auto">
            @if(session('success'))
                <div role="status" class="mb-5 cmms-alert cmms-alert--ok">
                    <svg class="w-5 h-5 shrink-0 mt-0.5" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <div>{{ session('success') }}</div>
                </div>
            @endif

            @if(session('warning'))
                <div role="status" class="mb-5 cmms-alert cmms-alert--warn">
                    <svg class="w-5 h-5 shrink-0 mt-0.5" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    <div>{{ session('warning') }}</div>
                </div>
            @endif

            @if($errors->any())
                <div role="alert" class="mb-5 cmms-alert cmms-alert--danger">
                    <svg class="w-5 h-5 shrink-0 mt-0.5" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <div>
                        <div class="font-semibold mb-1">Mohon periksa kembali isian berikut:</div>
                        <ul class="list-disc list-inside space-y-0.5">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

<script>
    function openSidebar() {
        const sidebar = document.getElementById('sidebar');
        const backdrop = document.getElementById('sidebar-backdrop');
        const toggle = document.getElementById('menu-toggle');
        sidebar.classList.remove('-translate-x-full');
        backdrop.classList.remove('hidden');
        if (toggle) toggle.setAttribute('aria-expanded', 'true');
    }

    function closeSidebar() {
        const sidebar = document.getElementById('sidebar');
        const backdrop = document.getElementById('sidebar-backdrop');
        const toggle = document.getElementById('menu-toggle');
        sidebar.classList.add('-translate-x-full');
        backdrop.classList.add('hidden');
        if (toggle) toggle.setAttribute('aria-expanded', 'false');
    }

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            const sidebar = document.getElementById('sidebar');
            if (sidebar && !sidebar.classList.contains('-translate-x-full') && window.innerWidth < 1024) {
                closeSidebar();
                const toggle = document.getElementById('menu-toggle');
                if (toggle) toggle.focus();
            }
        }
    });

    function syncThemeButton() {
        const isDark = document.documentElement.classList.contains('dark');
        const btn = document.getElementById('theme-toggle');
        const sun = document.getElementById('icon-sun');
        const moon = document.getElementById('icon-moon');
        const label = document.getElementById('theme-label');
        if (!btn) return;
        btn.setAttribute('aria-pressed', isDark ? 'true' : 'false');
        if (sun) sun.classList.toggle('hidden', !isDark);
        if (moon) moon.classList.toggle('hidden', isDark);
        if (label) label.textContent = isDark ? 'Terang' : 'Gelap';
    }

    function toggleTheme() {
        const isDark = document.documentElement.classList.toggle('dark');
        try {
            localStorage.setItem('cmms-theme', isDark ? 'dark' : 'light');
        } catch (e) {}
        syncThemeButton();
        window.dispatchEvent(new CustomEvent('cmms:theme-change', { detail: { dark: isDark } }));
    }

    document.addEventListener('DOMContentLoaded', function () {
        syncThemeButton();

        document.querySelectorAll('form[method="POST"], form[method="post"]').forEach(function (form) {
            form.addEventListener('submit', function () {
                const submitBtn = form.querySelector('button[type="submit"]');
                if (submitBtn && !submitBtn.disabled && submitBtn.dataset.loadingText !== 'off') {
                    submitBtn.dataset.originalText = submitBtn.textContent.trim();
                    submitBtn.textContent = 'Memproses...';
                    submitBtn.disabled = true;
                }
            });
        });
    });
</script>
@stack('scripts')
</body>
</html>
