@extends('layouts.app')

@section('title', 'Tinjau Approval '.$project->project_code)
@section('header', 'Tinjau Rencana & Estimasi Overhaul: '.$project->project_code)
@section('subheader', $project->title)

@section('header-actions')
    <a href="{{ route('approvals.index') }}" class="cmms-btn cmms-btn-dark">Kembali</a>
@endsection

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
    <div class="lg:col-span-7 space-y-5">
        <div class="cmms-panel p-6 space-y-4">
            <h2 class="text-sm font-bold cmms-text-primary pb-3" style="border-bottom: 1px solid var(--border-subtle);">Detail Rencana &amp; Estimasi Biaya</h2>
            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 text-sm">
                <div class="cmms-panel-subtle p-3.5">
                    <dt class="text-xs cmms-text-muted">Unit Mesin</dt>
                    <dd class="font-bold cmms-text-primary mt-1">{{ $project->machine->code }} ({{ $project->machine->name }})</dd>
                </div>
                <div class="p-3.5 rounded-[6px]" style="background-color: var(--accent-soft); border: 1px solid var(--accent-border);">
                    <dt class="text-xs font-semibold cmms-text-accent">Estimasi Anggaran (RAB)</dt>
                    <dd class="cmms-num font-bold text-base mt-1 cmms-text-accent">Rp {{ number_format($project->estimated_budget, 0, ',', '.') }}</dd>
                </div>
                <div class="cmms-panel-subtle p-3.5">
                    <dt class="text-xs cmms-text-muted">Target Jadwal Pelaksanaan</dt>
                    <dd class="font-semibold cmms-text-primary mt-1">{{ $project->target_start_date->format('d M Y') }} s.d. {{ $project->target_end_date->format('d M Y') }}</dd>
                </div>
                <div class="cmms-panel-subtle p-3.5">
                    <dt class="text-xs cmms-text-muted">Diajukan Oleh</dt>
                    <dd class="font-semibold cmms-text-primary mt-1">{{ $project->creator?->name }}</dd>
                </div>
            </dl>
            <div class="pt-2">
                <div class="text-xs font-semibold uppercase tracking-wide cmms-text-muted mb-1.5">Ruang Lingkup Pekerjaan</div>
                <p class="text-sm cmms-text-secondary leading-relaxed">{{ $project->scope_description }}</p>
            </div>
        </div>

        <div class="cmms-panel p-6">
            <h2 class="text-sm font-bold cmms-text-primary mb-3">Alokasi Teknisi &amp; Jam Kerja</h2>
            <div class="space-y-2.5">
                @foreach($project->technicians as $t)
                    <div class="cmms-panel-subtle flex items-center justify-between gap-2 p-3 text-sm">
                        <div class="min-w-0">
                            <div class="font-bold cmms-text-primary">{{ $t->name }}</div>
                            <div class="text-xs cmms-text-muted">{{ $t->pivot->role_in_project }} | {{ $t->specialization }}</div>
                        </div>
                        <span class="cmms-mono-code shrink-0">{{ (int) $t->pivot->target_hours }} jam</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="lg:col-span-5 space-y-5">
        @if($project->status === 'pending_approval')
            <form method="POST" action="{{ route('approvals.approve', $project) }}" class="cmms-panel p-6 space-y-4" style="background-color: var(--status-ok-bg); border-color: var(--status-ok-border);">
                @csrf
                <h2 class="text-sm font-bold" style="color: var(--status-ok-fg);">Setujui Rencana &amp; Anggaran</h2>
                <p class="text-xs leading-relaxed" style="color: var(--status-ok-fg);">Menyetujui proyek ini akan langsung mengaktifkan Work Order overhaul agar dapat mulai dikerjakan oleh tim teknisi yang dialokasikan.</p>
                <div>
                    <label for="approve-notes" class="cmms-label">Catatan Persetujuan (Opsional)</label>
                    <textarea id="approve-notes" name="approval_notes" rows="3" placeholder="Disetujui sesuai RAB. Koordinasikan jadwal shutdown dengan operasional." class="cmms-input text-sm"></textarea>
                </div>
                <button type="submit" class="cmms-btn cmms-btn-ok w-full !min-h-[44px]">
                    Setujui Proyek Overhaul
                </button>
            </form>

            <form method="POST" action="{{ route('approvals.reject', $project) }}" class="cmms-panel p-6 space-y-4" style="background-color: var(--status-danger-bg); border-color: var(--status-danger-border);">
                @csrf
                <h2 class="text-sm font-bold" style="color: var(--status-danger-fg);">Tolak / Minta Revisi RAB</h2>
                <div>
                    <label for="reject-notes" class="cmms-label">Alasan Penolakan / Arahan Revisi *</label>
                    <textarea id="reject-notes" name="approval_notes" rows="3" required placeholder="Jelaskan penyesuaian anggaran atau jadwal yang diminta..." class="cmms-input text-sm"></textarea>
                </div>
                <button type="submit" class="cmms-btn cmms-btn-danger w-full !min-h-[44px]">
                    Tolak &amp; Kembalikan ke Planner
                </button>
            </form>
        @else
            <div class="cmms-panel p-6 space-y-3">
                <div class="text-sm font-bold cmms-text-primary">Proyek ini sudah diputuskan</div>
                <div><span class="status-badge {{ $project->statusBadgeClass() }}">{{ $project->statusLabel() }}</span></div>
                <p class="text-xs cmms-text-secondary leading-relaxed">{{ $project->approval_notes }}</p>
            </div>
        @endif
    </div>
</div>
@endsection
