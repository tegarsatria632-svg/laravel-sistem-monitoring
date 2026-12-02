@extends('layouts.app')

@section('title', 'Buat Work Order Baru')
@section('header', 'Buat Work Order Maintenance Baru')
@section('subheader', 'Terbitkan Work Order Preventive atau Corrective dan alokasikan teknisi pelaksana')

@section('content')
<div class="max-w-3xl bg-white rounded-2xl border border-slate-200 shadow-xs p-6">
    <form method="POST" action="{{ route('work-orders.store') }}" class="space-y-4">
        @csrf
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">No. Work Order *</label>
                <input type="text" name="wo_number" value="{{ old('wo_number', $defaultWoNumber) }}" required class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm font-mono">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Tipe WO *</label>
                <select name="type" required class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
                    <option value="preventive">Preventive Maintenance</option>
                    <option value="corrective">Corrective / Perbaikan</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Prioritas *</label>
                <select name="priority" required class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
                    <option value="low">Low</option>
                    <option value="medium" selected>Medium</option>
                    <option value="high">High</option>
                    <option value="critical">Critical</option>
                </select>
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Judul Pekerjaan *</label>
            <input type="text" name="title" value="{{ old('title') }}" required class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Mesin *</label>
                <select name="machine_id" required class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
                    <option value="">-- Pilih Mesin --</option>
                    @foreach($machines as $m)
                        <option value="{{ $m->id }}" @selected(old('machine_id') == $m->id)>{{ $m->code }} — {{ $m->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Alokasi Teknisi *</label>
                <select name="assigned_technician_id" required class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
                    @foreach($technicians as $t)
                        <option value="{{ $t->id }}" @selected(old('assigned_technician_id') == $t->id)>{{ $t->name }} ({{ $t->specialization }})</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Target Mulai *</label>
                <input type="date" name="target_start_date" value="{{ old('target_start_date', now()->format('Y-m-d')) }}" required class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Target Selesai *</label>
                <input type="date" name="target_end_date" value="{{ old('target_end_date', now()->addDays(2)->format('Y-m-d')) }}" required class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Estimasi Biaya Total (Rp) *</label>
                <input type="number" name="estimated_cost" min="0" value="{{ old('estimated_cost', 2000000) }}" required class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Biaya Jasa / Labor (Rp)</label>
                <input type="number" name="labor_cost" min="0" value="{{ old('labor_cost', 500000) }}" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Instruksi Pekerjaan *</label>
            <textarea name="description" rows="3" required class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">{{ old('description') }}</textarea>
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Checklist Inspeksi (1 baris = 1 poin)</label>
            <textarea name="checklist_lines" rows="3" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm font-mono">{{ old('checklist_lines', "Isolasi energi & LOTO terpasang\nPemeriksaan komponen utama\nPengujian operasi mesin normal") }}</textarea>
        </div>

        <div class="flex justify-end gap-3 pt-4 border-t border-slate-100">
            <a href="{{ route('work-orders.index') }}" class="px-4 py-2 rounded-lg border border-slate-300 text-slate-700 text-sm">Batal</a>
            <button type="submit" class="px-5 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold cursor-pointer">Terbitkan Work Order</button>
        </div>
    </form>
</div>
@endsection
