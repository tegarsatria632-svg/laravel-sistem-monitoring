@extends('layouts.app')

@section('title', 'Daftar Work Order')
@section('header', 'Daftar Work Order Maintenance & Overhaul')
@section('subheader', 'Monitor seluruh surat perintah kerja preventive, corrective, dan proyek overhaul')

@section('header-actions')
    <a href="{{ route('work-orders.create') }}" class="cmms-btn cmms-btn-primary">
        + Buat Work Order
    </a>
@endsection

@section('content')
<div class="cmms-panel overflow-hidden">
    <form method="GET" class="p-4 flex flex-wrap gap-3 items-center" style="background-color: var(--surface-subtle); border-bottom: 1px solid var(--border-default);">
        <label for="wo-type" class="sr-only">Filter tipe WO</label>
        <select id="wo-type" name="type" class="cmms-input !w-auto min-w-[180px]">
            <option value="">Semua Tipe</option>
            <option value="overhaul" @selected(request('type') === 'overhaul')>Proyek Overhaul</option>
            <option value="preventive" @selected(request('type') === 'preventive')>Preventive Maintenance</option>
            <option value="corrective" @selected(request('type') === 'corrective')>Corrective / Insidental</option>
        </select>
        <label for="wo-status" class="sr-only">Filter status WO</label>
        <select id="wo-status" name="status" class="cmms-input !w-auto min-w-[180px]">
            <option value="">Semua Status</option>
            @foreach(['pending_approval' => 'Menunggu Approval', 'scheduled' => 'Terjadwal', 'in_progress' => 'Sedang Dikerjakan', 'waiting_verification' => 'Menunggu Verifikasi', 'closed' => 'Closed', 'rejected' => 'Ditolak'] as $val => $lbl)
                <option value="{{ $val }}" @selected(request('status') === $val)>{{ $lbl }}</option>
            @endforeach
        </select>
        <button type="submit" class="cmms-btn cmms-btn-dark">Filter</button>
        @if(request()->hasAny(['type', 'status']))
            <a href="{{ route('work-orders.index') }}" class="cmms-btn cmms-btn-secondary">Reset</a>
        @endif
    </form>

    <div class="overflow-x-auto">
        <table class="cmms-table">
            <thead>
                <tr>
                    <th>No. WO &amp; Pekerjaan</th>
                    <th>Mesin / Tipe</th>
                    <th>Teknisi</th>
                    <th>Progres</th>
                    <th>Biaya Aktual</th>
                    <th>Status</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($workOrders as $wo)
                    <tr>
                        <td>
                            <a href="{{ route('work-orders.show', $wo) }}" class="font-bold cmms-text-primary hover:text-[var(--accent-text)]">{{ $wo->title }}</a>
                            <div class="text-xs cmms-num cmms-text-muted mt-0.5">{{ $wo->wo_number }} | Target {{ $wo->target_end_date->format('d M Y') }}</div>
                        </td>
                        <td>
                            <div class="text-xs font-semibold cmms-text-primary">{{ $wo->machine->code }} ({{ $wo->machine->name }})</div>
                            <div class="text-[11px] cmms-text-muted">{{ $wo->typeLabel() }}</div>
                        </td>
                        <td class="text-xs cmms-text-secondary">{{ $wo->assignedTechnician?->name ?? '-' }}</td>
                        <td class="w-36">
                            <div class="flex justify-between text-[11px] mb-1 cmms-num cmms-text-secondary"><span>{{ $wo->progress_percent }}%</span></div>
                            <div class="cmms-progress-track">
                                <div class="cmms-progress-fill {{ $wo->progress_percent >= 100 ? 'cmms-progress-fill--ok' : '' }}" style="width: {{ $wo->progress_percent }}%"></div>
                            </div>
                        </td>
                        <td class="cmms-num text-xs font-semibold cmms-text-primary">Rp {{ number_format($wo->total_cost, 0, ',', '.') }}</td>
                        <td>
                            <span class="status-badge {{ $wo->statusBadgeClass() }}">{{ $wo->statusLabel() }}</span>
                        </td>
                        <td class="text-right whitespace-nowrap">
                            <a href="{{ route('work-orders.show', $wo) }}" class="cmms-row-action cmms-text-accent">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="py-10 text-center">
                            <p class="text-sm cmms-text-muted">Belum ada Work Order yang cocok dengan filter.</p>
                            <div class="mt-3 flex justify-center gap-2">
                                @if(request()->hasAny(['type', 'status']))
                                    <a href="{{ route('work-orders.index') }}" class="cmms-btn cmms-btn-secondary">Reset Filter</a>
                                @endif
                                <a href="{{ route('work-orders.create') }}" class="cmms-btn cmms-btn-primary">+ Buat Work Order</a>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($workOrders->hasPages())
        <div class="px-5 py-3" style="border-top: 1px solid var(--border-subtle);">{{ $workOrders->links() }}</div>
    @endif
</div>
@endsection
