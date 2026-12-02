@extends('layouts.app')

@section('title', $schedule->exists ? 'Edit Jadwal PM' : 'Buat Jadwal PM Baru')
@section('header', $schedule->exists ? 'Edit Jadwal PM: '.$schedule->schedule_code : 'Buat Jadwal Preventive Maintenance Rutin')

@section('content')
<div class="max-w-3xl cmms-panel p-6">
    <form method="POST" action="{{ $schedule->exists ? route('preventive.update', $schedule) : route('preventive.store') }}" class="space-y-4">
        @csrf
        @if($schedule->exists) @method('PUT') @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="pm-code" class="cmms-label">Kode Jadwal PM *</label>
                <input id="pm-code" type="text" name="schedule_code" value="{{ old('schedule_code', $schedule->schedule_code) }}" required placeholder="PM-2026-005" class="cmms-input font-mono">
            </div>
            <div>
                <label for="pm-machine" class="cmms-label">Mesin *</label>
                <select id="pm-machine" name="machine_id" required class="cmms-input">
                    <option value="">Pilih Mesin</option>
                    @foreach($machines as $m)
                        <option value="{{ $m->id }}" @selected(old('machine_id', $schedule->machine_id) == $m->id)>{{ $m->code }} ({{ $m->name }})</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div>
            <label for="pm-title" class="cmms-label">Judul Pekerjaan Rutin *</label>
            <input id="pm-title" type="text" name="title" value="{{ old('title', $schedule->title) }}" required placeholder="Inspeksi Vibrasi & Penggantian Oli Pelumas" class="cmms-input">
        </div>

        <div>
            <label for="pm-desc" class="cmms-label">Deskripsi Pekerjaan</label>
            <textarea id="pm-desc" name="description" rows="2" class="cmms-input">{{ old('description', $schedule->description) }}</textarea>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label for="pm-freq" class="cmms-label">Frekuensi *</label>
                <select id="pm-freq" name="frequency" required class="cmms-input">
                    @foreach(['weekly' => 'Mingguan (7 Hari)', 'biweekly' => '2 Mingguan (14 Hari)', 'monthly' => 'Bulanan (30 Hari)', 'quarterly' => 'Triwulanan (90 Hari)', 'semiannual' => 'Semesteran (180 Hari)', 'annual' => 'Tahunan (365 Hari)'] as $val => $lbl)
                        <option value="{{ $val }}" @selected(old('frequency', $schedule->frequency) === $val)>{{ $lbl }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="pm-due" class="cmms-label">Jadwal Berikutnya *</label>
                <input id="pm-due" type="date" name="next_due_date" value="{{ old('next_due_date', $schedule->next_due_date?->format('Y-m-d') ?? now()->addDays(7)->format('Y-m-d')) }}" required class="cmms-input">
            </div>
            <div>
                <label for="pm-tech" class="cmms-label">Teknisi Penanggung Jawab</label>
                <select id="pm-tech" name="assigned_technician_id" class="cmms-input">
                    <option value="">Pilih Teknisi</option>
                    @foreach($technicians as $t)
                        <option value="{{ $t->id }}" @selected(old('assigned_technician_id', $schedule->assigned_technician_id) == $t->id)>{{ $t->name }} ({{ $t->specialization }})</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="pm-dur" class="cmms-label">Estimasi Durasi (Jam) *</label>
                <input id="pm-dur" type="number" step="0.5" min="0.5" name="estimated_duration_hours" value="{{ old('estimated_duration_hours', $schedule->estimated_duration_hours ?? 2) }}" required class="cmms-input font-mono">
            </div>
            <div>
                <label for="pm-cost" class="cmms-label">Estimasi Biaya (Rp) *</label>
                <input id="pm-cost" type="number" min="0" step="1000" name="estimated_cost" value="{{ old('estimated_cost', $schedule->estimated_cost ?? 0) }}" required class="cmms-input font-mono">
            </div>
        </div>

        <div>
            <label for="pm-chk" class="cmms-label">Template Checklist Inspeksi (1 baris = 1 poin pemeriksaan)</label>
            <textarea id="pm-chk" name="checklist_lines" rows="4" placeholder="Periksa keamanan LOTO&#10;Ukur vibrasi bearing&#10;Cek kebocoran oli"
                class="cmms-input font-mono text-xs">{{ old('checklist_lines', implode("\n", $schedule->checklist_template ?? [])) }}</textarea>
        </div>

        <label for="pm-active" class="inline-flex items-center gap-2 text-sm cmms-text-primary">
            <input id="pm-active" type="checkbox" name="is_active" value="1" @checked(old('is_active', $schedule->is_active ?? true)) class="w-4 h-4 accent-[#C2410C]">
            <span>Jadwal Aktif</span>
        </label>

        <div class="flex justify-end gap-3 pt-4" style="border-top: 1px solid var(--border-subtle);">
            <a href="{{ route('preventive.index') }}" class="cmms-btn cmms-btn-secondary">Batal</a>
            <button type="submit" class="cmms-btn cmms-btn-primary">Simpan Jadwal PM</button>
        </div>
    </form>
</div>
@endsection
