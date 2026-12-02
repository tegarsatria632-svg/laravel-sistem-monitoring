@extends('layouts.app')

@section('title', 'Detail Work Order '.$workOrder->wo_number)
@section('header', $workOrder->wo_number.' — '.$workOrder->title)
@section('subheader', $workOrder->machine->code.' '.$workOrder->machine->name.' • '.$workOrder->typeLabel())

@section('header-actions')
    @if(auth()->user()->isTeknisi() && !in_array($workOrder->status, ['closed', 'pending_approval', 'rejected']))
        <a href="{{ route('technician.work-orders.progress', $workOrder) }}" class="px-4 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold">
            Update Progres &amp; Foto
        </a>
    @endif
    @if(auth()->user()->isAdmin() && $workOrder->status === 'waiting_verification')
        <a href="{{ route('verifications.index') }}" class="px-4 py-2 rounded-lg bg-purple-600 hover:bg-purple-700 text-white text-xs font-semibold">
            Verifikasi Closing WO
        </a>
    @endif
@endsection

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <!-- Left Meta Column -->
    <div class="lg:col-span-4 space-y-6">
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs space-y-4">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase text-slate-500">Status WO</span>
                <span class="px-2.5 py-1 text-xs font-semibold rounded-full border {{ $workOrder->statusBadgeClass() }}">{{ $workOrder->statusLabel() }}</span>
            </div>

            <div>
                <div class="flex justify-between text-xs mb-1">
                    <span>Progres Eksekusi</span>
                    <span class="font-bold">{{ $workOrder->progress_percent }}%</span>
                </div>
                <div class="h-2.5 bg-slate-100 rounded-full overflow-hidden">
                    <div class="h-full {{ $workOrder->progress_percent >= 100 ? 'bg-emerald-500' : 'bg-blue-600' }} rounded-full" style="width: {{ $workOrder->progress_percent }}%"></div>
                </div>
            </div>

            <dl class="space-y-2 text-sm pt-2 border-t border-slate-100">
                <div class="flex justify-between"><dt class="text-slate-500">Mesin</dt><dd class="font-semibold text-right">{{ $workOrder->machine->code }}</dd></div>
                <div class="flex justify-between"><dt class="text-slate-500">Teknisi PIC</dt><dd>{{ $workOrder->assignedTechnician?->name ?? '-' }}</dd></div>
                <div class="flex justify-between"><dt class="text-slate-500">Target Waktu</dt><dd class="text-xs">{{ $workOrder->target_start_date->format('d M Y') }} – {{ $workOrder->target_end_date->format('d M Y') }}</dd></div>
                @if($workOrder->overhaulProject)
                    <div class="flex justify-between"><dt class="text-slate-500">Proyek Overhaul</dt><dd class="font-mono text-xs text-blue-700 font-bold">{{ $workOrder->overhaulProject->project_code }}</dd></div>
                @endif
            </dl>

            <div class="pt-3 border-t border-slate-100 space-y-1.5 text-sm">
                <div class="flex justify-between text-xs"><span class="text-slate-500">Estimasi Biaya</span><span class="font-mono">Rp {{ number_format($workOrder->estimated_cost, 0, ',', '.') }}</span></div>
                <div class="flex justify-between text-xs"><span class="text-slate-500">Biaya Jasa / Labor</span><span class="font-mono">Rp {{ number_format($workOrder->labor_cost, 0, ',', '.') }}</span></div>
                <div class="flex justify-between text-xs"><span class="text-slate-500">Biaya Sparepart</span><span class="font-mono">Rp {{ number_format($workOrder->sparepart_cost, 0, ',', '.') }}</span></div>
                <div class="flex justify-between font-bold text-slate-900 pt-1.5 border-t border-slate-100">
                    <span>Total Biaya Aktual</span>
                    <span class="font-mono text-emerald-700">Rp {{ number_format($workOrder->total_cost, 0, ',', '.') }}</span>
                </div>
            </div>

            @if($workOrder->verification_notes)
                <div class="p-3 rounded-xl {{ $workOrder->verification_status === 'approved' ? 'bg-emerald-50 border border-emerald-200 text-emerald-800' : 'bg-amber-50 border border-amber-200 text-amber-800' }} text-xs">
                    <div class="font-bold">Catatan Verifikasi ({{ $workOrder->verifier?->name }}):</div>
                    <div class="mt-0.5">{{ $workOrder->verification_notes }}</div>
                </div>
            @endif
        </div>

        <!-- Sparepart Usage List -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="px-5 py-3.5 border-b border-slate-200">
                <h3 class="text-sm font-bold text-slate-900">Pemakaian Sparepart ({{ $workOrder->sparepartUsages->count() }})</h3>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse($workOrder->sparepartUsages as $usage)
                    <div class="p-4 text-xs">
                        <div class="flex justify-between font-bold text-slate-900">
                            <span>{{ $usage->sparepart->name }}</span>
                            <span class="font-mono text-emerald-700">Rp {{ number_format($usage->subtotal, 0, ',', '.') }}</span>
                        </div>
                        <div class="text-slate-500 mt-0.5">
                            {{ $usage->quantity }} {{ $usage->sparepart->unit }} × Rp {{ number_format($usage->unit_price, 0, ',', '.') }}
                            @if($usage->additional_cost > 0) + Biaya tambahan Rp {{ number_format($usage->additional_cost, 0, ',', '.') }} @endif
                        </div>
                        <div class="text-[11px] text-slate-400 mt-0.5">{{ $usage->usage_date->format('d M Y') }} • {{ $usage->recorder?->name }}</div>
                    </div>
                @empty
                    <div class="p-5 text-xs text-slate-500 text-center">Belum ada pemakaian sparepart tercatat.</div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Right: Stages, Evidence Photos & Checklists, Incidental Findings -->
    <div class="lg:col-span-8 space-y-6">
        <!-- Stages -->
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
            <h2 class="text-sm font-bold text-slate-900 mb-3">Tahapan Pekerjaan</h2>
            <div class="space-y-3">
                @foreach($workOrder->stages as $stage)
                    <div class="flex items-center gap-3">
                        <span class="w-7 h-7 rounded-full text-xs font-bold flex items-center justify-center shrink-0 {{ $stage->status === 'completed' ? 'bg-emerald-500 text-white' : ($stage->status === 'in_progress' ? 'bg-blue-600 text-white' : 'bg-slate-200 text-slate-600') }}">
                            {{ $stage->stage_order }}
                        </span>
                        <div class="flex-1">
                            <div class="flex justify-between text-xs mb-1">
                                <span class="font-semibold text-slate-800">{{ $stage->name }}</span>
                                <span class="font-mono font-bold">{{ $stage->progress_percent }}%</span>
                            </div>
                            <div class="h-2 bg-slate-100 rounded-full overflow-hidden">
                                <div class="h-full {{ $stage->progress_percent >= 100 ? 'bg-emerald-500' : 'bg-blue-600' }}" style="width: {{ $stage->progress_percent }}%"></div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Incidental Findings (<<extend>>) -->
        @if($workOrder->incidentalFindings->isNotEmpty())
            <div class="bg-rose-50/70 rounded-2xl border border-rose-200 p-5">
                <h2 class="text-sm font-bold text-rose-900 mb-3">Temuan Kerusakan Tambahan / Insidental ({{ $workOrder->incidentalFindings->count() }})</h2>
                <div class="space-y-3">
                    @foreach($workOrder->incidentalFindings as $finding)
                        <div class="bg-white rounded-xl p-4 border border-rose-200 shadow-2xs">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="px-2.5 py-0.5 text-xs font-bold rounded-full border {{ $finding->severityBadgeClass() }}">{{ $finding->severityLabel() }}</span>
                                <span class="text-xs font-mono font-bold text-rose-700">Est. Biaya Tambahan: Rp {{ number_format($finding->estimated_additional_cost, 0, ',', '.') }}</span>
                            </div>
                            <h3 class="mt-2 font-bold text-slate-900 text-sm">{{ $finding->title }}</h3>
                            @if($finding->component)
                                <div class="text-xs text-slate-500 mt-0.5">Komponen: <strong>{{ $finding->component->code }} — {{ $finding->component->name }}</strong></div>
                            @endif
                            <p class="mt-2 text-xs text-slate-700">{{ $finding->description }}</p>
                            @if($finding->recommended_action)
                                <div class="mt-2 p-2.5 rounded-lg bg-slate-50 text-xs text-slate-700">
                                    <strong>Rekomendasi Tindakan:</strong> {{ $finding->recommended_action }}
                                </div>
                            @endif
                            @if($finding->photo_path)
                                <img src="{{ asset('storage/'.$finding->photo_path) }}" alt="Foto temuan" class="mt-3 rounded-lg border border-slate-200 max-h-48 object-cover">
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Progress Logs with Photo Evidence & Checklist (<<include>>) -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-200">
                <h2 class="text-sm font-bold text-slate-900">Riwayat Update Progres, Foto Bukti &amp; Checklist Inspeksi</h2>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse($workOrder->progressUpdates as $log)
                    <div class="p-5 space-y-3">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div>
                                <span class="font-bold text-sm text-slate-900">{{ $log->stage_name }}</span>
                                <span class="ml-2 px-2 py-0.5 rounded-full text-xs font-bold bg-blue-100 text-blue-700">{{ $log->progress_percent }}%</span>
                            </div>
                            <span class="text-xs text-slate-500">{{ $log->logged_at?->format('d M Y H:i') }} • {{ $log->technician->name }}</span>
                        </div>
                        <p class="text-sm text-slate-700">{{ $log->notes }}</p>
                        <div class="grid grid-cols-1 md:grid-cols-12 gap-4 pt-2">
                            <div class="md:col-span-5">
                                <div class="text-[11px] font-semibold uppercase text-slate-400 mb-1.5">Foto Bukti Lapangan</div>
                                <a href="{{ asset('storage/'.$log->evidence_photo_path) }}" target="_blank" class="block overflow-hidden rounded-xl border border-slate-200">
                                    <img src="{{ asset('storage/'.$log->evidence_photo_path) }}" alt="Foto bukti" class="w-full h-40 object-cover hover:scale-105 transition">
                                </a>
                            </div>
                            <div class="md:col-span-7">
                                <div class="text-[11px] font-semibold uppercase text-slate-400 mb-1.5">Hasil Checklist Inspeksi</div>
                                <div class="space-y-1.5">
                                    @foreach($log->checklist_results ?? [] as $chk)
                                        <div class="flex items-start gap-2 text-xs p-2 rounded-lg bg-slate-50 border border-slate-100">
                                            <span class="px-1.5 py-0.5 rounded font-bold uppercase text-[10px] shrink-0 {{ ($chk['status'] ?? '') === 'ok' ? 'bg-emerald-100 text-emerald-700' : (($chk['status'] ?? '') === 'ng' ? 'bg-rose-100 text-rose-700' : 'bg-slate-200 text-slate-600') }}">
                                                {{ $chk['status'] ?? 'N/A' }}
                                            </span>
                                            <div class="min-w-0">
                                                <div class="font-medium text-slate-800">{{ $chk['item'] ?? '' }}</div>
                                                @if(!empty($chk['note']))
                                                    <div class="text-[11px] text-slate-500">{{ $chk['note'] }}</div>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center text-sm text-slate-500">Belum ada catatan progres yang diunggah teknisi.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
