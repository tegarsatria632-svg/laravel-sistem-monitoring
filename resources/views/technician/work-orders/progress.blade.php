@extends('layouts.app')

@section('title', 'Update Progres '.$workOrder->wo_number)
@section('header', 'Update Progres Tahapan Overhaul & Maintenance')
@section('subheader', $workOrder->wo_number.' — '.$workOrder->machine->code.' '.$workOrder->machine->name)

@section('header-actions')
    <a href="{{ route('technician.work-orders.index') }}" class="px-3.5 py-2 rounded-lg bg-slate-800 text-white text-xs font-semibold">Kembali ke Daftar WO</a>
@endsection

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <!-- Left: Update Form with <<include>> Photo+Checklist & <<extend>> Incidental Finding -->
    <div class="lg:col-span-7">
        <form method="POST" action="{{ route('technician.work-orders.progress.store', $workOrder) }}" enctype="multipart/form-data" class="space-y-5">
            @csrf

            <!-- Bagian 1: Tahapan & Progres -->
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-4">
                <h2 class="text-base font-bold text-slate-900 border-b border-slate-100 pb-2.5">1. Pilih Tahapan &amp; Persentase Progres</h2>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Tahapan Pekerjaan *</label>
                        <select name="work_order_stage_id" required class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
                            @foreach($workOrder->stages as $stage)
                                <option value="{{ $stage->id }}" @selected(old('work_order_stage_id') == $stage->id || ($stage->status !== 'completed' && !old('work_order_stage_id')))>
                                    Tahap {{ $stage->stage_order }}: {{ $stage->name }} (Saat ini {{ $stage->progress_percent }}%)
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Progres Tahap (%) *</label>
                        <input type="number" name="stage_progress" min="0" max="100" value="{{ old('stage_progress', 100) }}" required class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm font-mono font-bold">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Catatan Hasil Pekerjaan Lapangan *</label>
                    <textarea name="notes" rows="3" required placeholder="Jelaskan pekerjaan yang telah diselesaikan, pengukuran aktual (vibrasi, torsi, clearance), dll..." class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">{{ old('notes') }}</textarea>
                </div>
            </div>

            <!-- Bagian 2: <<include>> Unggah Foto Bukti & Checklist Inspeksi (WAJIB) -->
            <div class="bg-white rounded-2xl border-2 border-blue-200 p-6 shadow-xs space-y-4">
                <div class="flex items-center justify-between border-b border-blue-100 pb-2.5">
                    <div>
                        <h2 class="text-base font-bold text-slate-900">2. Unggah Foto Bukti &amp; Checklist Inspeksi</h2>
                        <p class="text-xs text-slate-500">Relasi <code class="text-blue-700 font-semibold">&lt;&lt;include&gt;&gt;</code> — wajib dilengkapi pada setiap update progres</p>
                    </div>
                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-blue-100 text-blue-800">&lt;&lt;include&gt;&gt; WAJIB</span>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Foto Bukti Pekerjaan (JPG/PNG/WEBP/SVG, maks 5MB) *</label>
                    <input type="file" name="evidence_photo" accept=".jpg,.jpeg,.png,.webp,.svg" required
                        class="w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 border border-slate-300 rounded-lg p-1.5">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-2">Checklist Inspeksi Teknis *</label>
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
                            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200 space-y-2">
                                <input type="hidden" name="checklist_items[{{ $idx }}][item]" value="{{ $item }}">
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                                    <span class="text-xs font-semibold text-slate-800">{{ $idx + 1 }}. {{ $item }}</span>
                                    <div class="flex items-center gap-3 text-xs shrink-0">
                                        <label class="inline-flex items-center gap-1 text-emerald-700 font-bold cursor-pointer">
                                            <input type="radio" name="checklist_items[{{ $idx }}][status]" value="ok" checked class="text-emerald-600"> OK
                                        </label>
                                        <label class="inline-flex items-center gap-1 text-rose-700 font-bold cursor-pointer">
                                            <input type="radio" name="checklist_items[{{ $idx }}][status]" value="ng" class="text-rose-600"> NG
                                        </label>
                                        <label class="inline-flex items-center gap-1 text-slate-500 font-semibold cursor-pointer">
                                            <input type="radio" name="checklist_items[{{ $idx }}][status]" value="na" class="text-slate-500"> N/A
                                        </label>
                                    </div>
                                </div>
                                <input type="text" name="checklist_items[{{ $idx }}][note]" placeholder="Catatan hasil ukur / temuan singkat (opsional)"
                                    class="w-full px-3 py-1.5 rounded-lg border border-slate-200 bg-white text-xs">
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Bagian 3: <<extend>> Laporkan Temuan Kerusakan Tambahan (Insidental) — OPSIONAL -->
            <div class="bg-white rounded-2xl border-2 border-dashed border-rose-300 p-6 shadow-xs space-y-4">
                <label class="flex items-center justify-between cursor-pointer">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="text-base font-bold text-rose-900">3. Laporkan Temuan Kerusakan Tambahan (Insidental)</span>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-100 text-rose-700">&lt;&lt;extend&gt;&gt; OPSIONAL</span>
                        </div>
                        <p class="text-xs text-slate-500 mt-0.5">Centang bila menemukan kerusakan tambahan di luar rencana saat pembongkaran/inspeksi</p>
                    </div>
                    <input type="checkbox" id="finding-toggle" name="has_incidental_finding" value="1" @checked(old('has_incidental_finding'))
                        onchange="document.getElementById('finding-fields').classList.toggle('hidden', !this.checked)"
                        class="w-5 h-5 rounded border-rose-300 text-rose-600 focus:ring-rose-500">
                </label>

                <div id="finding-fields" class="{{ old('has_incidental_finding') ? '' : 'hidden' }} space-y-3 pt-3 border-t border-rose-100">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Judul Temuan Kerusakan *</label>
                            <input type="text" name="finding_title" value="{{ old('finding_title') }}" placeholder="Retak rambut pada shaft / housing bearing" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Tingkat Keparahan (Severity) *</label>
                            <select name="finding_severity" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm">
                                <option value="minor">Ringan (Minor)</option>
                                <option value="moderate" selected>Sedang (Moderate)</option>
                                <option value="major">Berat (Major)</option>
                                <option value="critical">Kritis (Critical)</option>
                            </select>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Komponen Terdampak</label>
                            <select name="finding_component_id" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm">
                                <option value="">-- Pilih Komponen Mesin --</option>
                                @foreach($workOrder->machine->components as $comp)
                                    <option value="{{ $comp->id }}">{{ $comp->code }} — {{ $comp->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Estimasi Biaya Tambahan (Rp)</label>
                            <input type="number" name="finding_estimated_cost" min="0" step="10000" value="{{ old('finding_estimated_cost', 0) }}" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm font-mono">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Kronologi / Detail Kerusakan *</label>
                        <textarea name="finding_description" rows="2" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm">{{ old('finding_description') }}</textarea>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Rekomendasi Perbaikan</label>
                        <input type="text" name="finding_recommended_action" value="{{ old('finding_recommended_action') }}" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Foto Khusus Temuan Kerusakan (Opsional)</label>
                        <input type="file" name="finding_photo" accept=".jpg,.jpeg,.png,.webp,.svg" class="w-full text-xs border border-slate-300 rounded-lg p-1.5">
                    </div>
                </div>
            </div>

            <!-- Submit Bar -->
            <div class="bg-white rounded-2xl border border-slate-200 p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <label class="inline-flex items-center gap-2 text-xs font-semibold text-purple-800 cursor-pointer">
                    <input type="checkbox" name="submit_for_verification" value="1" class="rounded border-purple-300 text-purple-600">
                    <span>Ajukan langsung ke Verifikasi Closing WO oleh Admin</span>
                </label>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold shadow-sm cursor-pointer">
                    Simpan Update Progres
                </button>
            </div>
        </form>
    </div>

    <!-- Right: Current Stage Progress & History -->
    <div class="lg:col-span-5 space-y-6">
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
            <div class="flex items-center justify-between mb-3">
                <h3 class="text-sm font-bold text-slate-900">Progres Tahapan WO</h3>
                <span class="font-mono font-extrabold text-blue-700 text-sm">{{ $workOrder->progress_percent }}%</span>
            </div>
            <div class="space-y-2.5">
                @foreach($workOrder->stages as $stage)
                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
                        <div class="flex justify-between text-xs mb-1">
                            <span class="font-semibold text-slate-800">{{ $stage->stage_order }}. {{ $stage->name }}</span>
                            <span class="font-mono font-bold">{{ $stage->progress_percent }}%</span>
                        </div>
                        <div class="h-1.5 bg-slate-200 rounded-full overflow-hidden">
                            <div class="h-full {{ $stage->progress_percent >= 100 ? 'bg-emerald-500' : 'bg-blue-600' }}" style="width: {{ $stage->progress_percent }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="px-5 py-3.5 border-b border-slate-200">
                <h3 class="text-sm font-bold text-slate-900">Log Update Terakhir</h3>
            </div>
            <div class="divide-y divide-slate-100 max-h-[540px] overflow-y-auto">
                @forelse($workOrder->progressUpdates as $log)
                    <div class="p-4 space-y-2">
                        <div class="flex justify-between items-center text-xs">
                            <span class="font-bold text-slate-900">{{ $log->stage_name }} ({{ $log->progress_percent }}%)</span>
                            <span class="text-slate-400">{{ $log->logged_at?->format('d M H:i') }}</span>
                        </div>
                        <p class="text-xs text-slate-600">{{ $log->notes }}</p>
                        <img src="{{ asset('storage/'.$log->evidence_photo_path) }}" alt="Bukti" class="w-full h-32 object-cover rounded-lg border border-slate-200">
                    </div>
                @empty
                    <div class="p-6 text-center text-xs text-slate-500">Belum ada update progres untuk WO ini.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
