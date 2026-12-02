@extends('layouts.app')

@section('title', 'Laporan Histori Maintenance & Overhaul')
@section('header', 'Laporan Histori Maintenance & Overhaul (PDF / Excel)')
@section('subheader', 'Filter riwayat pemeliharaan mesin, proyek overhaul, pemakaian sparepart, dan temuan insidental lalu ekspor ke PDF atau Excel')

@section('header-actions')
    <a href="{{ route('reports.pdf', request()->query()) }}" class="cmms-btn cmms-btn-danger">
        Unduh PDF
    </a>
    <a href="{{ route('reports.excel', request()->query()) }}" class="cmms-btn cmms-btn-ok">
        Unduh Excel (.xlsx)
    </a>
@endsection

@section('content')
<!-- Filter Bar -->
<form method="GET" class="cmms-panel p-4 mb-5 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3 items-end">
    <div>
        <label for="rep-machine" class="cmms-label">Mesin</label>
        <select id="rep-machine" name="machine_id" class="cmms-input text-xs">
            <option value="">Semua Mesin</option>
            @foreach($machines as $m)
                <option value="{{ $m->id }}" @selected(($filters['machine_id'] ?? '') == $m->id)>{{ $m->code }} ({{ $m->name }})</option>
            @endforeach
        </select>
    </div>
    <div>
        <label for="rep-type" class="cmms-label">Tipe Pekerjaan</label>
        <select id="rep-type" name="type" class="cmms-input text-xs">
            <option value="">Semua Tipe</option>
            <option value="overhaul" @selected(($filters['type'] ?? '') === 'overhaul')>Proyek Overhaul</option>
            <option value="preventive" @selected(($filters['type'] ?? '') === 'preventive')>Preventive</option>
            <option value="corrective" @selected(($filters['type'] ?? '') === 'corrective')>Corrective</option>
        </select>
    </div>
    <div>
        <label for="rep-status" class="cmms-label">Status WO</label>
        <select id="rep-status" name="status" class="cmms-input text-xs">
            <option value="">Semua Status</option>
            @foreach(['pending_approval' => 'Menunggu Approval', 'scheduled' => 'Terjadwal', 'in_progress' => 'Berjalan', 'waiting_verification' => 'Menunggu Verifikasi', 'closed' => 'Closed'] as $v => $l)
                <option value="{{ $v }}" @selected(($filters['status'] ?? '') === $v)>{{ $l }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label for="rep-from" class="cmms-label">Dari Tanggal</label>
        <input id="rep-from" type="date" name="date_from" value="{{ $filters['date_from'] ?? '' }}" class="cmms-input text-xs">
    </div>
    <div>
        <label for="rep-to" class="cmms-label">Sampai Tanggal</label>
        <input id="rep-to" type="date" name="date_to" value="{{ $filters['date_to'] ?? '' }}" class="cmms-input text-xs">
    </div>
    <div class="flex gap-2">
        <button type="submit" class="cmms-btn cmms-btn-dark flex-1">Terapkan</button>
        <a href="{{ route('reports.index') }}" class="cmms-btn cmms-btn-secondary">Reset</a>
    </div>
</form>

<!-- Ruled Summary Ledger -->
<section aria-label="Ringkasan laporan" class="cmms-panel mb-5 overflow-hidden">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 divide-y sm:divide-y-0 lg:divide-x cmms-divider-strong">
        <div class="p-4">
            <div class="text-xs font-semibold uppercase tracking-wide cmms-text-muted">Total Work Order</div>
            <div class="mt-1.5 text-2xl font-bold cmms-num cmms-text-primary">{{ $summary['total_wo'] }} <span class="text-xs font-sans font-semibold" style="color: var(--status-ok-fg);">({{ $summary['closed_wo'] }} Closed)</span></div>
        </div>
        <div class="p-4">
            <div class="text-xs font-semibold uppercase tracking-wide cmms-text-muted">Total Estimasi Biaya</div>
            <div class="mt-1.5 text-lg font-bold cmms-num cmms-text-primary">Rp {{ number_format($summary['total_estimated_cost'], 0, ',', '.') }}</div>
        </div>
        <div class="p-4">
            <div class="text-xs font-semibold uppercase tracking-wide cmms-text-muted">Total Realisasi Biaya</div>
            <div class="mt-1.5 text-lg font-bold cmms-num" style="color: var(--status-ok-fg);">Rp {{ number_format($summary['total_actual_cost'], 0, ',', '.') }}</div>
        </div>
        <div class="p-4">
            <div class="text-xs font-semibold uppercase tracking-wide cmms-text-muted">Temuan Insidental</div>
            <div class="mt-1.5 text-2xl font-bold cmms-num" style="color: var(--status-danger-fg);">{{ $summary['total_findings'] }}</div>
        </div>
    </div>
</section>

<!-- Preview Table -->
<div class="cmms-panel overflow-hidden mb-5">
    <div class="cmms-panel-header">
        <h2 class="text-sm font-bold cmms-text-primary">Pratinjau Histori Work Order &amp; Maintenance ({{ $workOrders->count() }} data)</h2>
    </div>
    <div class="overflow-x-auto">
        <table class="cmms-table">
            <thead>
                <tr>
                    <th>No. WO</th>
                    <th>Mesin &amp; Pekerjaan</th>
                    <th>Tipe</th>
                    <th>Teknisi</th>
                    <th>Progres / Status</th>
                    <th class="text-right">Biaya Aktual</th>
                </tr>
            </thead>
            <tbody>
                @forelse($workOrders as $wo)
                    <tr>
                        <td><span class="cmms-mono-code">{{ $wo->wo_number }}</span></td>
                        <td>
                            <div class="text-xs font-bold cmms-text-primary">{{ $wo->title }}</div>
                            <div class="text-[11px] cmms-text-muted mt-0.5">{{ $wo->machine->code }} ({{ $wo->machine->name }})</div>
                        </td>
                        <td class="text-xs cmms-text-secondary">{{ $wo->typeLabel() }}</td>
                        <td class="text-xs cmms-text-secondary">{{ $wo->assignedTechnician?->name ?? '-' }}</td>
                        <td>
                            <span class="status-badge {{ $wo->statusBadgeClass() }}">{{ $wo->statusLabel() }} ({{ $wo->progress_percent }}%)</span>
                        </td>
                        <td class="text-right cmms-num text-xs font-bold cmms-text-primary">Rp {{ number_format($wo->total_cost, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="py-8 text-center text-xs cmms-text-muted">Tidak ada data Work Order yang sesuai dengan filter.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Sparepart Cost Breakdown -->
<div class="cmms-panel overflow-hidden">
    <div class="cmms-panel-header flex flex-wrap items-center justify-between gap-2">
        <h2 class="text-sm font-bold cmms-text-primary">Rekap Pemakaian Sparepart &amp; Biaya ({{ $sparepartUsages->count() }} transaksi)</h2>
        <span class="cmms-num text-xs font-bold" style="color: var(--status-ok-fg);">Total: Rp {{ number_format($summary['total_sparepart_cost'], 0, ',', '.') }}</span>
    </div>
    <div class="overflow-x-auto">
        <table class="cmms-table">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>No. WO</th>
                    <th>Sparepart</th>
                    <th>Qty</th>
                    <th class="text-right">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @forelse($sparepartUsages as $u)
                    <tr>
                        <td class="text-xs cmms-text-secondary">{{ $u->usage_date->format('d M Y') }}</td>
                        <td><span class="cmms-mono-code">{{ $u->workOrder->wo_number }}</span></td>
                        <td class="text-xs cmms-text-primary">{{ $u->sparepart->code }} ({{ $u->sparepart->name }})</td>
                        <td class="text-xs cmms-num cmms-text-secondary">{{ $u->quantity }} {{ $u->sparepart->unit }}</td>
                        <td class="text-right cmms-num text-xs font-bold cmms-text-primary">Rp {{ number_format($u->subtotal, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="py-8 text-center text-xs cmms-text-muted">Belum ada pemakaian sparepart untuk rentang laporan ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
