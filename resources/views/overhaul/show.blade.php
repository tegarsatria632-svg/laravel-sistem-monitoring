@extends('layouts.app')

@section('title', 'Detail Proyek '.$project->project_code)
@section('header', $project->project_code.' — '.$project->title)
@section('subheader', $project->machine->code.' '.$project->machine->name.' • Target '.$project->target_start_date->format('d M Y').' s/d '.$project->target_end_date->format('d M Y'))

@section('header-actions')
    @if(auth()->user()->isManajer() && $project->status === 'pending_approval')
        <a href="{{ route('approvals.show', $project) }}" class="px-4 py-2 rounded-lg bg-amber-500 hover:bg-amber-600 text-slate-950 text-xs font-bold">Proses Approval</a>
    @endif
    <a href="{{ auth()->user()->isAdmin() ? route('overhaul.index') : route('dashboard') }}" class="px-3.5 py-2 rounded-lg bg-slate-800 text-white text-xs font-semibold">Kembali</a>
@endsection

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <!-- Left Summary -->
    <div class="lg:col-span-4 space-y-6">
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs space-y-4">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase text-slate-500">Status Proyek</span>
                <span class="px-2.5 py-1 text-xs font-semibold rounded-full border {{ $project->statusBadgeClass() }}">{{ $project->statusLabel() }}</span>
            </div>

            <div>
                <div class="flex justify-between text-xs mb-1">
                    <span class="text-slate-600 font-medium">Progres Keseluruhan</span>
                    <span class="font-bold text-slate-900">{{ $project->progress_percent }}%</span>
                </div>
                <div class="h-3 bg-slate-100 rounded-full overflow-hidden">
                    <div class="h-full bg-blue-600 rounded-full" style="width: {{ $project->progress_percent }}%"></div>
                </div>
            </div>

            <dl class="space-y-2 text-sm pt-2 border-t border-slate-100">
                <div class="flex justify-between"><dt class="text-slate-500">Estimasi Anggaran</dt><dd class="font-mono font-bold">Rp {{ number_format($project->estimated_budget, 0, ',', '.') }}</dd></div>
                <div class="flex justify-between"><dt class="text-slate-500">Realisasi Biaya</dt><dd class="font-mono font-bold text-emerald-700">Rp {{ number_format($project->actual_cost, 0, ',', '.') }}</dd></div>
                <div class="flex justify-between"><dt class="text-slate-500">Target Mulai</dt><dd>{{ $project->target_start_date->format('d M Y') }}</dd></div>
                <div class="flex justify-between"><dt class="text-slate-500">Target Selesai</dt><dd>{{ $project->target_end_date->format('d M Y') }}</dd></div>
                <div class="flex justify-between"><dt class="text-slate-500">Planner</dt><dd>{{ $project->creator?->name ?? '-' }}</dd></div>
                <div class="flex justify-between"><dt class="text-slate-500">Approver</dt><dd>{{ $project->approver?->name ?? 'Menunggu' }}</dd></div>
            </dl>

            @if($project->approval_notes)
                <div class="p-3 rounded-xl {{ $project->status === 'rejected' ? 'bg-rose-50 border border-rose-200 text-rose-800' : 'bg-emerald-50 border border-emerald-200 text-emerald-800' }} text-xs">
                    <div class="font-bold mb-0.5">Catatan Manajer Operasional:</div>
                    <div>{{ $project->approval_notes }}</div>
                </div>
            @endif
        </div>

        <!-- Alokasi Teknisi -->
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
            <h3 class="text-sm font-bold text-slate-900 mb-3">Alokasi Tim Teknisi ({{ $project->technicians->count() }})</h3>
            <div class="space-y-2.5">
                @foreach($project->technicians as $tech)
                    <div class="flex items-center justify-between p-2.5 rounded-xl bg-slate-50 border border-slate-100">
                        <div>
                            <div class="text-xs font-bold text-slate-900">{{ $tech->name }}</div>
                            <div class="text-[11px] text-slate-500">{{ $tech->pivot->role_in_project }}</div>
                        </div>
                        <span class="text-xs font-mono font-semibold text-blue-700 bg-blue-50 px-2 py-0.5 rounded">{{ (int) $tech->pivot->target_hours }} jam</span>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Resubmit form if rejected (Admin only) -->
        @if(auth()->user()->isAdmin() && $project->status === 'rejected')
            <div class="bg-amber-50 rounded-2xl border border-amber-200 p-5">
                <h3 class="text-sm font-bold text-amber-900 mb-2">Ajukan Ulang Revisi Proyek</h3>
                <form method="POST" action="{{ route('overhaul.resubmit', $project) }}" class="space-y-3">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Revisi Estimasi Anggaran (Rp)</label>
                        <input type="number" name="estimated_budget" value="{{ $project->estimated_budget }}" required class="w-full px-3 py-1.5 rounded-lg border border-slate-300 bg-white text-sm">
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Target Mulai</label>
                            <input type="date" name="target_start_date" value="{{ $project->target_start_date->format('Y-m-d') }}" required class="w-full px-2.5 py-1.5 rounded-lg border border-slate-300 bg-white text-xs">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Target Selesai</label>
                            <input type="date" name="target_end_date" value="{{ $project->target_end_date->format('Y-m-d') }}" required class="w-full px-2.5 py-1.5 rounded-lg border border-slate-300 bg-white text-xs">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Revisi Scope</label>
                        <textarea name="scope_description" rows="3" required class="w-full px-3 py-1.5 rounded-lg border border-slate-300 bg-white text-xs">{{ $project->scope_description }}</textarea>
                    </div>
                    <button type="submit" class="w-full py-2 rounded-lg bg-amber-600 hover:bg-amber-700 text-white text-xs font-bold cursor-pointer">Ajukan Ulang ke Manajer</button>
                </form>
            </div>
        @endif
    </div>

    <!-- Right: Scope & Linked Work Orders -->
    <div class="lg:col-span-8 space-y-6">
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
            <h2 class="text-sm font-bold text-slate-900 mb-2">Ruang Lingkup Pekerjaan (Scope of Work)</h2>
            <p class="text-sm text-slate-600 leading-relaxed">{{ $project->scope_description }}</p>
        </div>

        @foreach($project->workOrders as $wo)
            <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-200 flex flex-wrap items-center justify-between gap-2 bg-slate-50/70">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="font-mono text-xs font-bold text-blue-700">{{ $wo->wo_number }}</span>
                            <span class="px-2.5 py-0.5 text-xs font-semibold rounded-full border {{ $wo->statusBadgeClass() }}">{{ $wo->statusLabel() }}</span>
                        </div>
                        <div class="text-sm font-bold text-slate-900 mt-1">{{ $wo->title }}</div>
                    </div>
                    <a href="{{ route('work-orders.show', $wo) }}" class="px-3.5 py-1.5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold">
                        Buka Detail WO →
                    </a>
                </div>
                <div class="p-5 space-y-3">
                    <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Tahapan Eksekusi Overhaul</div>
                    <div class="space-y-2">
                        @foreach($wo->stages as $stage)
                            <div class="flex items-center gap-3">
                                <span class="w-6 h-6 rounded-full text-xs font-bold flex items-center justify-center shrink-0 {{ $stage->status === 'completed' ? 'bg-emerald-500 text-white' : ($stage->status === 'in_progress' ? 'bg-blue-600 text-white' : 'bg-slate-200 text-slate-600') }}">
                                    {{ $stage->stage_order }}
                                </span>
                                <div class="flex-1 min-w-0">
                                    <div class="flex justify-between text-xs">
                                        <span class="font-medium text-slate-800">{{ $stage->name }}</span>
                                        <span class="font-mono font-bold text-slate-700">{{ $stage->progress_percent }}%</span>
                                    </div>
                                    <div class="mt-1 h-1.5 bg-slate-100 rounded-full overflow-hidden">
                                        <div class="h-full {{ $stage->progress_percent >= 100 ? 'bg-emerald-500' : 'bg-blue-500' }}" style="width: {{ $stage->progress_percent }}%"></div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
