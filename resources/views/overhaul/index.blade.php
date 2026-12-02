@extends('layouts.app')

@section('title', 'Proyek Overhaul Terjadwal')
@section('header', 'Proyek Overhaul Terjadwal & Work Order')
@section('subheader', 'Perencanaan overhaul besar beserta alokasi tim teknisi, target waktu, dan status approval manajer')

@section('header-actions')
    <a href="{{ route('overhaul.create') }}" class="cmms-btn cmms-btn-primary">
        + Buat Proyek Overhaul
    </a>
@endsection

@section('content')
<div class="cmms-panel overflow-hidden">
    <form method="GET" class="p-4 flex flex-wrap gap-3 items-center" style="background-color: var(--surface-subtle); border-bottom: 1px solid var(--border-default);">
        <label for="ovh-status" class="sr-only">Filter status proyek</label>
        <select id="ovh-status" name="status" class="cmms-input !w-auto min-w-[200px]">
            <option value="">Semua Status Proyek</option>
            @foreach(['pending_approval' => 'Menunggu Approval', 'approved' => 'Disetujui', 'in_progress' => 'Sedang Berjalan', 'waiting_verification' => 'Menunggu Verifikasi', 'completed' => 'Selesai', 'rejected' => 'Ditolak / Revisi'] as $val => $lbl)
                <option value="{{ $val }}" @selected(request('status') === $val)>{{ $lbl }}</option>
            @endforeach
        </select>
        <button type="submit" class="cmms-btn cmms-btn-dark">Filter</button>
        @if(request('status'))
            <a href="{{ route('overhaul.index') }}" class="cmms-btn cmms-btn-secondary">Reset</a>
        @endif
    </form>

    <div class="divide-y cmms-divider">
        @forelse($projects as $project)
            <div class="p-5 hover:bg-[var(--surface-hover)] transition-colors">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="cmms-mono-code">{{ $project->project_code }}</span>
                            <span class="status-badge {{ $project->statusBadgeClass() }}">{{ $project->statusLabel() }}</span>
                            <span class="text-xs cmms-text-muted">{{ $project->machine->code }} ({{ $project->machine->name }})</span>
                        </div>
                        <a href="{{ route('overhaul.show', $project) }}" class="mt-2 block text-base font-bold cmms-text-primary hover:text-[var(--accent-text)]">
                            {{ $project->title }}
                        </a>
                        <div class="mt-2 flex flex-wrap gap-x-5 gap-y-1 text-xs cmms-text-muted">
                            <span>Target: <strong class="cmms-text-secondary">{{ $project->target_start_date->format('d M Y') }} s.d. {{ $project->target_end_date->format('d M Y') }}</strong></span>
                            <span>Alokasi Tim: <strong class="cmms-text-secondary">{{ $project->technicians->pluck('name')->join(', ') }}</strong></span>
                            <span>RAB: <strong class="cmms-num cmms-text-secondary">Rp {{ number_format($project->estimated_budget, 0, ',', '.') }}</strong></span>
                            <span>Aktual: <strong class="cmms-num" style="color: var(--status-ok-fg);">Rp {{ number_format($project->actual_cost, 0, ',', '.') }}</strong></span>
                        </div>
                    </div>
                    <div class="flex flex-wrap items-center gap-4 shrink-0">
                        <div class="w-40">
                            <div class="flex justify-between text-xs mb-1.5">
                                <span class="cmms-text-muted">Progres</span>
                                <span class="cmms-num font-bold cmms-text-primary">{{ $project->progress_percent }}%</span>
                            </div>
                            <div class="cmms-progress-track">
                                <div class="cmms-progress-fill {{ $project->progress_percent >= 100 ? 'cmms-progress-fill--ok' : '' }}" style="width: {{ $project->progress_percent }}%"></div>
                            </div>
                        </div>
                        <a href="{{ route('overhaul.show', $project) }}" class="cmms-btn cmms-btn-secondary">
                            Detail
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="p-10 text-center">
                <p class="text-sm cmms-text-muted">Tidak ada proyek overhaul untuk status yang dipilih.</p>
                <div class="mt-3 flex justify-center gap-2">
                    @if(request('status'))
                        <a href="{{ route('overhaul.index') }}" class="cmms-btn cmms-btn-secondary">Reset Filter</a>
                    @endif
                    <a href="{{ route('overhaul.create') }}" class="cmms-btn cmms-btn-primary">+ Buat Proyek Overhaul</a>
                </div>
            </div>
        @endforelse
    </div>
    @if($projects->hasPages())
        <div class="px-5 py-3" style="border-top: 1px solid var(--border-subtle);">{{ $projects->links() }}</div>
    @endif
</div>
@endsection
