@extends('layouts.app')

@section('title', 'Laporan Histori Maintenance & Overhaul')
@section('header', 'Cetak Laporan Histori Maintenance & Overhaul (PDF/Excel)')
@section('subheader', 'Filter riwayat pemeliharaan mesin, proyek overhaul, pemakaian sparepart, dan temuan insidental lalu ekspor ke PDF atau Excel (.xlsx)')

@section('header-actions')
    <a href="{{ route('reports.pdf', request()->query()) }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold shadow-sm">
        <span>Unduh PDF</span>
    </a>
    <a href="{{ route('reports.excel', request()->query()) }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-sm">
        <span>Unduh Excel (.xlsx)</span>
    </a>
@endsection

@section('content')
<!-- Filter Bar -->
<form method="GET" class="bg-white rounded-2xl border border-slate-200 p-4 mb-6 shadow-xs grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3 items-end">
    <div>
        <label class="block text-[11px] font-semibold text-slate-500 mb-1">Mesin</label>
        <select name="machine_id" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs">
            <option value="">Semua Mesin</option>
            @foreach($machines as $m)
                <option value="{{ $m->id }}" @selected(($filters['machine_id'] ?? '') == $m->id)>{{ $m->code }} — {{ $m->name }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-[11px] font-semibold text-slate-500 mb-1">Tipe Pekerjaan</label>
        <select name="type" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs">
            <option value="">Semua Tipe</option>
            <option value="overhaul" @selected(($filters['type'] ?? '') === 'overhaul')>Proyek Overhaul</option>
            <option value="preventive" @selected(($filters['type'] ?? '') === 'preventive')>Preventive</option>
            <option value="corrective" @selected(($filters['type'] ?? '') === 'corrective')>Corrective</option>
        </select>
    </div>
    <div>
        <label class="block text-[11px] font-semibold text-slate-500 mb-1">Status WO</label>
        <select name="status" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs">
            <option value="">Semua Status</option>
            @foreach(['pending_approval' => 'Menunggu Approval', 'scheduled' => 'Terjadwal', 'in_progress' => 'Berjalan', 'waiting_verification' => 'Menunggu Verifikasi', 'closed' => 'Closed'] as $v => $l)
                <option value="{{ $v }}" @selected(($filters['status'] ?? '') === $v)>{{ $l }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-[11px] font-semibold text-slate-500 mb-1">Dari Tanggal</label>
        <input type="date" name="date_from" value="{{ $filters['date_from'] ?? '' }}" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs">
    </div>
    <div>
        <label class="block text-[11px] font-semibold text-slate-500 mb-1">Sampai Tanggal</label>
        <input type="date" name="date_to" value="{{ $filters['date_to'] ?? '' }}" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs">
    </div>
    <div class="flex gap-2">
        <button type="submit" class="flex-1 py-2 rounded-lg bg-slate-800 hover:bg-slate-900 text-white text-xs font-semibold cursor-pointer">Terapkan</button>
        <a href="{{ route('reports.index') }}" class="px-3 py-2 rounded-lg border border-slate-300 text-xs text-slate-600 hover:bg-slate-50">Reset</a>
    </div>
</form>

<!-- Summary Strip -->
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded-2xl p-4 border border-slate-200">
        <div class="text-xs text-slate-500">Total Work Order</div>
        <div class="mt-1 text-2xl font-extrabold text-slate-900">{{ $summary['total_wo'] }} <span class="text-xs font-semibold text-emerald-600">({{ $summary['closed_wo'] }} Closed)</span></div>
    </div>
    <div class="bg-white rounded-2xl p-4 border border-slate-200">
        <div class="text-xs text-slate-500">Total Estimasi Biaya</div>
        <div class="mt-1 text-xl font-extrabold text-blue-700 font-mono">Rp {{ number_format($summary['total_estimated_cost'], 0, ',', '.') }}</div>
    </div>
    <div class="bg-white rounded-2xl p-4 border border-slate-200">
        <div class="text-xs text-slate-500">Total Realisasi Biaya</div>
        <div class="mt-1 text-xl font-extrabold text-emerald-700 font-mono">Rp {{ number_format($summary['total_actual_cost'], 0, ',', '.') }}</div>
    </div>
    <div class="bg-white rounded-2xl p-4 border border-slate-200">
        <div class="text-xs text-slate-500">Temuan Insidental</div>
        <div class="mt-1 text-2xl font-extrabold text-rose-700">{{ $summary['total_findings'] }}</div>
    </div>
</div>

<!-- Preview Table -->
<div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden mb-6">
    <div class="px-5 py-4 border-b border-slate-200">
        <h2 class="text-sm font-bold text-slate-900">Pratinjau Histori Work Order &amp; Maintenance ({{ $workOrders->count() }} data)</h2>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                <tr>
                    <th class="px-4 py-3">No. WO</th>
                    <th class="px-4 py-3">Mesin &amp; Pekerjaan</th>
                    <th class="px-4 py-3">Tipe</th>
                    <th class="px-4 py-3">Teknisi</th>
                    <th class="px-4 py-3">Progres / Status</th>
                    <th class="px-4 py-3 text-right">Biaya Aktual</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($workOrders as $wo)
                    <tr>
                        <td class="px-4 py-3 font-mono text-xs font-bold text-blue-700">{{ $wo->wo_number }}</td>
                        <td class="px-4 py-3">
                            <div class="text-xs font-bold text-slate-900">{{ $wo->title }}</div>
                            <div class="text-[11px] text-slate-500">{{ $wo->machine->code }} — {{ $wo->machine->name }}</div>
                        </td>
                        <td class="px-4 py-3 text-xs">{{ $wo->typeLabel() }}</td>
                        <td class="px-4 py-3 text-xs">{{ $wo->assignedTechnician?->name ?? '-' }}</td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold border {{ $wo->statusBadgeClass() }}">{{ $wo->statusLabel() }} ({{ $wo->progress_percent }}%)</span>
                        </td>
                        <td class="px-4 py-3 text-right font-mono text-xs font-bold">Rp {{ number_format($wo->total_cost, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-6 text-center text-xs text-slate-500">Tidak ada data sesuai filter.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Sparepart Cost Breakdown -->
<div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
    <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
        <h2 class="text-sm font-bold text-slate-900">Rekap Pemakaian Sparepart &amp; Biaya ({{ $sparepartUsages->count() }} transaksi)</h2>
        <span class="font-mono text-xs font-bold text-emerald-700">Total: Rp {{ number_format($summary['total_sparepart_cost'], 0, ',', '.') }}</span>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                <tr>
                    <th class="px-4 py-3">Tanggal</th>
                    <th class="px-4 py-3">No. WO</th>
                    <th class="px-4 py-3">Sparepart</th>
                    <th class="px-4 py-3">Qty</th>
                    <th class="px-4 py-3 text-right">Subtotal</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($sparepartUsages as $u)
                    <tr>
                        <td class="px-4 py-3 text-xs">{{ $u->usage_date->format('d M Y') }}</td>
                        <td class="px-4 py-3 font-mono text-xs font-semibold text-blue-700">{{ $u->workOrder->wo_number }}</td>
                        <td class="px-4 py-3 text-xs">{{ $u->sparepart->code }} — {{ $u->sparepart->name }}</td>
                        <td class="px-4 py-3 text-xs font-mono">{{ $u->quantity }} {{ $u->sparepart->unit }}</td>
                        <td class="px-4 py-3 text-right font-mono text-xs font-bold">Rp {{ number_format($u->subtotal, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-6 text-center text-xs text-slate-500">Belum ada pemakaian sparepart.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
