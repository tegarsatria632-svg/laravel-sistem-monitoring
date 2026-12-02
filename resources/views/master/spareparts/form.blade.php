@extends('layouts.app')

@section('title', $sparepart->exists ? 'Edit Sparepart' : 'Tambah Sparepart')
@section('header', $sparepart->exists ? 'Edit Sparepart: '.$sparepart->code : 'Tambah Master Sparepart')

@section('content')
<div class="max-w-2xl bg-white rounded-2xl border border-slate-200 shadow-xs p-6">
    <form method="POST" action="{{ $sparepart->exists ? route('master.spareparts.update', $sparepart) : route('master.spareparts.store') }}" class="space-y-4">
        @csrf
        @if($sparepart->exists) @method('PUT') @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Kode Sparepart *</label>
                <input type="text" name="code" value="{{ old('code', $sparepart->code) }}" required placeholder="SP-BRG-6205" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Kategori *</label>
                <input type="text" name="category" value="{{ old('category', $sparepart->category) }}" required placeholder="Bearing / Seal / Pelumas" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Sparepart *</label>
            <input type="text" name="name" value="{{ old('name', $sparepart->name) }}" required class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Satuan *</label>
                <input type="text" name="unit" value="{{ old('unit', $sparepart->unit ?? 'pcs') }}" required class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Stok Saat Ini *</label>
                <input type="number" name="stock" min="0" value="{{ old('stock', $sparepart->stock ?? 0) }}" required class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Stok Minimum *</label>
                <input type="number" name="min_stock" min="0" value="{{ old('min_stock', $sparepart->min_stock ?? 5) }}" required class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Harga Satuan (Rp) *</label>
                <input type="number" name="unit_price" min="0" step="100" value="{{ old('unit_price', $sparepart->unit_price ?? 0) }}" required class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Lokasi Rak Gudang</label>
                <input type="text" name="location_rack" value="{{ old('location_rack', $sparepart->location_rack) }}" placeholder="Rak A-02" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Supplier</label>
                <input type="text" name="supplier" value="{{ old('supplier', $sparepart->supplier) }}" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
            </div>
        </div>

        <div class="flex justify-end gap-3 pt-4 border-t border-slate-100">
            <a href="{{ route('master.spareparts.index') }}" class="px-4 py-2 rounded-lg border border-slate-300 text-slate-700 text-sm">Batal</a>
            <button type="submit" class="px-5 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold cursor-pointer">Simpan Sparepart</button>
        </div>
    </form>
</div>
@endsection
