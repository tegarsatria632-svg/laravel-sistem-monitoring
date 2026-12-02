@extends('layouts.app')

@section('title', 'Dashboard Status Mesin & Progres Overhaul')
@section('header', 'Pantau Dashboard Status Mesin & Progres Overhaul')
@section('subheader', 'Ringkasan kesehatan aset mesin, jadwal preventive, progres overhaul & realisasi biaya')

@section('header-actions')
    @if(auth()->user()->isAdmin())
        <a href="{{ route('overhaul.create') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold shadow-sm transition">
            <span>+ Proyek Overhaul</span>
        </a>
    @endif
    @if(auth()->user()->isManajer() && $workOrderStats['pending_approval'] > 0)
        <a href="{{ route('approvals.index') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-amber-500 hover:bg-amber-600 text-slate-950 text-xs font-bold shadow-sm transition">
            <span>Review {{ $workOrderStats['pending_approval'] }} Approval</span>
        </a>
    @endif
    <a href="{{ route('reports.index') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-slate-800 hover:bg-slate-900 text-white text-xs font-semibold transition">
        <span>Laporan PDF/Excel</span>
    </a>
@endsection

@section('content')
<!-- KPI Summary Cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-xs">
        <div class="flex items-center justify-between">
            <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Aset Mesin</span>
            <span class="px-2 py-0.5 text-xs font-bold rounded-full bg-emerald-100 text-emerald-700">{{ $machineStatusCounts['operational'] }} Operasional</span>
        </div>
        <div class="mt-2 text-3xl font-extrabold text-slate-900">{{ $machines->count() }}</div>
        <div class="mt-2 text-xs text-slate-500">
            {{ $machineStatusCounts['overhaul'] }} Overhaul • {{ $machineStatusCounts['maintenance'] }} Maintenance • <span class="text-rose-600 font-semibold">{{ $machineStatusCounts['breakdown'] }} Breakdown</span>
        </div>
    </div>

    <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-xs">
        <div class="flex items-center justify-between">
            <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Proyek Overhaul</span>
            <span class="px-2 py-0.5 text-xs font-bold rounded-full bg-amber-100 text-amber-800">{{ $workOrderStats['pending_approval'] }} Menunggu Approval</span>
        </div>
        <div class="mt-2 text-3xl font-extrabold text-slate-900">{{ $overhaulProjects->count() }}</div>
        <div class="mt-2 text-xs text-slate-500">
            {{ $overhaulProjects->where('status', 'in_progress')->count() }} Berjalan • {{ $overhaulProjects->where('status', 'completed')->count() }} Selesai
        </div>
    </div>

    <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-xs">
        <div class="flex items-center justify-between">
            <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Work Order & Verifikasi</span>
            <span class="px-2 py-0.5 text-xs font-bold rounded-full bg-purple-100 text-purple-800">{{ $workOrderStats['waiting_verification'] }} Siap Closing</span>
        </div>
        <div class="mt-2 text-3xl font-extrabold text-slate-900">{{ $workOrderStats['total'] }}</div>
        <div class="mt-2 text-xs text-slate-500">
            {{ $workOrderStats['in_progress'] }} Aktif • {{ $workOrderStats['closed'] }} Closed
        </div>
    </div>

    <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-xs">
        <div class="flex items-center justify-between">
            <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Realisasi Biaya</span>
            <span class="px-2 py-0.5 text-xs font-bold rounded-full bg-rose-100 text-rose-700">{{ $lowStockSpareparts->count() }} Stok Kritis</span>
        </div>
        <div class="mt-2 text-2xl font-extrabold text-slate-900">Rp {{ number_format($totalActualCost, 0, ',', '.') }}</div>
        <div class="mt-2 text-xs text-slate-500">
            Anggaran Overhaul: Rp {{ number_format($totalEstimatedBudget, 0, ',', '.') }}
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 mb-6">
    <div class="lg:col-span-4 bg-white rounded-2xl p-5 border border-slate-200 shadow-xs">
        <h2 class="text-sm font-bold text-slate-900 mb-1">Distribusi Status Mesin</h2>
        <p class="text-xs text-slate-500 mb-4">Kondisi operasional seluruh unit mesin saat ini</p>
        <div class="h-56 flex items-center justify-center">
            <canvas id="machineStatusChart"></canvas>
        </div>
    </div>

    <div class="lg:col-span-8 bg-white rounded-2xl p-5 border border-slate-200 shadow-xs">
        <h2 class="text-sm font-bold text-slate-900 mb-1">Progres &amp; Realisasi Anggaran Proyek Overhaul</h2>
        <p class="text-xs text-slate-500 mb-4">Perbandingan estimasi anggaran vs biaya aktual (dalam Juta Rupiah)</p>
        <div class="h-56">
            <canvas id="overhaulBudgetChart"></canvas>
        </div>
    </div>
</div>

<!-- Live Overhaul Progress Tracker -->
<div class="bg-white rounded-2xl border border-slate-200 shadow-xs mb-6 overflow-hidden">
    <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
        <div>
            <h2 class="text-base font-bold text-slate-900">Progres Proyek Overhaul Terjadwal</h2>
            <p class="text-xs text-slate-500">Pantauan real-time status persetujuan, alokasi teknisi, target waktu, dan progres lapangan</p>
        </div>
        @if(auth()->user()->isAdmin())
            <a href="{{ route('overhaul.index') }}" class="text-xs font-semibold text-blue-600 hover:underline">Lihat Semua →</a>
        @elseif(auth()->user()->isManajer())
            <a href="{{ route('approvals.index') }}" class="text-xs font-semibold text-blue-600 hover:underline">Buka Halaman Approval →</a>
        @endif
    </div>
    <div class="divide-y divide-slate-100">
        @forelse($overhaulProjects as $project)
            <div class="p-5 hover:bg-slate-50/70 transition">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="font-mono text-xs font-bold text-blue-700 bg-blue-50 px-2 py-0.5 rounded">{{ $project->project_code }}</span>
                            <span class="px-2.5 py-0.5 text-xs font-semibold rounded-full border {{ $project->statusBadgeClass() }}">{{ $project->statusLabel() }}</span>
                            <span class="text-xs text-slate-500">{{ $project->machine->code }} — {{ $project->machine->name }}</span>
                        </div>
                        <a href="{{ route('overhaul.show', $project) }}" class="mt-1.5 block text-sm font-bold text-slate-900 hover:text-blue-600">
                            {{ $project->title }}
                        </a>
                        <div class="mt-1.5 flex flex-wrap gap-x-4 gap-y-1 text-xs text-slate-500">
                            <span>Target: <strong class="text-slate-700">{{ $project->target_start_date->format('d M Y') }} – {{ $project->target_end_date->format('d M Y') }}</strong></span>
                            <span>Tim: <strong class="text-slate-700">{{ $project->technicians->count() }} Teknisi</strong></span>
                            <span>Estimasi: <strong class="text-slate-700">Rp {{ number_format($project->estimated_budget, 0, ',', '.') }}</strong></span>
                            <span>Aktual: <strong class="text-emerald-700">Rp {{ number_format($project->actual_cost, 0, ',', '.') }}</strong></span>
                        </div>
                    </div>
                    <div class="w-full md:w-56 shrink-0">
                        <div class="flex items-center justify-between text-xs mb-1">
                            <span class="font-medium text-slate-600">Progres Tahapan</span>
                            <span class="font-bold text-slate-900">{{ $project->progress_percent }}%</span>
                        </div>
                        <div class="w-full h-2.5 bg-slate-100 rounded-full overflow-hidden">
                            <div class="h-full rounded-full transition-all {{ $project->progress_percent >= 100 ? 'bg-emerald-500' : 'bg-blue-600' }}" style="width: {{ $project->progress_percent }}%"></div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="p-8 text-center text-sm text-slate-500">Belum ada proyek overhaul terjadwal.</div>
        @endforelse
    </div>
</div>

<!-- Machine Status Matrix & Alerts -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <!-- Machine Grid -->
    <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
            <h2 class="text-base font-bold text-slate-900">Status Kesehatan Mesin</h2>
            @if(auth()->user()->isAdmin())
                <a href="{{ route('master.machines.index') }}" class="text-xs font-semibold text-blue-600 hover:underline">Kelola Master →</a>
            @endif
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-3">Mesin</th>
                        <th class="px-4 py-3">Lokasi</th>
                        <th class="px-4 py-3">Jam Operasi</th>
                        <th class="px-4 py-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($machines as $m)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-4 py-3">
                                <div class="font-semibold text-slate-900">{{ $m->name }}</div>
                                <div class="text-xs text-slate-500 font-mono">{{ $m->code }} • {{ $m->components_count }} komponen</div>
                            </td>
                            <td class="px-4 py-3 text-xs text-slate-600">{{ $m->location }}</td>
                            <td class="px-4 py-3 text-xs font-mono text-slate-700">{{ number_format($m->operating_hours) }} jam</td>
                            <td class="px-4 py-3">
                                <span class="px-2.5 py-1 text-xs font-semibold rounded-full border {{ $m->statusBadgeClass() }}">{{ $m->statusLabel() }}</span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Right Column: Upcoming PM + Incidental Findings + Low Stock -->
    <div class="lg:col-span-5 space-y-6">
        <!-- Temuan Kerusakan Insidental Terbaru -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="px-5 py-3.5 border-b border-slate-200">
                <h2 class="text-sm font-bold text-slate-900">Temuan Kerusakan Tambahan (Insidental)</h2>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse($recentFindings as $finding)
                    <div class="p-4">
                        <div class="flex items-center justify-between gap-2">
                            <span class="px-2 py-0.5 text-[11px] font-bold rounded-full border {{ $finding->severityBadgeClass() }}">{{ $finding->severityLabel() }}</span>
                            <span class="text-xs font-mono text-slate-500">{{ $finding->workOrder->wo_number }}</span>
                        </div>
                        <a href="{{ route('work-orders.show', $finding->workOrder) }}" class="mt-1.5 block text-sm font-semibold text-slate-900 hover:text-blue-600">
                            {{ $finding->title }}
                        </a>
                        <div class="text-xs text-slate-500 mt-1">
                            {{ $finding->workOrder->machine->name }} • Est. Tambahan: <strong class="text-rose-700">Rp {{ number_format($finding->estimated_additional_cost, 0, ',', '.') }}</strong>
                        </div>
                    </div>
                @empty
                    <div class="p-5 text-xs text-slate-500 text-center">Tidak ada temuan kerusakan insidental terbaru.</div>
                @endforelse
            </div>
        </div>

        <!-- Jadwal PM Mendatang -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="px-5 py-3.5 border-b border-slate-200 flex items-center justify-between">
                <h2 class="text-sm font-bold text-slate-900">Jadwal Preventive Maintenance</h2>
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('preventive.index') }}" class="text-xs font-semibold text-blue-600 hover:underline">Kelola</a>
                @endif
            </div>
            <div class="divide-y divide-slate-100">
                @foreach($upcomingSchedules as $sch)
                    <div class="px-4 py-3 flex items-center justify-between gap-2">
                        <div class="min-w-0">
                            <div class="text-xs font-bold text-slate-800 truncate">{{ $sch->title }}</div>
                            <div class="text-[11px] text-slate-500">{{ $sch->machine->code }} • {{ $sch->assignedTechnician?->name ?? 'Belum ditugaskan' }}</div>
                        </div>
                        <span class="shrink-0 px-2 py-0.5 text-[11px] font-semibold rounded-full {{ $sch->isOverdue() ? 'bg-rose-100 text-rose-700' : 'bg-sky-100 text-sky-700' }}">
                            {{ $sch->next_due_date->format('d M Y') }}
                        </span>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Peringatan Stok Sparepart -->
        @if($lowStockSpareparts->isNotEmpty())
            <div class="bg-rose-50 rounded-2xl border border-rose-200 p-4">
                <h2 class="text-sm font-bold text-rose-900 mb-2">Peringatan Stok Sparepart Menipis</h2>
                <div class="space-y-1.5">
                    @foreach($lowStockSpareparts as $sp)
                        <div class="flex items-center justify-between text-xs text-rose-800">
                            <span class="truncate pr-2">{{ $sp->code }} — {{ $sp->name }}</span>
                            <span class="font-bold shrink-0">Sisa {{ $sp->stock }} {{ $sp->unit }} (Min {{ $sp->min_stock }})</span>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const statusCtx = document.getElementById('machineStatusChart');
    if (statusCtx && window.Chart) {
        new Chart(statusCtx, {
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
                    backgroundColor: ['#10b981', '#f59e0b', '#6366f1', '#f43f5e', '#94a3b8'],
                    borderWidth: 2,
                    borderColor: '#ffffff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom', labels: { boxWidth: 10, font: { size: 11 } } }
                },
                cutout: '64%'
            }
        });
    }

    const overhaulData = @json($overhaulChartData);
    const budgetCtx = document.getElementById('overhaulBudgetChart');
    if (budgetCtx && window.Chart) {
        new Chart(budgetCtx, {
            type: 'bar',
            data: {
                labels: overhaulData.map(p => p.code),
                datasets: [
                    {
                        label: 'Estimasi Anggaran (Juta Rp)',
                        data: overhaulData.map(p => p.estimated),
                        backgroundColor: 'rgba(37, 99, 235, 0.78)',
                        borderRadius: 6
                    },
                    {
                        label: 'Realisasi Biaya (Juta Rp)',
                        data: overhaulData.map(p => p.actual),
                        backgroundColor: 'rgba(16, 185, 129, 0.85)',
                        borderRadius: 6
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom', labels: { boxWidth: 12, font: { size: 11 } } }
                },
                scales: {
                    y: { beginAtZero: true, grid: { color: '#f1f5f9' } },
                    x: { grid: { display: false } }
                }
            }
        });
    }
});
</script>
@endpush
