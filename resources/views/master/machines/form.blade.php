@extends('layouts.app')

@section('title', $machine->exists ? 'Edit Mesin' : 'Tambah Mesin Baru')
@section('header', $machine->exists ? 'Edit Data Mesin: '.$machine->code : 'Tambah Data Master Mesin')
@section('subheader', 'Lengkapi identitas teknis, lokasi instalasi, tingkat kritikalitas, dan status mesin')

@section('content')
<div class="max-w-3xl cmms-panel p-6">
    <form method="POST" action="{{ $machine->exists ? route('master.machines.update', $machine) : route('master.machines.store') }}" class="space-y-5">
        @csrf
        @if($machine->exists) @method('PUT') @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="m-code" class="cmms-label">Kode Mesin *</label>
                <input id="m-code" type="text" name="code" value="{{ old('code', $machine->code) }}" required placeholder="MCH-CMP-07" class="cmms-input font-mono">
            </div>
            <div>
                <label for="m-cat" class="cmms-label">Kategori *</label>
                <input id="m-cat" type="text" name="category" value="{{ old('category', $machine->category) }}" required placeholder="Kompresor / Turbin / Pompa" class="cmms-input">
            </div>
        </div>

        <div>
            <label for="m-name" class="cmms-label">Nama Mesin *</label>
            <input id="m-name" type="text" name="name" value="{{ old('name', $machine->name) }}" required placeholder="Kompresor Sentrifugal Unit 2" class="cmms-input">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="m-loc" class="cmms-label">Lokasi / Plant *</label>
                <input id="m-loc" type="text" name="location" value="{{ old('location', $machine->location) }}" required placeholder="Plant A - Line 2" class="cmms-input">
            </div>
            <div>
                <label for="m-mfg" class="cmms-label">Pabrikan / Manufacturer</label>
                <input id="m-mfg" type="text" name="manufacturer" value="{{ old('manufacturer', $machine->manufacturer) }}" placeholder="Siemens / Atlas Copco" class="cmms-input">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label for="m-model" class="cmms-label">Model Number</label>
                <input id="m-model" type="text" name="model_number" value="{{ old('model_number', $machine->model_number) }}" class="cmms-input font-mono">
            </div>
            <div>
                <label for="m-serial" class="cmms-label">Serial Number</label>
                <input id="m-serial" type="text" name="serial_number" value="{{ old('serial_number', $machine->serial_number) }}" class="cmms-input font-mono">
            </div>
            <div>
                <label for="m-date" class="cmms-label">Tanggal Instalasi</label>
                <input id="m-date" type="date" name="installation_date" value="{{ old('installation_date', $machine->installation_date?->format('Y-m-d')) }}" class="cmms-input">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label for="m-hours" class="cmms-label">Jam Operasi (Hours) *</label>
                <input id="m-hours" type="number" name="operating_hours" min="0" value="{{ old('operating_hours', $machine->operating_hours ?? 0) }}" required class="cmms-input font-mono">
            </div>
            <div>
                <label for="m-status" class="cmms-label">Status Mesin *</label>
                <select id="m-status" name="status" required class="cmms-input">
                    @foreach(['operational' => 'Operasional', 'maintenance' => 'Maintenance', 'overhaul' => 'Overhaul', 'breakdown' => 'Breakdown', 'standby' => 'Standby'] as $val => $lbl)
                        <option value="{{ $val }}" @selected(old('status', $machine->status ?? 'operational') === $val)>{{ $lbl }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="m-crit" class="cmms-label">Kritikalitas *</label>
                <select id="m-crit" name="criticality" required class="cmms-input">
                    @foreach(['low' => 'Low', 'medium' => 'Medium', 'high' => 'High', 'critical' => 'Critical'] as $val => $lbl)
                        <option value="{{ $val }}" @selected(old('criticality', $machine->criticality ?? 'medium') === $val)>{{ $lbl }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div>
            <label for="m-notes" class="cmms-label">Catatan Teknis</label>
            <textarea id="m-notes" name="notes" rows="3" class="cmms-input">{{ old('notes', $machine->notes) }}</textarea>
        </div>

        <div class="flex items-center justify-end gap-3 pt-4" style="border-top: 1px solid var(--border-subtle);">
            <a href="{{ route('master.machines.index') }}" class="cmms-btn cmms-btn-secondary">Batal</a>
            <button type="submit" class="cmms-btn cmms-btn-primary">
                {{ $machine->exists ? 'Simpan Perubahan' : 'Simpan Mesin' }}
            </button>
        </div>
    </form>
</div>
@endsection
