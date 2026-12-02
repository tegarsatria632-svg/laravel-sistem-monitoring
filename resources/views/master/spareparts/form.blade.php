@extends('layouts.app')

@section('title', $sparepart->exists ? 'Edit Sparepart' : 'Tambah Sparepart')
@section('header', $sparepart->exists ? 'Edit Sparepart: '.$sparepart->code : 'Tambah Master Sparepart')

@section('content')
<div class="max-w-2xl cmms-panel p-6">
    <form method="POST" action="{{ $sparepart->exists ? route('master.spareparts.update', $sparepart) : route('master.spareparts.store') }}" class="space-y-4">
        @csrf
        @if($sparepart->exists) @method('PUT') @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="sp-code" class="cmms-label">Kode Sparepart *</label>
                <input id="sp-code" type="text" name="code" value="{{ old('code', $sparepart->code) }}" required placeholder="SP-BRG-6205" class="cmms-input font-mono">
            </div>
            <div>
                <label for="sp-cat" class="cmms-label">Kategori *</label>
                <input id="sp-cat" type="text" name="category" value="{{ old('category', $sparepart->category) }}" required placeholder="Bearing / Seal / Pelumas" class="cmms-input">
            </div>
        </div>

        <div>
            <label for="sp-name" class="cmms-label">Nama Sparepart *</label>
            <input id="sp-name" type="text" name="name" value="{{ old('name', $sparepart->name) }}" required class="cmms-input">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div>
                <label for="sp-unit" class="cmms-label">Satuan *</label>
                <input id="sp-unit" type="text" name="unit" value="{{ old('unit', $sparepart->unit ?? 'pcs') }}" required class="cmms-input">
            </div>
            <div>
                <label for="sp-stock" class="cmms-label">Stok Saat Ini *</label>
                <input id="sp-stock" type="number" name="stock" min="0" value="{{ old('stock', $sparepart->stock ?? 0) }}" required class="cmms-input font-mono">
            </div>
            <div>
                <label for="sp-min" class="cmms-label">Stok Minimum *</label>
                <input id="sp-min" type="number" name="min_stock" min="0" value="{{ old('min_stock', $sparepart->min_stock ?? 5) }}" required class="cmms-input font-mono">
            </div>
            <div>
                <label for="sp-price" class="cmms-label">Harga Satuan (Rp) *</label>
                <input id="sp-price" type="number" name="unit_price" min="0" step="100" value="{{ old('unit_price', $sparepart->unit_price ?? 0) }}" required class="cmms-input font-mono">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="sp-rack" class="cmms-label">Lokasi Rak Gudang</label>
                <input id="sp-rack" type="text" name="location_rack" value="{{ old('location_rack', $sparepart->location_rack) }}" placeholder="Rak A-02" class="cmms-input">
            </div>
            <div>
                <label for="sp-supplier" class="cmms-label">Supplier</label>
                <input id="sp-supplier" type="text" name="supplier" value="{{ old('supplier', $sparepart->supplier) }}" class="cmms-input">
            </div>
        </div>

        <div class="flex justify-end gap-3 pt-4" style="border-top: 1px solid var(--border-subtle);">
            <a href="{{ route('master.spareparts.index') }}" class="cmms-btn cmms-btn-secondary">Batal</a>
            <button type="submit" class="cmms-btn cmms-btn-primary">Simpan Sparepart</button>
        </div>
    </form>
</div>
@endsection
