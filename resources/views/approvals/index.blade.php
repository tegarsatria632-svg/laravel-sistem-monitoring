@extends('layouts.app')

@section('title', 'Approval Rencana & Estimasi Proyek Overhaul')
@section('header', 'Approval Rencana & Estimasi Proyek Overhaul')
@section('subheader', 'Otorisasi Manajer Operasional untuk persetujuan ruang lingkup, jadwal shutdown, tim teknisi, dan RAB overhaul')

@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-200 bg-amber-50/70">
            <h2 class="text-base font-bold text-slate-900">Menunggu Persetujuan Anda ({{ $pendingProjects->count() }})</h2>
            <p class="text-xs text-slate-600">Proyek overhaul tidak dapat dieksekusi teknisi sebelum mendapatkan persetujuan Manajer Operasional</p>
        </div>

        <div class="divide-y divide-slate-200">
            @forelse($pendingProjects as $project)
                <div class="p-5 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="font-mono text-xs font-bold text-amber-800 bg-amber-100 px-2 py-0.5 rounded">{{ $project->project_code }}</span>
                            <span class="text-xs font-semibold text-slate-700">{{ $project->machine->code }} — {{ $project->machine->name }}</span>
                            <span class="px-2 py-0.5 rounded text-[11px] font-bold uppercase bg-rose-100 text-rose-700">{{ $project->priority }}</span>
                        </div>
                        <h3 class="mt-1.5 text-base font-bold text-slate-900">{{ $project->title }}</h3>
                        <p class="mt-1 text-xs text-slate-600 line-clamp-2">{{ $project->scope_description }}</p>
                        <div class="mt-2 flex flex-wrap gap-x-5 gap-y-1 text-xs text-slate-600">
                            <span>Jadwal: <strong>{{ $project->target_start_date->format('d M Y') }} – {{ $project->target_end_date->format('d M Y') }}</strong></span>
                            <span>Estimasi RAB: <strong class="text-blue-700">Rp {{ number_format($project->estimated_budget, 0, ',', '.') }}</strong></span>
                            <span>Alokasi Tim: <strong>{{ $project->technicians->count() }} Teknisi</strong></span>
                            <span>Diajukan oleh: <strong>{{ $project->creator?->name }}</strong></span>
                        </div>
                    </div>
                    <div class="shrink-0">
                        <a href="{{ route('approvals.show', $project) }}" class="inline-flex items-center px-4 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold shadow-sm">
                            Tinjau &amp; Putuskan →
                        </a>
                    </div>
                </div>
            @empty
                <div class="p-8 text-center text-sm text-slate-500">Semua rencana proyek overhaul telah ditinjau.</div>
            @endforelse
        </div>
    </div>

    <!-- Approval History -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-200">
            <h2 class="text-sm font-bold text-slate-900">Riwayat Keputusan Approval Overhaul</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="px-5 py-3">Proyek</th>
                        <th class="px-5 py-3">Mesin</th>
                        <th class="px-5 py-3">Estimasi RAB</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3">Tanggal Keputusan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($reviewedProjects as $rev)
                        <tr>
                            <td class="px-5 py-3">
                                <a href="{{ route('overhaul.show', $rev) }}" class="font-bold text-slate-900 hover:text-blue-600">{{ $rev->project_code }} — {{ $rev->title }}</a>
                                @if($rev->approval_notes)
                                    <div class="text-xs text-slate-500 mt-0.5">{{ $rev->approval_notes }}</div>
                                @endif
                            </td>
                            <td class="px-5 py-3 text-xs">{{ $rev->machine->code }}</td>
                            <td class="px-5 py-3 font-mono text-xs font-bold">Rp {{ number_format($rev->estimated_budget, 0, ',', '.') }}</td>
                            <td class="px-5 py-3"><span class="px-2.5 py-0.5 text-xs font-semibold rounded-full border {{ $rev->statusBadgeClass() }}">{{ $rev->statusLabel() }}</span></td>
                            <td class="px-5 py-3 text-xs text-slate-500">{{ $rev->approved_at?->format('d M Y H:i') ?? '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
