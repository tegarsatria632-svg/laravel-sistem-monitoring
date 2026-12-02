@extends('layouts.app')

@section('title', 'Approval Rencana & Estimasi Proyek Overhaul')
@section('header', 'Approval Rencana & Estimasi Proyek Overhaul')
@section('subheader', 'Otorisasi Manajer Operasional untuk persetujuan ruang lingkup, jadwal shutdown, tim teknisi, dan RAB overhaul')

@section('content')
<div class="space-y-5">
    <div class="cmms-panel overflow-hidden">
        <div class="cmms-panel-header" style="background-color: var(--status-warn-bg); border-bottom-color: var(--status-warn-border);">
            <h2 class="text-sm font-bold" style="color: var(--status-warn-fg);">Menunggu Persetujuan Anda ({{ $pendingProjects->count() }})</h2>
            <p class="text-xs mt-0.5" style="color: var(--status-warn-fg);">Proyek overhaul tidak dapat dieksekusi teknisi sebelum mendapatkan persetujuan Manajer Operasional</p>
        </div>

        <div class="divide-y cmms-divider-strong">
            @forelse($pendingProjects as $project)
                <div class="p-5 flex flex-col lg:flex-row lg:items-center justify-between gap-4 hover:bg-[var(--surface-hover)] transition-colors">
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="cmms-mono-code">{{ $project->project_code }}</span>
                            <span class="text-xs font-semibold cmms-text-secondary">{{ $project->machine->code }} ({{ $project->machine->name }})</span>
                            <span class="status-badge uppercase {{ $project->priority === 'critical' ? 'status-badge--danger' : 'status-badge--accent' }}">{{ $project->priority }}</span>
                        </div>
                        <h3 class="mt-2 text-base font-bold cmms-text-primary">{{ $project->title }}</h3>
                        <p class="mt-1 text-xs cmms-text-secondary line-clamp-2">{{ $project->scope_description }}</p>
                        <div class="mt-2 flex flex-wrap gap-x-5 gap-y-1 text-xs cmms-text-muted">
                            <span>Jadwal: <strong class="cmms-text-secondary">{{ $project->target_start_date->format('d M Y') }} s.d. {{ $project->target_end_date->format('d M Y') }}</strong></span>
                            <span>Estimasi RAB: <strong class="cmms-num cmms-text-accent">Rp {{ number_format($project->estimated_budget, 0, ',', '.') }}</strong></span>
                            <span>Alokasi Tim: <strong class="cmms-text-secondary">{{ $project->technicians->count() }} Teknisi</strong></span>
                            <span>Diajukan oleh: <strong class="cmms-text-secondary">{{ $project->creator?->name }}</strong></span>
                        </div>
                    </div>
                    <div class="shrink-0">
                        <a href="{{ route('approvals.show', $project) }}" class="cmms-btn cmms-btn-primary">
                            Tinjau &amp; Putuskan
                        </a>
                    </div>
                </div>
            @empty
                <div class="p-8 text-center text-sm cmms-text-muted">Semua rencana proyek overhaul telah ditinjau.</div>
            @endforelse
        </div>
    </div>

    <!-- Approval History -->
    <div class="cmms-panel overflow-hidden">
        <div class="cmms-panel-header">
            <h2 class="text-sm font-bold cmms-text-primary">Riwayat Keputusan Approval Overhaul</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="cmms-table">
                <thead>
                    <tr>
                        <th>Proyek</th>
                        <th>Mesin</th>
                        <th>Estimasi RAB</th>
                        <th>Status</th>
                        <th>Tanggal Keputusan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reviewedProjects as $rev)
                        <tr>
                            <td>
                                <a href="{{ route('overhaul.show', $rev) }}" class="font-bold cmms-text-primary hover:text-[var(--accent-text)]">{{ $rev->project_code }}: {{ $rev->title }}</a>
                                @if($rev->approval_notes)
                                    <div class="text-xs cmms-text-muted mt-0.5">{{ $rev->approval_notes }}</div>
                                @endif
                            </td>
                            <td class="text-xs cmms-num cmms-text-secondary">{{ $rev->machine->code }}</td>
                            <td class="cmms-num text-xs font-bold cmms-text-primary">Rp {{ number_format($rev->estimated_budget, 0, ',', '.') }}</td>
                            <td><span class="status-badge {{ $rev->statusBadgeClass() }}">{{ $rev->statusLabel() }}</span></td>
                            <td class="text-xs cmms-text-muted">{{ $rev->approved_at?->format('d M Y H:i') ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="py-6 text-center text-xs cmms-text-muted">Belum ada riwayat keputusan approval.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
