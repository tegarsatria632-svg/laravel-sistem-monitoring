@extends('layouts.app')

@section('title', 'Detail Proyek '.$project->project_code)
@section('header', $project->project_code.': '.$project->title)
@section('subheader', $project->machine->code.' ('.$project->machine->name.') | Target '.$project->target_start_date->format('d M Y').' s.d. '.$project->target_end_date->format('d M Y'))

@section('header-actions')
    @if(auth()->user()->isManajer() && $project->status === 'pending_approval')
        <a href="{{ route('approvals.show', $project) }}" class="cmms-btn cmms-btn-warn">Proses Approval</a>
    @endif
    <a href="{{ auth()->user()->isAdmin() ? route('overhaul.index') : route('dashboard') }}" class="cmms-btn cmms-btn-dark">Kembali</a>
@endsection

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
    <!-- Left Summary -->
    <div class="lg:col-span-4 space-y-5">
        <div class="cmms-panel p-5 space-y-4">
            <div class="flex items-center justify-between gap-2">
                <span class="text-xs font-semibold uppercase tracking-wide cmms-text-muted">Status Proyek</span>
                <span class="status-badge {{ $project->statusBadgeClass() }}">{{ $project->statusLabel() }}</span>
            </div>

            <div>
                <div class="flex justify-between text-xs mb-1.5">
                    <span class="cmms-text-secondary font-medium">Progres Keseluruhan</span>
                    <span class="cmms-num font-bold cmms-text-primary">{{ $project->progress_percent }}%</span>
                </div>
                <div class="cmms-progress-track">
                    <div class="cmms-progress-fill {{ $project->progress_percent >= 100 ? 'cmms-progress-fill--ok' : '' }}" style="width: {{ $project->progress_percent }}%"></div>
                </div>
            </div>

            <dl class="space-y-2 text-sm pt-3" style="border-top: 1px solid var(--border-subtle);">
                <div class="flex justify-between gap-2"><dt class="cmms-text-muted">Estimasi RAB</dt><dd class="cmms-num font-bold cmms-text-primary">Rp {{ number_format($project->estimated_budget, 0, ',', '.') }}</dd></div>
                <div class="flex justify-between gap-2"><dt class="cmms-text-muted">Realisasi Biaya</dt><dd class="cmms-num font-bold" style="color: var(--status-ok-fg);">Rp {{ number_format($project->actual_cost, 0, ',', '.') }}</dd></div>
                <div class="flex justify-between gap-2"><dt class="cmms-text-muted">Target Mulai</dt><dd class="cmms-text-secondary">{{ $project->target_start_date->format('d M Y') }}</dd></div>
                <div class="flex justify-between gap-2"><dt class="cmms-text-muted">Target Selesai</dt><dd class="cmms-text-secondary">{{ $project->target_end_date->format('d M Y') }}</dd></div>
                <div class="flex justify-between gap-2"><dt class="cmms-text-muted">Planner</dt><dd class="cmms-text-secondary">{{ $project->creator?->name ?? '-' }}</dd></div>
                <div class="flex justify-between gap-2"><dt class="cmms-text-muted">Approver</dt><dd class="cmms-text-secondary">{{ $project->approver?->name ?? 'Menunggu' }}</dd></div>
            </dl>

            @if($project->approval_notes)
                <div class="cmms-alert {{ $project->status === 'rejected' ? 'cmms-alert--danger' : 'cmms-alert--ok' }} text-xs flex-col gap-1">
                    <div class="font-bold">Catatan Manajer Operasional:</div>
                    <div>{{ $project->approval_notes }}</div>
                </div>
            @endif
        </div>

        <!-- Technician Allocation -->
        <div class="cmms-panel p-5">
            <h3 class="text-sm font-bold cmms-text-primary mb-3">Alokasi Tim Teknisi ({{ $project->technicians->count() }})</h3>
            <div class="space-y-2">
                @foreach($project->technicians as $tech)
                    <div class="cmms-panel-subtle flex items-center justify-between gap-2 px-3 py-2.5">
                        <div class="min-w-0">
                            <div class="text-xs font-bold cmms-text-primary">{{ $tech->name }}</div>
                            <div class="text-[11px] cmms-text-muted">{{ $tech->pivot->role_in_project }}</div>
                        </div>
                        <span class="cmms-mono-code shrink-0">{{ (int) $tech->pivot->target_hours }} jam</span>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Resubmit form if rejected -->
        @if(auth()->user()->isAdmin() && $project->status === 'rejected')
            <div class="cmms-panel p-5" style="background-color: var(--status-warn-bg); border-color: var(--status-warn-border);">
                <h3 class="text-sm font-bold mb-3" style="color: var(--status-warn-fg);">Ajukan Ulang Revisi Proyek</h3>
                <form method="POST" action="{{ route('overhaul.resubmit', $project) }}" class="space-y-3">
                    @csrf
                    <div>
                        <label for="rev-budget" class="cmms-label">Revisi Estimasi Anggaran (Rp)</label>
                        <input id="rev-budget" type="number" name="estimated_budget" value="{{ $project->estimated_budget }}" required class="cmms-input font-mono">
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label for="rev-start" class="cmms-label">Target Mulai</label>
                            <input id="rev-start" type="date" name="target_start_date" value="{{ $project->target_start_date->format('Y-m-d') }}" required class="cmms-input text-xs">
                        </div>
                        <div>
                            <label for="rev-end" class="cmms-label">Target Selesai</label>
                            <input id="rev-end" type="date" name="target_end_date" value="{{ $project->target_end_date->format('Y-m-d') }}" required class="cmms-input text-xs">
                        </div>
                    </div>
                    <div>
                        <label for="rev-scope" class="cmms-label">Revisi Scope</label>
                        <textarea id="rev-scope" name="scope_description" rows="3" required class="cmms-input text-xs">{{ $project->scope_description }}</textarea>
                    </div>
                    <button type="submit" class="cmms-btn cmms-btn-warn w-full">Ajukan Ulang ke Manajer</button>
                </form>
            </div>
        @endif
    </div>

    <!-- Right: Scope & Linked Work Orders -->
    <div class="lg:col-span-8 space-y-5">
        <div class="cmms-panel p-5">
            <h2 class="text-sm font-bold cmms-text-primary mb-2">Ruang Lingkup Pekerjaan (Scope of Work)</h2>
            <p class="text-sm cmms-text-secondary leading-relaxed">{{ $project->scope_description }}</p>
        </div>

        @foreach($project->workOrders as $wo)
            <div class="cmms-panel overflow-hidden">
                <div class="px-5 py-4 flex flex-wrap items-center justify-between gap-3" style="background-color: var(--surface-subtle); border-bottom: 1px solid var(--border-default);">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="cmms-mono-code">{{ $wo->wo_number }}</span>
                            <span class="status-badge {{ $wo->statusBadgeClass() }}">{{ $wo->statusLabel() }}</span>
                        </div>
                        <div class="text-sm font-bold cmms-text-primary mt-1.5">{{ $wo->title }}</div>
                    </div>
                    <a href="{{ route('work-orders.show', $wo) }}" class="cmms-btn cmms-btn-primary">
                        Buka Detail WO
                    </a>
                </div>
                <div class="p-5 space-y-3">
                    <div class="text-xs font-semibold uppercase tracking-wide cmms-text-muted">Tahapan Eksekusi Overhaul</div>
                    <div class="space-y-3">
                        @foreach($wo->stages as $stage)
                            <div class="flex items-center gap-3">
                                <span class="w-7 h-7 rounded-[4px] text-xs font-mono font-bold flex items-center justify-center shrink-0"
                                    style="{{ $stage->status === 'completed' ? 'background-color: var(--status-ok-solid); color: #FFFFFF;' : ($stage->status === 'in_progress' ? 'background-color: var(--accent); color: #FFFFFF;' : 'background-color: var(--surface-subtle); color: var(--ink-secondary); border: 1px solid var(--border-default);') }}">
                                    {{ $stage->stage_order }}
                                </span>
                                <div class="flex-1 min-w-0">
                                    <div class="flex justify-between text-xs mb-1">
                                        <span class="font-medium cmms-text-primary">{{ $stage->name }}</span>
                                        <span class="cmms-num font-bold cmms-text-secondary">{{ $stage->progress_percent }}%</span>
                                    </div>
                                    <div class="cmms-progress-track">
                                        <div class="cmms-progress-fill {{ $stage->progress_percent >= 100 ? 'cmms-progress-fill--ok' : '' }}" style="width: {{ $stage->progress_percent }}%"></div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
