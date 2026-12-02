@extends('layouts.app')

@section('title', 'Buat Work Order Baru')
@section('header', 'Buat Work Order Maintenance Baru')
@section('subheader', 'Terbitkan Work Order Preventive atau Corrective dan alokasikan teknisi pelaksana')

@section('content')
<div class="max-w-3xl cmms-panel p-6">
    <form method="POST" action="{{ route('work-orders.store') }}" class="space-y-4">
        @csrf
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label for="wo-num" class="cmms-label">No. Work Order *</label>
                <input id="wo-num" type="text" name="wo_number" value="{{ old('wo_number', $defaultWoNumber) }}" required class="cmms-input font-mono">
            </div>
            <div>
                <label for="wo-type" class="cmms-label">Tipe WO *</label>
                <select id="wo-type" name="type" required class="cmms-input">
                    <option value="preventive">Preventive Maintenance</option>
                    <option value="corrective">Corrective / Perbaikan</option>
                </select>
            </div>
            <div>
                <label for="wo-prio" class="cmms-label">Prioritas *</label>
                <select id="wo-prio" name="priority" required class="cmms-input">
                    <option value="low">Low</option>
                    <option value="medium" selected>Medium</option>
                    <option value="high">High</option>
                    <option value="critical">Critical</option>
                </select>
            </div>
        </div>

        <div>
            <label for="wo-title" class="cmms-label">Judul Pekerjaan *</label>
            <input id="wo-title" type="text" name="title" value="{{ old('title') }}" required class="cmms-input">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="wo-machine" class="cmms-label">Mesin *</label>
                <select id="wo-machine" name="machine_id" required class="cmms-input">
                    <option value="">Pilih Mesin</option>
                    @foreach($machines as $m)
                        <option value="{{ $m->id }}" @selected(old('machine_id') == $m->id)>{{ $m->code }} ({{ $m->name }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="wo-tech" class="cmms-label">Alokasi Teknisi *</label>
                <select id="wo-tech" name="assigned_technician_id" required class="cmms-input">
                    @foreach($technicians as $t)
                        <option value="{{ $t->id }}" @selected(old('assigned_technician_id') == $t->id)>{{ $t->name }} ({{ $t->specialization }})</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="wo-start" class="cmms-label">Target Mulai *</label>
                <input id="wo-start" type="date" name="target_start_date" value="{{ old('target_start_date', now()->format('Y-m-d')) }}" required class="cmms-input">
            </div>
            <div>
                <label for="wo-end" class="cmms-label">Target Selesai *</label>
                <input id="wo-end" type="date" name="target_end_date" value="{{ old('target_end_date', now()->addDays(2)->format('Y-m-d')) }}" required class="cmms-input">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="wo-est" class="cmms-label">Estimasi Biaya Total (Rp) *</label>
                <input id="wo-est" type="number" name="estimated_cost" min="0" value="{{ old('estimated_cost', 2000000) }}" required class="cmms-input font-mono">
            </div>
            <div>
                <label for="wo-labor" class="cmms-label">Biaya Jasa / Labor (Rp)</label>
                <input id="wo-labor" type="number" name="labor_cost" min="0" value="{{ old('labor_cost', 500000) }}" class="cmms-input font-mono">
            </div>
        </div>

        <div>
            <label for="wo-desc" class="cmms-label">Instruksi Pekerjaan *</label>
            <textarea id="wo-desc" name="description" rows="3" required class="cmms-input">{{ old('description') }}</textarea>
        </div>

        <div>
            <label for="wo-chk" class="cmms-label">Checklist Inspeksi (1 baris = 1 poin)</label>
            <textarea id="wo-chk" name="checklist_lines" rows="3" class="cmms-input font-mono text-xs">{{ old('checklist_lines', "Isolasi energi & LOTO terpasang\nPemeriksaan komponen utama\nPengujian operasi mesin normal") }}</textarea>
        </div>

        <div class="flex justify-end gap-3 pt-4" style="border-top: 1px solid var(--border-subtle);">
            <a href="{{ route('work-orders.index') }}" class="cmms-btn cmms-btn-secondary">Batal</a>
            <button type="submit" class="cmms-btn cmms-btn-primary">Terbitkan Work Order</button>
        </div>
    </form>
</div>
@endsection
