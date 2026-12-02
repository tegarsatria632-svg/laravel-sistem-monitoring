@extends('layouts.app')

@section('title', $machine->exists ? 'Edit Mesin' : 'Tambah Mesin Baru')
@section('header', $machine->exists ? 'Edit Data Mesin: '.$machine->code : 'Tambah Data Master Mesin')
@section('subheader', 'Lengkapi identitas teknis, lokasi instalasi, tingkat kritikalitas, dan status mesin')

@section('content')
<div class="max-w-3xl bg-white rounded-2xl border border-slate-200 shadow-xs p-6">
    <form method="POST" action="{{ $machine->exists ? route('master.machines.update', $machine) : route('master.machines.store') }}" class="space-y-5">
        @csrf
        @if($machine->exists) @method('PUT') @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Kode Mesin *</label>
                <input type="text" name="code" value="{{ old('code', $machine->code) }}" required placeholder="MCH-CMP-07"
                    class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-blue-500 outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Kategori *</label>
                <input type="text" name="category" value="{{ old('category', $machine->category) }}" required placeholder="Kompresor / Turbin / Pompa"
                    class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-blue-500 outline-none">
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Mesin *</label>
            <input type="text" name="name" value="{{ old('name', $machine->name) }}" required placeholder="Kompresor Sentrifugal Unit 2"
                class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-blue-500 outline-none">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Lokasi / Plant *</label>
                <input type="text" name="location" value="{{ old('location', $machine->location) }}" required placeholder="Plant A - Line 2"
                    class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-blue-500 outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Pabrikan / Manufacturer</label>
                <input type="text" name="manufacturer" value="{{ old('manufacturer', $machine->manufacturer) }}" placeholder="Siemens / Atlas Copco"
                    class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-blue-500 outline-none">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Model Number</label>
                <input type="text" name="model_number" value="{{ old('model_number', $machine->model_number) }}"
                    class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Serial Number</label>
                <input type="text" name="serial_number" value="{{ old('serial_number', $machine->serial_number) }}"
                    class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal Instalasi</label>
                <input type="date" name="installation_date" value="{{ old('installation_date', $machine->installation_date?->format('Y-m-d')) }}"
                    class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Jam Operasi (Hours) *</label>
                <input type="number" name="operating_hours" min="0" value="{{ old('operating_hours', $machine->operating_hours ?? 0) }}" required
                    class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Status Mesin *</label>
                <select name="status" required class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
                    @foreach(['operational' => 'Operasional', 'maintenance' => 'Maintenance', 'overhaul' => 'Overhaul', 'breakdown' => 'Breakdown', 'standby' => 'Standby'] as $val => $lbl)
                        <option value="{{ $val }}" @selected(old('status', $machine->status ?? 'operational') === $val)>{{ $lbl }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Kritikalitas *</label>
                <select name="criticality" required class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
                    @foreach(['low' => 'Low', 'medium' => 'Medium', 'high' => 'High', 'critical' => 'Critical'] as $val => $lbl)
                        <option value="{{ $val }}" @selected(old('criticality', $machine->criticality ?? 'medium') === $val)>{{ $lbl }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Catatan Teknis</label>
            <textarea name="notes" rows="3" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">{{ old('notes', $machine->notes) }}</textarea>
        </div>

        <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-100">
            <a href="{{ route('master.machines.index') }}" class="px-4 py-2 rounded-lg border border-slate-300 text-slate-700 text-sm font-medium hover:bg-slate-50">Batal</a>
            <button type="submit" class="px-5 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold cursor-pointer">
                {{ $machine->exists ? 'Simpan Perubahan' : 'Simpan Mesin' }}
            </button>
        </div>
    </form>
</div>
@endsection
