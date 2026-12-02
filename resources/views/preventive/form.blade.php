@extends('layouts.app')

@section('title', $schedule->exists ? 'Edit Jadwal PM' : 'Buat Jadwal PM Baru')
@section('header', $schedule->exists ? 'Edit Jadwal PM: '.$schedule->schedule_code : 'Buat Jadwal Preventive Maintenance Rutin')

@section('content')
<div class="max-w-3xl bg-white rounded-2xl border border-slate-200 shadow-xs p-6">
    <form method="POST" action="{{ $schedule->exists ? route('preventive.update', $schedule) : route('preventive.store') }}" class="space-y-4">
        @csrf
        @if($schedule->exists) @method('PUT') @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Kode Jadwal PM *</label>
                <input type="text" name="schedule_code" value="{{ old('schedule_code', $schedule->schedule_code) }}" required placeholder="PM-2026-005" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Mesin *</label>
                <select name="machine_id" required class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
                    <option value="">-- Pilih Mesin --</option>
                    @foreach($machines as $m)
                        <option value="{{ $m->id }}" @selected(old('machine_id', $schedule->machine_id) == $m->id)>{{ $m->code }} — {{ $m->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Judul Pekerjaan Rutin *</label>
            <input type="text" name="title" value="{{ old('title', $schedule->title) }}" required placeholder="Inspeksi Vibrasi & Penggantian Oli Pelumas" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Deskripsi Pekerjaan</label>
            <textarea name="description" rows="2" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">{{ old('description', $schedule->description) }}</textarea>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Frekuensi *</label>
                <select name="frequency" required class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
                    @foreach(['weekly' => 'Mingguan (7 Hari)', 'biweekly' => '2 Mingguan (14 Hari)', 'monthly' => 'Bulanan (30 Hari)', 'quarterly' => 'Triwulanan (90 Hari)', 'semiannual' => 'Semesteran (180 Hari)', 'annual' => 'Tahunan (365 Hari)'] as $val => $lbl)
                        <option value="{{ $val }}" @selected(old('frequency', $schedule->frequency) === $val)>{{ $lbl }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Jadwal Berikutnya *</label>
                <input type="date" name="next_due_date" value="{{ old('next_due_date', $schedule->next_due_date?->format('Y-m-d') ?? now()->addDays(7)->format('Y-m-d')) }}" required class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Teknisi Penanggung Jawab</label>
                <select name="assigned_technician_id" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
                    <option value="">-- Pilih Teknisi --</option>
                    @foreach($technicians as $t)
                        <option value="{{ $t->id }}" @selected(old('assigned_technician_id', $schedule->assigned_technician_id) == $t->id)>{{ $t->name }} ({{ $t->specialization }})</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Estimasi Durasi (Jam) *</label>
                <input type="number" step="0.5" min="0.5" name="estimated_duration_hours" value="{{ old('estimated_duration_hours', $schedule->estimated_duration_hours ?? 2) }}" required class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Estimasi Biaya (Rp) *</label>
                <input type="number" min="0" step="1000" name="estimated_cost" value="{{ old('estimated_cost', $schedule->estimated_cost ?? 0) }}" required class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Template Checklist Inspeksi (1 baris = 1 poin pemeriksaan)</label>
            <textarea name="checklist_lines" rows="4" placeholder="Periksa keamanan LOTO&#10;Ukur vibrasi bearing&#10;Cek kebocoran oli"
                class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm font-mono">{{ old('checklist_lines', implode("\n", $schedule->checklist_template ?? [])) }}</textarea>
        </div>

        <label class="inline-flex items-center gap-2 text-sm text-slate-700 cursor-pointer">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $schedule->is_active ?? true)) class="rounded border-slate-300 text-blue-600">
            <span>Jadwal Aktif</span>
        </label>

        <div class="flex justify-end gap-3 pt-4 border-t border-slate-100">
            <a href="{{ route('preventive.index') }}" class="px-4 py-2 rounded-lg border border-slate-300 text-slate-700 text-sm">Batal</a>
            <button type="submit" class="px-5 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold cursor-pointer">Simpan Jadwal PM</button>
        </div>
    </form>
</div>
@endsection
