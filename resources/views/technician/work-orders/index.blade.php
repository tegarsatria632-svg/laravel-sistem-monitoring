@extends('layouts.app')

@section('title', 'Daftar Jadwal & Work Order Teknisi')
@section('header', 'Lihat Daftar Jadwal & Work Order')
@section('subheader', 'Daftar penugasan Work Order maintenance, proyek overhaul, dan jadwal preventive rutin Anda')

@section('header-actions')
    <a href="{{ route('technician.spareparts.index') }}" class="px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold shadow-sm">
        + Catat Pemakaian Sparepart
    </a>
@endsection

@section('content')
<!-- KPI Strip -->
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded-2xl p-4 border border-slate-200">
        <div class="text-xs font-semibold text-slate-500">WO Aktif / Terjadwal</div>
        <div class="mt-1 text-2xl font-extrabold text-blue-700">{{ $stats['active'] }}</div>
    </div>
    <div class="bg-white rounded-2xl p-4 border border-slate-200">
        <div class="text-xs font-semibold text-slate-500">Menunggu Verifikasi</div>
        <div class="mt-1 text-2xl font-extrabold text-purple-700">{{ $stats['waiting'] }}</div>
    </div>
    <div class="bg-white rounded-2xl p-4 border border-slate-200">
        <div class="text-xs font-semibold text-slate-500">WO Selesai (Closed)</div>
        <div class="mt-1 text-2xl font-extrabold text-emerald-700">{{ $stats['closed'] }}</div>
    </div>
    <div class="bg-white rounded-2xl p-4 border border-slate-200">
        <div class="text-xs font-semibold text-slate-500">Jadwal PM Rutin</div>
        <div class="mt-1 text-2xl font-extrabold text-slate-900">{{ $stats['schedules'] }}</div>
    </div>
</div>

<!-- Work Order Cards -->
<div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden mb-6">
    <div class="px-5 py-4 border-b border-slate-200 flex flex-wrap items-center justify-between gap-3">
        <h2 class="text-base font-bold text-slate-900">Work Order Ditugaskan ke Anda</h2>
        <form method="GET" class="flex items-center gap-2">
            <select name="status" onchange="this.form.submit()" class="px-3 py-1.5 rounded-lg border border-slate-300 text-xs bg-white">
                <option value="">Semua Status</option>
                <option value="scheduled" @selected(request('status') === 'scheduled')>Terjadwal</option>
                <option value="in_progress" @selected(request('status') === 'in_progress')>Sedang Dikerjakan</option>
                <option value="waiting_verification" @selected(request('status') === 'waiting_verification')>Menunggu Verifikasi</option>
                <option value="closed" @selected(request('status') === 'closed')>Closed</option>
            </select>
        </form>
    </div>

    <div class="divide-y divide-slate-100">
        @forelse($workOrders as $wo)
            <div class="p-5 hover:bg-slate-50/70 transition">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="font-mono text-xs font-bold text-blue-700 bg-blue-50 px-2 py-0.5 rounded">{{ $wo->wo_number }}</span>
                            <span class="px-2.5 py-0.5 text-xs font-semibold rounded-full border {{ $wo->statusBadgeClass() }}">{{ $wo->statusLabel() }}</span>
                            <span class="px-2 py-0.5 text-[11px] font-semibold rounded uppercase {{ $wo->priorityBadgeClass() }}">{{ $wo->priority }}</span>
                            <span class="text-xs text-slate-500">{{ $wo->typeLabel() }}</span>
                        </div>
                        <a href="{{ route('work-orders.show', $wo) }}" class="mt-1.5 block text-base font-bold text-slate-900 hover:text-blue-600">{{ $wo->title }}</a>
                        <div class="mt-1 text-xs text-slate-600">
                            Mesin: <strong>{{ $wo->machine->code }} — {{ $wo->machine->name }}</strong> ({{ $wo->machine->location }}) •
                            Target Selesai: <strong>{{ $wo->target_end_date->format('d M Y') }}</strong>
                        </div>
                        @if($wo->verification_status === 'revision_needed' && $wo->verification_notes)
                            <div class="mt-2 p-2.5 rounded-lg bg-amber-50 border border-amber-200 text-xs text-amber-900">
                                <strong>Catatan Revisi dari Planner:</strong> {{ $wo->verification_notes }}
                            </div>
                        @endif
                    </div>

                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 shrink-0">
                        <div class="w-36">
                            <div class="flex justify-between text-xs mb-1">
                                <span class="text-slate-500">Progres</span>
                                <span class="font-bold">{{ $wo->progress_percent }}%</span>
                            </div>
                            <div class="h-2 bg-slate-100 rounded-full overflow-hidden">
                                <div class="h-full {{ $wo->progress_percent >= 100 ? 'bg-emerald-500' : 'bg-blue-600' }}" style="width: {{ $wo->progress_percent }}%"></div>
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            @if(!in_array($wo->status, ['closed']))
                                <a href="{{ route('technician.work-orders.progress', $wo) }}" class="px-3.5 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold">
                                    Update Progres
                                </a>
                            @endif
                            <a href="{{ route('work-orders.show', $wo) }}" class="px-3 py-2 rounded-lg border border-slate-300 hover:bg-slate-100 text-xs font-semibold text-slate-700">
                                Detail
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="p-8 text-center text-sm text-slate-500">Belum ada Work Order yang ditugaskan kepada Anda.</div>
        @endforelse
    </div>
</div>

<!-- Preventive Schedule List -->
<div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
    <div class="px-5 py-4 border-b border-slate-200">
        <h2 class="text-sm font-bold text-slate-900">Jadwal Preventive Maintenance Rutin Anda</h2>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                <tr>
                    <th class="px-5 py-3">Kode / Tugas</th>
                    <th class="px-5 py-3">Mesin</th>
                    <th class="px-5 py-3">Frekuensi</th>
                    <th class="px-5 py-3">Jadwal Berikutnya</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($schedules as $sch)
                    <tr>
                        <td class="px-5 py-3">
                            <div class="font-semibold text-slate-900">{{ $sch->title }}</div>
                            <div class="text-xs font-mono text-slate-500">{{ $sch->schedule_code }}</div>
                        </td>
                        <td class="px-5 py-3 text-xs">{{ $sch->machine->code }} — {{ $sch->machine->name }}</td>
                        <td class="px-5 py-3 text-xs">{{ $sch->frequencyLabel() }}</td>
                        <td class="px-5 py-3">
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{ $sch->isOverdue() ? 'bg-rose-100 text-rose-700' : 'bg-sky-100 text-sky-700' }}">
                                {{ $sch->next_due_date->format('d M Y') }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-5 py-6 text-center text-xs text-slate-500">Tidak ada jadwal PM rutin aktif.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
