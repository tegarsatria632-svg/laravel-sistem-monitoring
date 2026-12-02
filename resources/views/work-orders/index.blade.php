@extends('layouts.app')

@section('title', 'Daftar Work Order')
@section('header', 'Daftar Work Order Maintenance & Overhaul')
@section('subheader', 'Monitor seluruh surat perintah kerja preventive, corrective, dan proyek overhaul')

@section('header-actions')
    <a href="{{ route('work-orders.create') }}" class="px-4 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold shadow-sm">
        + Buat Work Order
    </a>
@endsection

@section('content')
<div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
    <form method="GET" class="p-4 border-b border-slate-200 bg-slate-50/70 flex flex-wrap gap-3 items-center">
        <select name="type" class="px-3.5 py-2 rounded-lg border border-slate-300 bg-white text-sm">
            <option value="">Semua Tipe</option>
            <option value="overhaul" @selected(request('type') === 'overhaul')>Proyek Overhaul</option>
            <option value="preventive" @selected(request('type') === 'preventive')>Preventive Maintenance</option>
            <option value="corrective" @selected(request('type') === 'corrective')>Corrective / Insidental</option>
        </select>
        <select name="status" class="px-3.5 py-2 rounded-lg border border-slate-300 bg-white text-sm">
            <option value="">Semua Status</option>
            @foreach(['pending_approval' => 'Menunggu Approval', 'scheduled' => 'Terjadwal', 'in_progress' => 'Sedang Dikerjakan', 'waiting_verification' => 'Menunggu Verifikasi', 'closed' => 'Closed', 'rejected' => 'Ditolak'] as $val => $lbl)
                <option value="{{ $val }}" @selected(request('status') === $val)>{{ $lbl }}</option>
            @endforeach
        </select>
        <button type="submit" class="px-4 py-2 rounded-lg bg-slate-800 text-white text-sm font-medium cursor-pointer">Filter</button>
    </form>

    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                <tr>
                    <th class="px-5 py-3.5">No. WO &amp; Pekerjaan</th>
                    <th class="px-5 py-3.5">Mesin / Tipe</th>
                    <th class="px-5 py-3.5">Teknisi</th>
                    <th class="px-5 py-3.5">Progres</th>
                    <th class="px-5 py-3.5">Biaya Aktual</th>
                    <th class="px-5 py-3.5">Status</th>
                    <th class="px-5 py-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($workOrders as $wo)
                    <tr class="hover:bg-slate-50/70">
                        <td class="px-5 py-3.5">
                            <a href="{{ route('work-orders.show', $wo) }}" class="font-bold text-slate-900 hover:text-blue-600">{{ $wo->title }}</a>
                            <div class="text-xs font-mono text-slate-500">{{ $wo->wo_number }} • Target {{ $wo->target_end_date->format('d M Y') }}</div>
                        </td>
                        <td class="px-5 py-3.5">
                            <div class="text-xs font-semibold text-slate-800">{{ $wo->machine->code }} — {{ $wo->machine->name }}</div>
                            <div class="text-[11px] text-slate-500">{{ $wo->typeLabel() }}</div>
                        </td>
                        <td class="px-5 py-3.5 text-xs text-slate-700">{{ $wo->assignedTechnician?->name ?? '-' }}</td>
                        <td class="px-5 py-3.5 w-36">
                            <div class="flex justify-between text-[11px] mb-1"><span>{{ $wo->progress_percent }}%</span></div>
                            <div class="h-1.5 bg-slate-100 rounded-full overflow-hidden">
                                <div class="h-full bg-blue-600 rounded-full" style="width: {{ $wo->progress_percent }}%"></div>
                            </div>
                        </td>
                        <td class="px-5 py-3.5 font-mono text-xs font-semibold text-slate-800">Rp {{ number_format($wo->total_cost, 0, ',', '.') }}</td>
                        <td class="px-5 py-3.5">
                            <span class="px-2.5 py-0.5 text-xs font-semibold rounded-full border {{ $wo->statusBadgeClass() }}">{{ $wo->statusLabel() }}</span>
                        </td>
                        <td class="px-5 py-3.5 text-right">
                            <a href="{{ route('work-orders.show', $wo) }}" class="text-xs font-semibold text-blue-600 hover:underline">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-5 py-8 text-center text-slate-500">Belum ada Work Order.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-5 py-3 border-t border-slate-100">{{ $workOrders->links() }}</div>
</div>
@endsection
