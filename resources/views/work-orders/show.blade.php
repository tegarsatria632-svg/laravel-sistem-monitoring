@extends('layouts.app')

@section('title', 'Detail Work Order '.$workOrder->wo_number)
@section('header', $workOrder->wo_number.': '.$workOrder->title)
@section('subheader', $workOrder->machine->code.' ('.$workOrder->machine->name.') | '.$workOrder->typeLabel())

@section('header-actions')
    @if(auth()->user()->isTeknisi() && !in_array($workOrder->status, ['closed', 'pending_approval', 'rejected']))
        <a href="{{ route('technician.work-orders.progress', $workOrder) }}" class="cmms-btn cmms-btn-primary">
            Update Progres &amp; Foto
        </a>
    @endif
    @if(auth()->user()->isAdmin() && $workOrder->status === 'waiting_verification')
        <a href="{{ route('verifications.index') }}" class="cmms-btn cmms-btn-warn">
            Verifikasi Closing WO
        </a>
    @endif
@endsection

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
    <!-- Left Meta Column -->
    <div class="lg:col-span-4 space-y-5">
        <div class="cmms-panel p-5 space-y-4">
            <div class="flex items-center justify-between gap-2">
                <span class="text-xs font-semibold uppercase tracking-wide cmms-text-muted">Status WO</span>
                <span class="status-badge {{ $workOrder->statusBadgeClass() }}">{{ $workOrder->statusLabel() }}</span>
            </div>

            <div>
                <div class="flex justify-between text-xs mb-1.5">
                    <span class="cmms-text-secondary">Progres Eksekusi</span>
                    <span class="cmms-num font-bold cmms-text-primary">{{ $workOrder->progress_percent }}%</span>
                </div>
                <div class="cmms-progress-track">
                    <div class="cmms-progress-fill {{ $workOrder->progress_percent >= 100 ? 'cmms-progress-fill--ok' : '' }}" style="width: {{ $workOrder->progress_percent }}%"></div>
                </div>
            </div>

            <dl class="space-y-2 text-sm pt-3" style="border-top: 1px solid var(--border-subtle);">
                <div class="flex justify-between gap-2"><dt class="cmms-text-muted">Mesin</dt><dd class="cmms-mono-code">{{ $workOrder->machine->code }}</dd></div>
                <div class="flex justify-between gap-2"><dt class="cmms-text-muted">Teknisi PIC</dt><dd class="cmms-text-primary font-medium">{{ $workOrder->assignedTechnician?->name ?? '-' }}</dd></div>
                <div class="flex justify-between gap-2"><dt class="cmms-text-muted">Target Waktu</dt><dd class="text-xs cmms-text-secondary">{{ $workOrder->target_start_date->format('d M Y') }} s.d. {{ $workOrder->target_end_date->format('d M Y') }}</dd></div>
                @if($workOrder->overhaulProject)
                    <div class="flex justify-between gap-2"><dt class="cmms-text-muted">Proyek Overhaul</dt><dd class="cmms-mono-code">{{ $workOrder->overhaulProject->project_code }}</dd></div>
                @endif
            </dl>

            <div class="pt-3 space-y-1.5 text-sm" style="border-top: 1px solid var(--border-subtle);">
                <div class="flex justify-between text-xs"><span class="cmms-text-muted">Estimasi Biaya</span><span class="cmms-num cmms-text-secondary">Rp {{ number_format($workOrder->estimated_cost, 0, ',', '.') }}</span></div>
                <div class="flex justify-between text-xs"><span class="cmms-text-muted">Biaya Jasa / Labor</span><span class="cmms-num cmms-text-secondary">Rp {{ number_format($workOrder->labor_cost, 0, ',', '.') }}</span></div>
                <div class="flex justify-between text-xs"><span class="cmms-text-muted">Biaya Sparepart</span><span class="cmms-num cmms-text-secondary">Rp {{ number_format($workOrder->sparepart_cost, 0, ',', '.') }}</span></div>
                <div class="flex justify-between font-bold cmms-text-primary pt-2" style="border-top: 1px solid var(--border-subtle);">
                    <span>Total Biaya Aktual</span>
                    <span class="cmms-num" style="color: var(--status-ok-fg);">Rp {{ number_format($workOrder->total_cost, 0, ',', '.') }}</span>
                </div>
            </div>

            @if($workOrder->verification_notes)
                <div class="cmms-alert {{ $workOrder->verification_status === 'approved' ? 'cmms-alert--ok' : 'cmms-alert--warn' }} text-xs flex-col gap-1">
                    <div class="font-bold">Catatan Verifikasi ({{ $workOrder->verifier?->name }}):</div>
                    <div>{{ $workOrder->verification_notes }}</div>
                </div>
            @endif
        </div>

        <!-- Sparepart Usage List -->
        <div class="cmms-panel overflow-hidden">
            <div class="cmms-panel-header">
                <h3 class="text-sm font-bold cmms-text-primary">Pemakaian Sparepart ({{ $workOrder->sparepartUsages->count() }})</h3>
            </div>
            <div class="divide-y cmms-divider">
                @forelse($workOrder->sparepartUsages as $usage)
                    <div class="p-4 text-xs">
                        <div class="flex justify-between gap-2 font-bold cmms-text-primary">
                            <span>{{ $usage->sparepart->name }}</span>
                            <span class="cmms-num shrink-0" style="color: var(--status-ok-fg);">Rp {{ number_format($usage->subtotal, 0, ',', '.') }}</span>
                        </div>
                        <div class="cmms-text-secondary mt-1">
                            {{ $usage->quantity }} {{ $usage->sparepart->unit }} x Rp {{ number_format($usage->unit_price, 0, ',', '.') }}
                            @if($usage->additional_cost > 0) + Biaya tambahan Rp {{ number_format($usage->additional_cost, 0, ',', '.') }} @endif
                        </div>
                        <div class="text-[11px] cmms-text-muted mt-0.5">{{ $usage->usage_date->format('d M Y') }} | {{ $usage->recorder?->name }}</div>
                    </div>
                @empty
                    <div class="p-5 text-xs cmms-text-muted text-center">Belum ada pemakaian sparepart tercatat.</div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Right: Stages, Findings, Progress Logs -->
    <div class="lg:col-span-8 space-y-5">
        <div class="cmms-panel p-5">
            <h2 class="text-sm font-bold cmms-text-primary mb-4">Tahapan Pekerjaan</h2>
            <div class="space-y-3">
                @foreach($workOrder->stages as $stage)
                    <div class="flex items-center gap-3">
                        <span class="w-7 h-7 rounded-[4px] text-xs font-mono font-bold flex items-center justify-center shrink-0"
                            style="{{ $stage->status === 'completed' ? 'background-color: var(--status-ok-solid); color: #FFFFFF;' : ($stage->status === 'in_progress' ? 'background-color: var(--accent); color: #FFFFFF;' : 'background-color: var(--surface-subtle); color: var(--ink-secondary); border: 1px solid var(--border-default);') }}">
                            {{ $stage->stage_order }}
                        </span>
                        <div class="flex-1 min-w-0">
                            <div class="flex justify-between text-xs mb-1">
                                <span class="font-semibold cmms-text-primary">{{ $stage->name }}</span>
                                <span class="cmms-num font-bold cmms-text-secondary">{{ $stage->progress_percent }}%</span>
                            </div>
                            <div class="cmms-progress-track">
                                <div class="cmms-progress-fill {{ $stage->progress_percent >= 100 ? 'cmms-progress-fill--ok' : '' }}" style="width: {{ $stage->progress_percent }}%"></div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Incidental Findings -->
        @if($workOrder->incidentalFindings->isNotEmpty())
            <div class="cmms-panel p-5" style="background-color: var(--status-danger-bg); border-color: var(--status-danger-border);">
                <h2 class="text-sm font-bold mb-3" style="color: var(--status-danger-fg);">Temuan Kerusakan Tambahan / Insidental ({{ $workOrder->incidentalFindings->count() }})</h2>
                <div class="space-y-3">
                    @foreach($workOrder->incidentalFindings as $finding)
                        <div class="cmms-panel p-4">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="status-badge {{ $finding->severityBadgeClass() }}">{{ $finding->severityLabel() }}</span>
                                <span class="text-xs cmms-num font-bold" style="color: var(--status-danger-fg);">Est. Biaya Tambahan: Rp {{ number_format($finding->estimated_additional_cost, 0, ',', '.') }}</span>
                            </div>
                            <h3 class="mt-2 font-bold cmms-text-primary text-sm">{{ $finding->title }}</h3>
                            @if($finding->component)
                                <div class="text-xs cmms-text-muted mt-0.5">Komponen: <strong class="cmms-text-secondary">{{ $finding->component->code }} ({{ $finding->component->name }})</strong></div>
                            @endif
                            <p class="mt-2 text-xs cmms-text-secondary leading-relaxed">{{ $finding->description }}</p>
                            @if($finding->recommended_action)
                                <div class="cmms-panel-subtle mt-2.5 p-3 text-xs cmms-text-secondary">
                                    <strong class="cmms-text-primary">Rekomendasi Tindakan:</strong> {{ $finding->recommended_action }}
                                </div>
                            @endif
                            @if($finding->photo_path)
                                <img src="{{ asset('storage/'.$finding->photo_path) }}" width="800" height="450" loading="lazy" alt="Foto temuan kerusakan: {{ $finding->title }}" class="mt-3 rounded-[6px] w-full max-w-md aspect-video object-cover" style="border: 1px solid var(--border-default);">
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Progress Logs -->
        <div class="cmms-panel overflow-hidden">
            <div class="cmms-panel-header">
                <h2 class="text-sm font-bold cmms-text-primary">Riwayat Update Progres, Foto Bukti &amp; Checklist Inspeksi</h2>
            </div>
            <div class="divide-y cmms-divider">
                @forelse($workOrder->progressUpdates as $log)
                    <div class="p-5 space-y-3">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="font-bold text-sm cmms-text-primary">{{ $log->stage_name }}</span>
                                <span class="status-badge status-badge--accent cmms-num">{{ $log->progress_percent }}%</span>
                            </div>
                            <span class="text-xs cmms-text-muted">{{ $log->logged_at?->format('d M Y H:i') }} | {{ $log->technician->name }}</span>
                        </div>
                        <p class="text-sm cmms-text-secondary leading-relaxed">{{ $log->notes }}</p>
                        <div class="grid grid-cols-1 md:grid-cols-12 gap-4 pt-2">
                            <div class="md:col-span-5">
                                <div class="text-[11px] font-semibold uppercase tracking-wide cmms-text-muted mb-1.5">Foto Bukti Lapangan</div>
                                <a href="{{ asset('storage/'.$log->evidence_photo_path) }}" target="_blank" rel="noopener" class="block overflow-hidden rounded-[6px]" style="border: 1px solid var(--border-default);">
                                    <img src="{{ asset('storage/'.$log->evidence_photo_path) }}" width="800" height="450" loading="lazy" alt="Foto bukti tahapan {{ $log->stage_name }}" class="w-full aspect-video object-cover">
                                </a>
                            </div>
                            <div class="md:col-span-7">
                                <div class="text-[11px] font-semibold uppercase tracking-wide cmms-text-muted mb-1.5">Hasil Checklist Inspeksi</div>
                                <div class="space-y-2">
                                    @foreach($log->checklist_results ?? [] as $chk)
                                        <div class="cmms-panel-subtle flex items-start gap-2.5 text-xs p-2.5">
                                            <span class="status-badge uppercase !text-[10px] !px-1.5 !py-0.5 shrink-0 {{ ($chk['status'] ?? '') === 'ok' ? 'status-badge--ok' : (($chk['status'] ?? '') === 'ng' ? 'status-badge--danger' : 'status-badge--neutral') }}">
                                                {{ $chk['status'] ?? 'N/A' }}
                                            </span>
                                            <div class="min-w-0">
                                                <div class="font-medium cmms-text-primary">{{ $chk['item'] ?? '' }}</div>
                                                @if(!empty($chk['note']))
                                                    <div class="text-[11px] cmms-text-muted mt-0.5">{{ $chk['note'] }}</div>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center text-sm cmms-text-muted">Belum ada catatan progres yang diunggah teknisi untuk Work Order ini.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
