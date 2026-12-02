@extends('layouts.app')

@section('title', 'Dashboard Status Mesin & Progres Overhaul')
@section('header', 'Dashboard Status Mesin & Progres Overhaul')
@section('subheader', 'Kesiapan aset mesin, jadwal preventive, progres proyek overhaul, dan realisasi biaya')

@section('header-actions')
    @if(auth()->user()->isAdmin())
        <a href="{{ route('overhaul.create') }}" class="cmms-btn cmms-btn-primary">
            + Proyek Overhaul
        </a>
    @endif
    @if(auth()->user()->isManajer() && $workOrderStats['pending_approval'] > 0)
        <a href="{{ route('approvals.index') }}" class="cmms-btn cmms-btn-warn">
            Tinjau {{ $workOrderStats['pending_approval'] }} Approval
        </a>
    @endif
    <a href="{{ route('reports.index') }}" class="cmms-btn cmms-btn-secondary">
        Laporan PDF / Excel
    </a>
@endsection

@section('content')
@php
    $totalMachines = max($machines->count(), 1);
    $pctOperational = round(($machineStatusCounts['operational'] / $totalMachines) * 100, 1);
    $pctMaintenance = round(($machineStatusCounts['maintenance'] / $totalMachines) * 100, 1);
    $pctOverhaul = round(($machineStatusCounts['overhaul'] / $totalMachines) * 100, 1);
    $pctBreakdown = round(($machineStatusCounts['breakdown'] / $totalMachines) * 100, 1);
    $pctStandby = max(0, 100 - ($pctOperational + $pctMaintenance + $pctOverhaul + $pctBreakdown));
    $budgetRatio = $totalEstimatedBudget > 0 ? min(100, round(($totalActualCost / $totalEstimatedBudget) * 100)) : 0;
    $overdueSchedules = $upcomingSchedules->filter(fn ($s) => $s->isOverdue());
@endphp

<!-- Priority Action Strip (only shown when real operational items need immediate action) -->
@if($machineStatusCounts['breakdown'] > 0 || $overdueSchedules->isNotEmpty() || $workOrderStats['waiting_verification'] > 0 || $workOrderStats['pending_approval'] > 0)
    <section aria-label="Prioritas operasional" class="cmms-panel mb-6 px-4 py-3 flex flex-wrap items-center justify-between gap-3" style="border-left: 3px solid var(--status-danger-solid);">
        <div class="flex flex-wrap items-center gap-x-5 gap-y-2 text-xs">
            <span class="font-bold uppercase tracking-wide cmms-text-primary">Perlu Tindakan Segera:</span>
            @if($machineStatusCounts['breakdown'] > 0)
                <span class="status-badge status-badge--danger">{{ $machineStatusCounts['breakdown'] }} Mesin Breakdown</span>
            @endif
            @if($overdueSchedules->isNotEmpty())
                <span class="status-badge status-badge--warn">{{ $overdueSchedules->count() }} Jadwal PM Terlambat</span>
            @endif
            @if($workOrderStats['pending_approval'] > 0)
                <span class="status-badge status-badge--warn">{{ $workOrderStats['pending_approval'] }} Overhaul Menunggu Approval</span>
            @endif
            @if($workOrderStats['waiting_verification'] > 0)
                <span class="status-badge status-badge--accent">{{ $workOrderStats['waiting_verification'] }} WO Menunggu Verifikasi</span>
            @endif
        </div>
        <div class="flex items-center gap-3 text-xs">
            @if(auth()->user()->isAdmin() && $workOrderStats['waiting_verification'] > 0)
                <a href="{{ route('verifications.index') }}" class="cmms-link">Buka Antrian Verifikasi</a>
            @elseif(auth()->user()->isManajer() && $workOrderStats['pending_approval'] > 0)
                <a href="{{ route('approvals.index') }}" class="cmms-link">Proses Approval</a>
            @endif
        </div>
    </section>
@endif

<!-- Unified Asymmetric Operational Telemetry Strip (replaces 4 identical stat cards) -->
<section aria-label="Ringkasan telemetri operasional" class="cmms-panel mb-6 overflow-hidden">
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-12 divide-y sm:divide-y-0 xl:divide-x cmms-divider-strong">
        <!-- Focal Cell: Fleet Readiness (4 cols) -->
        <div class="xl:col-span-4 p-5 flex flex-col justify-between" style="border-bottom: 1px solid var(--border-subtle);">
            <div class="flex items-start justify-between gap-2">
                <div>
                    <div class="text-xs font-semibold uppercase tracking-wide cmms-text-muted">Kesiapan Armada Mesin</div>
                    <div class="mt-1.5 flex items-baseline gap-2">
                        <span class="text-3xl font-bold cmms-num cmms-text-primary">{{ $machineStatusCounts['operational'] }}/{{ $machines->count() }}</span>
                        <span class="text-xs font-semibold" style="color: var(--status-ok-fg);">unit operasional</span>
                    </div>
                </div>
                <span class="status-badge {{ $machineStatusCounts['breakdown'] > 0 ? 'status-badge--danger' : 'status-badge--ok' }}">
                    {{ $machineStatusCounts['breakdown'] > 0 ? $machineStatusCounts['breakdown'].' Breakdown' : 'Stabil' }}
                </span>
            </div>
            <!-- Proportional Machine Health Strip -->
            <div class="mt-4">
                <div class="w-full h-2 rounded-[2px] overflow-hidden flex gap-px" style="background-color: var(--surface-subtle);" role="img" aria-label="Distribusi status {{ $machines->count() }} mesin: {{ $machineStatusCounts['operational'] }} operasional, {{ $machineStatusCounts['maintenance'] }} maintenance, {{ $machineStatusCounts['overhaul'] }} overhaul, {{ $machineStatusCounts['breakdown'] }} breakdown, {{ $machineStatusCounts['standby'] }} standby">
                    @if($pctOperational > 0)<div style="width: {{ $pctOperational }}%; background-color: #059669;"></div>@endif
                    @if($pctMaintenance > 0)<div style="width: {{ $pctMaintenance }}%; background-color: #D97706;"></div>@endif
                    @if($pctOverhaul > 0)<div style="width: {{ $pctOverhaul }}%; background-color: #C2410C;"></div>@endif
                    @if($pctBreakdown > 0)<div style="width: {{ $pctBreakdown }}%; background-color: #E11D48;"></div>@endif
                    @if($pctStandby > 0)<div style="width: {{ $pctStandby }}%; background-color: #64748B;"></div>@endif
                </div>
                <div class="mt-2 flex flex-wrap gap-x-3 gap-y-1 text-[11px] cmms-text-muted">
                    <span>Overhaul: <strong class="cmms-text-primary cmms-num">{{ $machineStatusCounts['overhaul'] }}</strong></span>
                    <span>Maintenance: <strong class="cmms-text-primary cmms-num">{{ $machineStatusCounts['maintenance'] }}</strong></span>
                    <span>Standby: <strong class="cmms-text-primary cmms-num">{{ $machineStatusCounts['standby'] }}</strong></span>
                </div>
            </div>
        </div>

        <!-- Cell 2: Overhaul Projects (3 cols) -->
        <div class="xl:col-span-3 p-5 flex flex-col justify-between" style="border-bottom: 1px solid var(--border-subtle);">
            <div class="flex items-start justify-between gap-2">
                <span class="text-xs font-semibold uppercase tracking-wide cmms-text-muted">Proyek Overhaul</span>
                @if($workOrderStats['pending_approval'] > 0)
                    <span class="status-badge status-badge--warn">{{ $workOrderStats['pending_approval'] }} Approval</span>
                @endif
            </div>
            <div class="mt-2 text-2xl font-bold cmms-num cmms-text-primary">{{ $overhaulProjects->count() }} <span class="text-xs font-normal cmms-text-muted font-sans">proyek</span></div>
            <div class="mt-2 text-xs cmms-text-muted">
                {{ $overhaulProjects->where('status', 'in_progress')->count() }} berjalan, {{ $overhaulProjects->where('status', 'completed')->count() }} selesai
            </div>
        </div>

        <!-- Cell 3: Work Orders (2 cols) -->
        <div class="xl:col-span-2 p-5 flex flex-col justify-between" style="border-bottom: 1px solid var(--border-subtle);">
            <div class="text-xs font-semibold uppercase tracking-wide cmms-text-muted">Work Order</div>
            <div class="mt-2 text-2xl font-bold cmms-num cmms-text-primary">{{ $workOrderStats['total'] }}</div>
            <div class="mt-2 text-xs cmms-text-muted">
                {{ $workOrderStats['in_progress'] }} aktif, {{ $workOrderStats['closed'] }} closed
            </div>
        </div>

        <!-- Cell 4: Actual Cost vs Budget (3 cols) -->
        <div class="xl:col-span-3 p-5 flex flex-col justify-between">
            <div class="flex items-start justify-between gap-2">
                <span class="text-xs font-semibold uppercase tracking-wide cmms-text-muted">Realisasi Biaya</span>
                @if($lowStockSpareparts->isNotEmpty())
                    <span class="status-badge status-badge--danger">{{ $lowStockSpareparts->count() }} Stok Kritis</span>
                @endif
            </div>
            <div class="mt-2 text-xl font-bold cmms-num cmms-text-primary">Rp {{ number_format($totalActualCost, 0, ',', '.') }}</div>
            <div class="mt-2 space-y-1">
                <div class="flex justify-between text-[11px] cmms-text-muted">
                    <span>Dari RAB Rp {{ number_format($totalEstimatedBudget, 0, ',', '.') }}</span>
                    <span class="cmms-num font-semibold cmms-text-primary">{{ $budgetRatio }}%</span>
                </div>
                <div class="cmms-progress-track">
                    <div class="cmms-progress-fill" style="width: {{ $budgetRatio }}%"></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Primary Operational Tracker: Scheduled Overhaul Progress -->
<section aria-label="Progres proyek overhaul terjadwal" class="cmms-panel mb-6 overflow-hidden">
    <div class="cmms-panel-header flex flex-wrap items-center justify-between gap-2">
        <div>
            <h2 class="text-sm font-bold cmms-text-primary">Progres Proyek Overhaul Terjadwal</h2>
            <p class="text-xs cmms-text-muted mt-0.5">Status persetujuan, tim teknisi, rentang jadwal, dan realisasi biaya setiap proyek</p>
        </div>
        @if(auth()->user()->isAdmin())
            <a href="{{ route('overhaul.index') }}" class="cmms-link text-xs">Kelola Semua Proyek</a>
        @elseif(auth()->user()->isManajer())
            <a href="{{ route('approvals.index') }}" class="cmms-link text-xs">Buka Antrian Approval</a>
        @endif
    </div>
    <div class="divide-y cmms-divider">
        @forelse($overhaulProjects as $project)
            <div class="px-5 py-4 transition-colors hover:bg-[var(--surface-hover)]">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="cmms-mono-code">{{ $project->project_code }}</span>
                            <span class="status-badge {{ $project->statusBadgeClass() }}">{{ $project->statusLabel() }}</span>
                            <span class="text-xs cmms-text-muted">{{ $project->machine->code }} ({{ $project->machine->name }})</span>
                        </div>
                        <a href="{{ route('overhaul.show', $project) }}" class="mt-1.5 block text-sm font-bold cmms-text-primary hover:text-[var(--accent-text)]">
                            {{ $project->title }}
                        </a>
                        <div class="mt-1.5 flex flex-wrap gap-x-4 gap-y-1 text-xs cmms-text-muted">
                            <span>Jadwal: <strong class="cmms-text-secondary">{{ $project->target_start_date->format('d M Y') }} s.d. {{ $project->target_end_date->format('d M Y') }}</strong></span>
                            <span>Tim: <strong class="cmms-text-secondary">{{ $project->technicians->count() }} Teknisi</strong></span>
                            <span>RAB: <strong class="cmms-num cmms-text-secondary">Rp {{ number_format($project->estimated_budget, 0, ',', '.') }}</strong></span>
                            <span>Aktual: <strong class="cmms-num" style="color: var(--status-ok-fg);">Rp {{ number_format($project->actual_cost, 0, ',', '.') }}</strong></span>
                        </div>
                    </div>
                    <div class="w-full md:w-52 shrink-0">
                        <div class="flex items-center justify-between text-xs mb-1.5">
                            <span class="cmms-text-muted font-medium">Progres Tahapan</span>
                            <span class="cmms-num font-bold cmms-text-primary">{{ $project->progress_percent }}%</span>
                        </div>
                        <div class="cmms-progress-track">
                            <div class="cmms-progress-fill {{ $project->progress_percent >= 100 ? 'cmms-progress-fill--ok' : '' }}" style="width: {{ $project->progress_percent }}%"></div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="p-8 text-center">
                <p class="text-sm cmms-text-muted">Belum ada proyek overhaul terjadwal pada sistem.</p>
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('overhaul.create') }}" class="cmms-btn cmms-btn-primary mt-3">+ Buat Proyek Overhaul Pertama</a>
                @endif
            </div>
        @endforelse
    </div>
</section>

<!-- Analytical Charts Row (with explicit decision questions) -->
<section aria-label="Grafik analisis status mesin dan biaya overhaul" class="grid grid-cols-1 lg:grid-cols-12 gap-5 mb-6">
    <div class="lg:col-span-4 cmms-panel p-5">
        <h2 class="text-sm font-bold cmms-text-primary">Berapa unit mesin yang siap operasi saat ini?</h2>
        <p class="text-xs cmms-text-muted mt-0.5 mb-4">Komposisi status operasional seluruh aset terdaftar</p>
        <div class="h-56 flex items-center justify-center">
            <canvas id="machineStatusChart"></canvas>
        </div>
    </div>

    <div class="lg:col-span-8 cmms-panel p-5">
        <h2 class="text-sm font-bold cmms-text-primary">Bagaimana perbandingan estimasi RAB dan biaya aktual per proyek?</h2>
        <p class="text-xs cmms-text-muted mt-0.5 mb-4">Dalam satuan Juta Rupiah berdasarkan realisasi Work Order &amp; sparepart</p>
        <div class="h-56">
            <canvas id="overhaulBudgetChart"></canvas>
        </div>
    </div>
</section>

<!-- Machine Matrix & Side Operational Alerts -->
<section class="grid grid-cols-1 lg:grid-cols-12 gap-5">
    <!-- Machine Status Table -->
    <div class="lg:col-span-7 cmms-panel overflow-hidden">
        <div class="cmms-panel-header flex items-center justify-between gap-2">
            <div>
                <h2 class="text-sm font-bold cmms-text-primary">Status Kesehatan Mesin</h2>
                <p class="text-xs cmms-text-muted mt-0.5">Ringkasan jam operasi dan status operasional per unit</p>
            </div>
            @if(auth()->user()->isAdmin())
                <a href="{{ route('master.machines.index') }}" class="cmms-link text-xs">Kelola Master Mesin</a>
            @endif
        </div>
        <div class="overflow-x-auto">
            <table class="cmms-table">
                <thead>
                    <tr>
                        <th>Mesin</th>
                        <th>Lokasi</th>
                        <th>Jam Operasi</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($machines as $m)
                        <tr>
                            <td>
                                @if(auth()->user()->isAdmin())
                                    <a href="{{ route('master.machines.show', $m) }}" class="font-semibold cmms-text-primary hover:text-[var(--accent-text)]">{{ $m->name }}</a>
                                @else
                                    <div class="font-semibold cmms-text-primary">{{ $m->name }}</div>
                                @endif
                                <div class="text-xs cmms-num cmms-text-muted mt-0.5">{{ $m->code }} / {{ $m->components_count }} komponen</div>
                            </td>
                            <td class="text-xs cmms-text-secondary">{{ $m->location }}</td>
                            <td class="text-xs cmms-num cmms-text-secondary">{{ number_format($m->operating_hours) }} jam</td>
                            <td>
                                <span class="status-badge {{ $m->statusBadgeClass() }}">{{ $m->statusLabel() }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-8 text-xs cmms-text-muted">Belum ada mesin terdaftar di master aset.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Side Rail: Incidental Findings + Upcoming PM + Low Stock -->
    <div class="lg:col-span-5 space-y-5">
        <!-- Incidental Findings -->
        <div class="cmms-panel overflow-hidden">
            <div class="cmms-panel-header">
                <h2 class="text-sm font-bold cmms-text-primary">Temuan Kerusakan Tambahan (Insidental)</h2>
            </div>
            <div class="divide-y cmms-divider">
                @forelse($recentFindings as $finding)
                    <div class="p-4">
                        <div class="flex items-center justify-between gap-2">
                            <span class="status-badge {{ $finding->severityBadgeClass() }}">{{ $finding->severityLabel() }}</span>
                            <span class="cmms-mono-code">{{ $finding->workOrder->wo_number }}</span>
                        </div>
                        <a href="{{ route('work-orders.show', $finding->workOrder) }}" class="mt-2 block text-sm font-semibold cmms-text-primary hover:text-[var(--accent-text)]">
                            {{ $finding->title }}
                        </a>
                        <div class="text-xs cmms-text-muted mt-1">
                            {{ $finding->workOrder->machine->name }} | Est. tambahan: <strong class="cmms-num" style="color: var(--status-danger-fg);">Rp {{ number_format($finding->estimated_additional_cost, 0, ',', '.') }}</strong>
                        </div>
                    </div>
                @empty
                    <div class="p-5 text-xs cmms-text-muted text-center">Belum ada temuan kerusakan tambahan yang dilaporkan teknisi.</div>
                @endforelse
            </div>
        </div>

        <!-- Upcoming PM Schedules -->
        <div class="cmms-panel overflow-hidden">
            <div class="cmms-panel-header flex items-center justify-between gap-2">
                <h2 class="text-sm font-bold cmms-text-primary">Jadwal Preventive Maintenance</h2>
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('preventive.index') }}" class="cmms-link text-xs">Kelola Jadwal</a>
                @endif
            </div>
            <div class="divide-y cmms-divider">
                @forelse($upcomingSchedules as $sch)
                    <div class="px-4 py-3 flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <div class="text-xs font-semibold cmms-text-primary truncate">{{ $sch->title }}</div>
                            <div class="text-[11px] cmms-text-muted mt-0.5">{{ $sch->machine->code }} | {{ $sch->assignedTechnician?->name ?? 'Belum ditugaskan' }}</div>
                        </div>
                        <span class="shrink-0 status-badge {{ $sch->isOverdue() ? 'status-badge--danger' : 'status-badge--neutral' }}">
                            {{ $sch->next_due_date->format('d M Y') }}
                        </span>
                    </div>
                @empty
                    <div class="p-5 text-xs cmms-text-muted text-center">Tidak ada jadwal PM aktif saat ini.</div>
                @endforelse
            </div>
        </div>

        <!-- Low Stock Spareparts Alert -->
        @if($lowStockSpareparts->isNotEmpty())
            <div class="cmms-panel p-4" style="background-color: var(--status-danger-bg); border-color: var(--status-danger-border);">
                <div class="flex items-center justify-between gap-2 mb-2.5">
                    <h2 class="text-sm font-bold" style="color: var(--status-danger-fg);">Peringatan Stok Sparepart Menipis</h2>
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('master.spareparts.index', ['low_stock' => 1]) }}" class="text-xs font-semibold underline" style="color: var(--status-danger-fg);">Restock</a>
                    @endif
                </div>
                <div class="space-y-2">
                    @foreach($lowStockSpareparts as $sp)
                        <div class="flex items-center justify-between gap-2 text-xs" style="color: var(--status-danger-fg);">
                            <span class="truncate">{{ $sp->code }}: {{ $sp->name }}</span>
                            <span class="cmms-num font-bold shrink-0">Sisa {{ $sp->stock }} {{ $sp->unit }} (Min {{ $sp->min_stock }})</span>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    let statusChart = null;
    let budgetChart = null;
    const overhaulData = @json($overhaulChartData);

    function getChartPalette() {
        const isDark = document.documentElement.classList.contains('dark');
        return {
            text: isDark ? '#CBD5E1' : '#3B4451',
            grid: isDark ? '#222B37' : '#E2E6DE',
            panelBorder: isDark ? '#151B23' : '#FFFFFF',
            estimateBar: isDark ? '#64748B' : '#334155',
            actualBar: '#C2410C'
        };
    }

    function renderCharts() {
        if (!window.Chart) return;
        const p = getChartPalette();

        const statusCtx = document.getElementById('machineStatusChart');
        if (statusCtx) {
            if (statusChart) statusChart.destroy();
            statusChart = new Chart(statusCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Operasional', 'Maintenance', 'Overhaul', 'Breakdown', 'Standby'],
                    datasets: [{
                        data: [
                            {{ $machineStatusCounts['operational'] }},
                            {{ $machineStatusCounts['maintenance'] }},
                            {{ $machineStatusCounts['overhaul'] }},
                            {{ $machineStatusCounts['breakdown'] }},
                            {{ $machineStatusCounts['standby'] }}
                        ],
                        backgroundColor: ['#059669', '#D97706', '#C2410C', '#E11D48', '#64748B'],
                        borderWidth: 2,
                        borderColor: p.panelBorder
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: { color: p.text, boxWidth: 10, padding: 12, font: { family: 'Fira Sans', size: 11 } }
                        }
                    },
                    cutout: '62%'
                }
            });
        }

        const budgetCtx = document.getElementById('overhaulBudgetChart');
        if (budgetCtx) {
            if (budgetChart) budgetChart.destroy();
            budgetChart = new Chart(budgetCtx, {
                type: 'bar',
                data: {
                    labels: overhaulData.map(item => item.code),
                    datasets: [
                        {
                            label: 'Estimasi RAB (Juta Rp)',
                            data: overhaulData.map(item => item.estimated),
                            backgroundColor: p.estimateBar,
                            borderRadius: 4
                        },
                        {
                            label: 'Realisasi Biaya (Juta Rp)',
                            data: overhaulData.map(item => item.actual),
                            backgroundColor: p.actualBar,
                            borderRadius: 4
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: { color: p.text, boxWidth: 12, font: { family: 'Fira Sans', size: 11 } }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: { color: p.text, font: { family: 'Fira Code', size: 11 } },
                            grid: { color: p.grid }
                        },
                        x: {
                            ticks: { color: p.text, font: { family: 'Fira Code', size: 11 } },
                            grid: { display: false }
                        }
                    }
                }
            });
        }
    }

    renderCharts();
    window.addEventListener('cmms:theme-change', renderCharts);
});
</script>
@endpush
