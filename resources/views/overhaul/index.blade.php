@extends('layouts.app')

@section('title', 'Proyek Overhaul Terjadwal')
@section('header', 'Proyek Overhaul Terjadwal & Work Order')
@section('subheader', 'Perencanaan overhaul besar beserta alokasi tim teknisi, target waktu, dan status approval manajer')

@section('header-actions')
    <a href="{{ route('overhaul.create') }}" class="px-4 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold shadow-sm">
        + Buat Proyek Overhaul
    </a>
@endsection

@section('content')
<div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
    <form method="GET" class="p-4 border-b border-slate-200 bg-slate-50/70 flex flex-wrap gap-3 items-center">
        <select name="status" class="px-3.5 py-2 rounded-lg border border-slate-300 bg-white text-sm">
            <option value="">Semua Status Proyek</option>
            @foreach(['pending_approval' => 'Menunggu Approval', 'approved' => 'Disetujui', 'in_progress' => 'Sedang Berjalan', 'waiting_verification' => 'Menunggu Verifikasi', 'completed' => 'Selesai', 'rejected' => 'Ditolak / Revisi'] as $val => $lbl)
                <option value="{{ $val }}" @selected(request('status') === $val)>{{ $lbl }}</option>
            @endforeach
        </select>
        <button type="submit" class="px-4 py-2 rounded-lg bg-slate-800 text-white text-sm font-medium cursor-pointer">Filter</button>
    </form>

    <div class="divide-y divide-slate-100">
        @forelse($projects as $project)
            <div class="p-5 hover:bg-slate-50/70 transition">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="font-mono text-xs font-bold text-blue-700 bg-blue-50 px-2 py-0.5 rounded">{{ $project->project_code }}</span>
                            <span class="px-2.5 py-0.5 text-xs font-semibold rounded-full border {{ $project->statusBadgeClass() }}">{{ $project->statusLabel() }}</span>
                            <span class="text-xs text-slate-500">{{ $project->machine->code }} — {{ $project->machine->name }}</span>
                        </div>
                        <a href="{{ route('overhaul.show', $project) }}" class="mt-1.5 block text-base font-bold text-slate-900 hover:text-blue-600">
                            {{ $project->title }}
                        </a>
                        <div class="mt-2 flex flex-wrap gap-x-5 gap-y-1 text-xs text-slate-600">
                            <span>Target Waktu: <strong>{{ $project->target_start_date->format('d M Y') }} – {{ $project->target_end_date->format('d M Y') }}</strong></span>
                            <span>Alokasi Tim: <strong>{{ $project->technicians->pluck('name')->join(', ') }}</strong></span>
                            <span>Estimasi: <strong>Rp {{ number_format($project->estimated_budget, 0, ',', '.') }}</strong></span>
                            <span>Aktual: <strong class="text-emerald-700">Rp {{ number_format($project->actual_cost, 0, ',', '.') }}</strong></span>
                        </div>
                    </div>
                    <div class="flex items-center gap-4 shrink-0">
                        <div class="w-40">
                            <div class="flex justify-between text-xs mb-1">
                                <span class="text-slate-500">Progres</span>
                                <span class="font-bold">{{ $project->progress_percent }}%</span>
                            </div>
                            <div class="h-2 bg-slate-100 rounded-full overflow-hidden">
                                <div class="h-full bg-blue-600 rounded-full" style="width: {{ $project->progress_percent }}%"></div>
                            </div>
                        </div>
                        <a href="{{ route('overhaul.show', $project) }}" class="px-3.5 py-2 rounded-lg border border-slate-300 hover:bg-slate-100 text-xs font-semibold text-slate-700">
                            Detail
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="p-8 text-center text-slate-500 text-sm">Belum ada proyek overhaul terjadwal.</div>
        @endforelse
    </div>
    <div class="px-5 py-3 border-t border-slate-100">{{ $projects->links() }}</div>
</div>
@endsection
