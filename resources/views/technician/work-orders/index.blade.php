@extends('layouts.app')

@section('title', 'Daftar Jadwal & Work Order Teknisi')
@section('header', 'Jadwal & Work Order Teknisi')
@section('subheader', 'Daftar penugasan Work Order maintenance, proyek overhaul, dan jadwal preventive rutin Anda')

@section('header-actions')
    <a href="{{ route('technician.spareparts.index') }}" class="cmms-btn cmms-btn-primary">
        + Catat Pemakaian Sparepart
    </a>
@endsection

@section('content')
<!-- Ruled Telemetry Summary -->
<section aria-label="Ringkasan tugas teknisi" class="cmms-panel mb-5 overflow-hidden">
    <div class="grid grid-cols-2 lg:grid-cols-4 divide-y lg:divide-y-0 lg:divide-x cmms-divider-strong">
        <div class="p-4">
            <div class="text-xs font-semibold uppercase tracking-wide cmms-text-muted">WO Aktif / Terjadwal</div>
            <div class="mt-1.5 text-2xl font-bold cmms-num cmms-text-accent">{{ $stats['active'] }}</div>
        </div>
        <div class="p-4">
            <div class="text-xs font-semibold uppercase tracking-wide cmms-text-muted">Menunggu Verifikasi</div>
            <div class="mt-1.5 text-2xl font-bold cmms-num" style="color: var(--status-warn-fg);">{{ $stats['waiting'] }}</div>
        </div>
        <div class="p-4">
            <div class="text-xs font-semibold uppercase tracking-wide cmms-text-muted">WO Selesai (Closed)</div>
            <div class="mt-1.5 text-2xl font-bold cmms-num" style="color: var(--status-ok-fg);">{{ $stats['closed'] }}</div>
        </div>
        <div class="p-4">
            <div class="text-xs font-semibold uppercase tracking-wide cmms-text-muted">Jadwal PM Rutin</div>
            <div class="mt-1.5 text-2xl font-bold cmms-num cmms-text-primary">{{ $stats['schedules'] }}</div>
        </div>
    </div>
</section>

<!-- Assigned Work Orders -->
<div class="cmms-panel overflow-hidden mb-5">
    <div class="cmms-panel-header flex flex-wrap items-center justify-between gap-3">
        <h2 class="text-sm font-bold cmms-text-primary">Work Order Ditugaskan ke Anda</h2>
        <form method="GET" class="flex items-center gap-2">
            <label for="tek-wo-status" class="sr-only">Filter status WO</label>
            <select id="tek-wo-status" name="status" onchange="this.form.submit()" class="cmms-input !w-auto !min-h-[38px] text-xs">
                <option value="">Semua Status</option>
                <option value="scheduled" @selected(request('status') === 'scheduled')>Terjadwal</option>
                <option value="in_progress" @selected(request('status') === 'in_progress')>Sedang Dikerjakan</option>
                <option value="waiting_verification" @selected(request('status') === 'waiting_verification')>Menunggu Verifikasi</option>
                <option value="closed" @selected(request('status') === 'closed')>Closed</option>
            </select>
        </form>
    </div>

    <div class="divide-y cmms-divider">
        @forelse($workOrders as $wo)
            <div class="p-5 hover:bg-[var(--surface-hover)] transition-colors">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="cmms-mono-code">{{ $wo->wo_number }}</span>
                            <span class="status-badge {{ $wo->statusBadgeClass() }}">{{ $wo->statusLabel() }}</span>
                            <span class="status-badge uppercase {{ $wo->priorityBadgeClass() }}">{{ $wo->priority }}</span>
                            <span class="text-xs cmms-text-muted">{{ $wo->typeLabel() }}</span>
                        </div>
                        <a href="{{ route('work-orders.show', $wo) }}" class="mt-2 block text-base font-bold cmms-text-primary hover:text-[var(--accent-text)]">{{ $wo->title }}</a>
                        <div class="mt-1 text-xs cmms-text-muted">
                            Mesin: <strong class="cmms-text-secondary">{{ $wo->machine->code }} ({{ $wo->machine->name }})</strong>, {{ $wo->machine->location }} |
                            Target Selesai: <strong class="cmms-text-secondary">{{ $wo->target_end_date->format('d M Y') }}</strong>
                        </div>
                        @if($wo->verification_status === 'revision_needed' && $wo->verification_notes)
                            <div class="mt-2.5 cmms-alert cmms-alert--warn text-xs">
                                <span><strong>Catatan Revisi dari Planner:</strong> {{ $wo->verification_notes }}</span>
                            </div>
                        @endif
                    </div>

                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 shrink-0">
                        <div class="w-full sm:w-36">
                            <div class="flex justify-between text-xs mb-1.5">
                                <span class="cmms-text-muted">Progres</span>
                                <span class="cmms-num font-bold cmms-text-primary">{{ $wo->progress_percent }}%</span>
                            </div>
                            <div class="cmms-progress-track">
                                <div class="cmms-progress-fill {{ $wo->progress_percent >= 100 ? 'cmms-progress-fill--ok' : '' }}" style="width: {{ $wo->progress_percent }}%"></div>
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            @if(!in_array($wo->status, ['closed']))
                                <a href="{{ route('technician.work-orders.progress', $wo) }}" class="cmms-btn cmms-btn-primary flex-1 sm:flex-none">
                                    Update Progres
                                </a>
                            @endif
                            <a href="{{ route('work-orders.show', $wo) }}" class="cmms-btn cmms-btn-secondary">
                                Detail
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="p-8 text-center text-sm cmms-text-muted">Belum ada Work Order yang ditugaskan untuk filter ini.</div>
        @endforelse
    </div>
</div>

<!-- Preventive Schedule List -->
<div class="cmms-panel overflow-hidden">
    <div class="cmms-panel-header">
        <h2 class="text-sm font-bold cmms-text-primary">Jadwal Preventive Maintenance Rutin Anda</h2>
    </div>
    <div class="overflow-x-auto">
        <table class="cmms-table">
            <thead>
                <tr>
                    <th>Kode / Tugas</th>
                    <th>Mesin</th>
                    <th>Frekuensi</th>
                    <th>Jadwal Berikutnya</th>
                </tr>
            </thead>
            <tbody>
                @forelse($schedules as $sch)
                    <tr>
                        <td>
                            <div class="font-semibold cmms-text-primary">{{ $sch->title }}</div>
                            <div class="text-xs cmms-num cmms-text-muted mt-0.5">{{ $sch->schedule_code }}</div>
                        </td>
                        <td class="text-xs cmms-text-secondary">{{ $sch->machine->code }} ({{ $sch->machine->name }})</td>
                        <td class="text-xs cmms-text-secondary">{{ $sch->frequencyLabel() }}</td>
                        <td>
                            <span class="status-badge {{ $sch->isOverdue() ? 'status-badge--danger' : 'status-badge--neutral' }}">
                                {{ $sch->next_due_date->format('d M Y') }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="py-6 text-center text-xs cmms-text-muted">Tidak ada jadwal PM rutin aktif untuk akun Anda.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
