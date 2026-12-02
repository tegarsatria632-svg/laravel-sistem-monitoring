@extends('layouts.app')

@section('title', 'Update Progres '.$workOrder->wo_number)
@section('header', 'Update Progres Tahapan Overhaul & Maintenance')
@section('subheader', $workOrder->wo_number.': '.$workOrder->machine->code.' ('.$workOrder->machine->name.')')

@section('header-actions')
    <a href="{{ route('technician.work-orders.index') }}" class="cmms-btn cmms-btn-dark">Kembali ke Daftar WO</a>
@endsection

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
    <!-- Left: Update Form -->
    <div class="lg:col-span-7">
        <form method="POST" action="{{ route('technician.work-orders.progress.store', $workOrder) }}" enctype="multipart/form-data" class="space-y-5">
            @csrf

            <!-- Part 1: Stage & Progress -->
            <section class="cmms-panel p-6 space-y-4">
                <h2 class="text-sm font-bold cmms-text-primary pb-3" style="border-bottom: 1px solid var(--border-subtle);">1. Pilih Tahapan &amp; Persentase Progres</h2>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="sm:col-span-2">
                        <label for="prog-stage" class="cmms-label">Tahapan Pekerjaan *</label>
                        <select id="prog-stage" name="work_order_stage_id" required class="cmms-input">
                            @foreach($workOrder->stages as $stage)
                                <option value="{{ $stage->id }}" @selected(old('work_order_stage_id') == $stage->id || ($stage->status !== 'completed' && !old('work_order_stage_id')))>
                                    Tahap {{ $stage->stage_order }}: {{ $stage->name }} (Saat ini {{ $stage->progress_percent }}%)
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="prog-pct" class="cmms-label">Progres Tahap (%) *</label>
                        <input id="prog-pct" type="number" name="stage_progress" min="0" max="100" value="{{ old('stage_progress', 100) }}" required class="cmms-input font-mono font-bold">
                    </div>
                </div>

                <div>
                    <label for="prog-notes" class="cmms-label">Catatan Hasil Pekerjaan Lapangan *</label>
                    <textarea id="prog-notes" name="notes" rows="3" required placeholder="Jelaskan pekerjaan yang telah diselesaikan, pengukuran aktual (vibrasi, torsi, clearance), dll..." class="cmms-input">{{ old('notes') }}</textarea>
                </div>
            </section>

            <!-- Part 2: Photo Evidence & Inspection Checklist (Mandatory) -->
            <section class="cmms-panel p-6 space-y-4" style="border-left: 3px solid var(--accent);">
                <div class="flex flex-wrap items-center justify-between gap-2 pb-3" style="border-bottom: 1px solid var(--border-subtle);">
                    <div>
                        <h2 class="text-sm font-bold cmms-text-primary">2. Unggah Foto Bukti &amp; Checklist Inspeksi</h2>
                        <p class="text-xs cmms-text-muted mt-0.5">Wajib dilengkapi pada setiap update progres tahapan</p>
                    </div>
                    <span class="status-badge status-badge--accent">Wajib Dilengkapi</span>
                </div>

                <div>
                    <label for="evidence-photo" class="cmms-label">Foto Bukti Pekerjaan (JPG/PNG/WEBP/SVG, maks 5MB) *</label>
                    <input id="evidence-photo" type="file" name="evidence_photo" accept=".jpg,.jpeg,.png,.webp,.svg" required
                        class="cmms-input !p-1.5 text-xs file:mr-3 file:py-1.5 file:px-3 file:rounded-[4px] file:border-0 file:text-xs file:font-semibold file:bg-[#C2410C] file:text-white">
                </div>

                <div>
                    <div class="cmms-label mb-2">Checklist Inspeksi Teknis *</div>
                    @php
                        $templateItems = $workOrder->checklist_template ?: [
                            'Isolasi energi & safety LOTO terpasang',
                            'Pemeriksaan kondisi fisik komponen mesin',
                            'Pengukuran parameter operasional (suhu/vibrasi/tekanan)',
                            'Kebersihan area kerja & kelengkapan baut pengikat',
                        ];
                    @endphp
                    <div class="space-y-2.5">
                        @foreach($templateItems as $idx => $item)
                            <div class="cmms-panel-subtle p-3 space-y-2">
                                <input type="hidden" name="checklist_items[{{ $idx }}][item]" value="{{ $item }}">
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                                    <span class="text-xs font-semibold cmms-text-primary">{{ $idx + 1 }}. {{ $item }}</span>
                                    <div class="flex items-center gap-4 text-xs shrink-0">
                                        <label class="inline-flex items-center gap-1.5 font-bold" style="color: var(--status-ok-fg);">
                                            <input type="radio" name="checklist_items[{{ $idx }}][status]" value="ok" checked class="w-4 h-4 accent-[#047857]"> OK
                                        </label>
                                        <label class="inline-flex items-center gap-1.5 font-bold" style="color: var(--status-danger-fg);">
                                            <input type="radio" name="checklist_items[{{ $idx }}][status]" value="ng" class="w-4 h-4 accent-[#BE123C]"> NG
                                        </label>
                                        <label class="inline-flex items-center gap-1.5 font-semibold cmms-text-muted">
                                            <input type="radio" name="checklist_items[{{ $idx }}][status]" value="na" class="w-4 h-4"> N/A
                                        </label>
                                    </div>
                                </div>
                                <label for="chk-note-{{ $idx }}" class="sr-only">Catatan checklist {{ $idx + 1 }}</label>
                                <input id="chk-note-{{ $idx }}" type="text" name="checklist_items[{{ $idx }}][note]" placeholder="Catatan hasil ukur atau temuan singkat (opsional)"
                                    class="cmms-input !min-h-[36px] text-xs">
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

            <!-- Part 3: Incidental Finding (Optional) -->
            <section class="cmms-panel p-6 space-y-4" style="border-style: dashed; border-color: var(--status-danger-border);">
                <label for="finding-toggle" class="flex items-start justify-between gap-3">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="text-sm font-bold" style="color: var(--status-danger-fg);">3. Laporkan Temuan Kerusakan Tambahan (Insidental)</span>
                            <span class="status-badge status-badge--danger">Opsional</span>
                        </div>
                        <p class="text-xs cmms-text-muted mt-1">Centang bila menemukan kerusakan tambahan di luar rencana saat pembongkaran atau inspeksi</p>
                    </div>
                    <input type="checkbox" id="finding-toggle" name="has_incidental_finding" value="1" @checked(old('has_incidental_finding'))
                        onchange="document.getElementById('finding-fields').classList.toggle('hidden', !this.checked)"
                        class="w-5 h-5 mt-0.5 accent-[#BE123C] shrink-0">
                </label>

                <div id="finding-fields" class="{{ old('has_incidental_finding') ? '' : 'hidden' }} space-y-3.5 pt-4" style="border-top: 1px solid var(--status-danger-border);">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div>
                            <label for="f-title" class="cmms-label">Judul Temuan Kerusakan *</label>
                            <input id="f-title" type="text" name="finding_title" value="{{ old('finding_title') }}" placeholder="Retak rambut pada shaft / housing bearing" class="cmms-input">
                        </div>
                        <div>
                            <label for="f-sev" class="cmms-label">Tingkat Keparahan (Severity) *</label>
                            <select id="f-sev" name="finding_severity" class="cmms-input">
                                <option value="minor">Ringan (Minor)</option>
                                <option value="moderate" selected>Sedang (Moderate)</option>
                                <option value="major">Berat (Major)</option>
                                <option value="critical">Kritis (Critical)</option>
                            </select>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div>
                            <label for="f-comp" class="cmms-label">Komponen Terdampak</label>
                            <select id="f-comp" name="finding_component_id" class="cmms-input">
                                <option value="">Pilih Komponen Mesin</option>
                                @foreach($workOrder->machine->components as $comp)
                                    <option value="{{ $comp->id }}">{{ $comp->code }} ({{ $comp->name }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="f-cost" class="cmms-label">Estimasi Biaya Tambahan (Rp)</label>
                            <input id="f-cost" type="number" name="finding_estimated_cost" min="0" step="10000" value="{{ old('finding_estimated_cost', 0) }}" class="cmms-input font-mono">
                        </div>
                    </div>
                    <div>
                        <label for="f-desc" class="cmms-label">Kronologi / Detail Kerusakan *</label>
                        <textarea id="f-desc" name="finding_description" rows="2" class="cmms-input">{{ old('finding_description') }}</textarea>
                    </div>
                    <div>
                        <label for="f-rec" class="cmms-label">Rekomendasi Perbaikan</label>
                        <input id="f-rec" type="text" name="finding_recommended_action" value="{{ old('finding_recommended_action') }}" class="cmms-input">
                    </div>
                    <div>
                        <label for="f-photo" class="cmms-label">Foto Khusus Temuan Kerusakan (Opsional)</label>
                        <input id="f-photo" type="file" name="finding_photo" accept=".jpg,.jpeg,.png,.webp,.svg" class="cmms-input !p-1.5 text-xs">
                    </div>
                </div>
            </section>

            <!-- Submit Bar -->
            <div class="cmms-panel p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <label for="submit-verify" class="inline-flex items-center gap-2 text-xs font-semibold cmms-text-primary">
                    <input id="submit-verify" type="checkbox" name="submit_for_verification" value="1" class="w-4 h-4 accent-[#C2410C]">
                    <span>Ajukan langsung ke Verifikasi Closing WO oleh Admin</span>
                </label>
                <button type="submit" class="cmms-btn cmms-btn-primary">
                    Simpan Update Progres
                </button>
            </div>
        </form>
    </div>

    <!-- Right: Current Stage Progress & History -->
    <div class="lg:col-span-5 space-y-5">
        <div class="cmms-panel p-5">
            <div class="flex items-center justify-between mb-3">
                <h3 class="text-sm font-bold cmms-text-primary">Progres Tahapan WO</h3>
                <span class="cmms-num font-bold cmms-text-accent text-sm">{{ $workOrder->progress_percent }}%</span>
            </div>
            <div class="space-y-2.5">
                @foreach($workOrder->stages as $stage)
                    <div class="cmms-panel-subtle p-3">
                        <div class="flex justify-between text-xs mb-1.5">
                            <span class="font-semibold cmms-text-primary">{{ $stage->stage_order }}. {{ $stage->name }}</span>
                            <span class="cmms-num font-bold cmms-text-secondary">{{ $stage->progress_percent }}%</span>
                        </div>
                        <div class="cmms-progress-track">
                            <div class="cmms-progress-fill {{ $stage->progress_percent >= 100 ? 'cmms-progress-fill--ok' : '' }}" style="width: {{ $stage->progress_percent }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="cmms-panel overflow-hidden">
            <div class="cmms-panel-header">
                <h3 class="text-sm font-bold cmms-text-primary">Log Update Terakhir</h3>
            </div>
            <div class="divide-y cmms-divider max-h-[540px] overflow-y-auto">
                @forelse($workOrder->progressUpdates as $log)
                    <div class="p-4 space-y-2">
                        <div class="flex justify-between items-center gap-2 text-xs">
                            <span class="font-bold cmms-text-primary">{{ $log->stage_name }} ({{ $log->progress_percent }}%)</span>
                            <span class="cmms-text-muted shrink-0">{{ $log->logged_at?->format('d M H:i') }}</span>
                        </div>
                        <p class="text-xs cmms-text-secondary leading-relaxed">{{ $log->notes }}</p>
                        <img src="{{ asset('storage/'.$log->evidence_photo_path) }}" width="800" height="450" loading="lazy" alt="Foto bukti {{ $log->stage_name }}" class="w-full aspect-video object-cover rounded-[6px]" style="border: 1px solid var(--border-default);">
                    </div>
                @empty
                    <div class="p-6 text-center text-xs cmms-text-muted">Belum ada update progres untuk WO ini.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
