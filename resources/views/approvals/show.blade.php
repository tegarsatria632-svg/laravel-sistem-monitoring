@extends('layouts.app')

@section('title', 'Tinjau Approval '.$project->project_code)
@section('header', 'Tinjau Rencana & Estimasi Overhaul: '.$project->project_code)
@section('subheader', $project->title)

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <div class="lg:col-span-7 space-y-6">
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-4">
            <h2 class="text-base font-bold text-slate-900">Detail Rencana &amp; Estimasi Biaya</h2>
            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                <div class="p-3 rounded-xl bg-slate-50"><dt class="text-xs text-slate-500">Unit Mesin</dt><dd class="font-bold text-slate-900 mt-0.5">{{ $project->machine->code }} — {{ $project->machine->name }}</dd></div>
                <div class="p-3 rounded-xl bg-blue-50"><dt class="text-xs text-blue-600">Estimasi Anggaran (RAB)</dt><dd class="font-mono font-extrabold text-blue-900 text-base mt-0.5">Rp {{ number_format($project->estimated_budget, 0, ',', '.') }}</dd></div>
                <div class="p-3 rounded-xl bg-slate-50"><dt class="text-xs text-slate-500">Target Jadwal Pelaksanaan</dt><dd class="font-semibold text-slate-800 mt-0.5">{{ $project->target_start_date->format('d M Y') }} s/d {{ $project->target_end_date->format('d M Y') }}</dd></div>
                <div class="p-3 rounded-xl bg-slate-50"><dt class="text-xs text-slate-500">Diajukan Oleh</dt><dd class="font-semibold text-slate-800 mt-0.5">{{ $project->creator?->name }}</dd></div>
            </dl>
            <div>
                <div class="text-xs font-semibold uppercase text-slate-500 mb-1">Ruang Lingkup Pekerjaan</div>
                <p class="text-sm text-slate-700 leading-relaxed">{{ $project->scope_description }}</p>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs">
            <h2 class="text-sm font-bold text-slate-900 mb-3">Alokasi Teknisi &amp; Jam Kerja</h2>
            <div class="space-y-2">
                @foreach($project->technicians as $t)
                    <div class="flex items-center justify-between p-3 rounded-xl bg-slate-50 border border-slate-100 text-sm">
                        <div>
                            <div class="font-bold text-slate-900">{{ $t->name }}</div>
                            <div class="text-xs text-slate-500">{{ $t->pivot->role_in_project }} • {{ $t->specialization }}</div>
                        </div>
                        <span class="font-mono text-xs font-bold text-blue-700 bg-blue-100 px-2.5 py-1 rounded-full">{{ (int) $t->pivot->target_hours }} jam</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="lg:col-span-5 space-y-5">
        @if($project->status === 'pending_approval')
            <form method="POST" action="{{ route('approvals.approve', $project) }}" class="bg-emerald-50 rounded-2xl border-2 border-emerald-200 p-6 space-y-4">
                @csrf
                <h2 class="text-base font-bold text-emerald-900">Setujui Rencana &amp; Anggaran</h2>
                <p class="text-xs text-emerald-800">Menyetujui proyek ini akan langsung mengaktifkan Work Order overhaul agar dapat mulai dikerjakan oleh tim teknisi yang dialokasikan.</p>
                <div>
                    <label class="block text-xs font-semibold text-emerald-900 mb-1">Catatan Persetujuan (Opsional)</label>
                    <textarea name="approval_notes" rows="3" placeholder="Disetujui sesuai RAB. Koordinasikan jadwal shutdown dengan operasional." class="w-full px-3.5 py-2 rounded-xl border border-emerald-300 bg-white text-sm"></textarea>
                </div>
                <button type="submit" class="w-full py-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm shadow-sm cursor-pointer">
                    ✓ Approve Proyek Overhaul
                </button>
            </form>

            <form method="POST" action="{{ route('approvals.reject', $project) }}" class="bg-rose-50 rounded-2xl border border-rose-200 p-6 space-y-4">
                @csrf
                <h2 class="text-base font-bold text-rose-900">Tolak / Minta Revisi RAB</h2>
                <div>
                    <label class="block text-xs font-semibold text-rose-900 mb-1">Alasan Penolakan / Arahan Revisi *</label>
                    <textarea name="approval_notes" rows="3" required placeholder="Jelaskan penyesuaian anggaran atau jadwal yang diminta..." class="w-full px-3.5 py-2 rounded-xl border border-rose-300 bg-white text-sm"></textarea>
                </div>
                <button type="submit" class="w-full py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-bold text-sm cursor-pointer">
                    ✕ Tolak &amp; Kembalikan ke Planner
                </button>
            </form>
        @else
            <div class="bg-white rounded-2xl border border-slate-200 p-6">
                <div class="text-sm font-bold text-slate-900">Proyek ini sudah diputuskan</div>
                <div class="mt-2"><span class="px-2.5 py-1 text-xs font-semibold rounded-full border {{ $project->statusBadgeClass() }}">{{ $project->statusLabel() }}</span></div>
                <p class="mt-3 text-xs text-slate-600">{{ $project->approval_notes }}</p>
            </div>
        @endif
    </div>
</div>
@endsection
