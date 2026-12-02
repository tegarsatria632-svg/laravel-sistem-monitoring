@extends('layouts.app')

@section('title', 'Data Master Sparepart')
@section('header', 'Kelola Data Master Sparepart')
@section('subheader', 'Inventaris suku cadang, stok gudang, harga satuan, dan peringatan stok minimum')

@section('header-actions')
    <a href="{{ route('master.spareparts.create') }}" class="px-4 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold shadow-sm transition">
        + Tambah Sparepart
    </a>
@endsection

@section('content')
<div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
    <form method="GET" class="p-4 border-b border-slate-200 bg-slate-50/70 flex flex-wrap gap-3 items-center justify-between">
        <div class="flex flex-wrap gap-3 items-center flex-1">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode, nama, atau kategori sparepart..."
                class="flex-1 min-w-56 px-3.5 py-2 rounded-lg border border-slate-300 bg-white text-sm outline-none focus:border-blue-500">
            <label class="inline-flex items-center gap-2 text-xs font-semibold text-rose-700 cursor-pointer">
                <input type="checkbox" name="low_stock" value="1" @checked(request()->boolean('low_stock')) class="rounded border-rose-300 text-rose-600">
                <span>Hanya Stok Kritis ({{ $lowStockCount }})</span>
            </label>
            <button type="submit" class="px-4 py-2 rounded-lg bg-slate-800 text-white text-sm font-medium cursor-pointer">Filter</button>
        </div>
    </form>

    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                <tr>
                    <th class="px-5 py-3.5">Kode &amp; Nama Sparepart</th>
                    <th class="px-5 py-3.5">Kategori / Rak</th>
                    <th class="px-5 py-3.5">Stok</th>
                    <th class="px-5 py-3.5">Harga Satuan</th>
                    <th class="px-5 py-3.5">Restock Cepat</th>
                    <th class="px-5 py-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($spareparts as $sp)
                    <tr class="hover:bg-slate-50/70">
                        <td class="px-5 py-3.5">
                            <div class="font-bold text-slate-900">{{ $sp->name }}</div>
                            <div class="text-xs font-mono text-slate-500">{{ $sp->code }} • {{ $sp->supplier ?? '-' }}</div>
                        </td>
                        <td class="px-5 py-3.5">
                            <div class="text-xs font-semibold text-slate-700">{{ $sp->category }}</div>
                            <div class="text-xs text-slate-500">{{ $sp->location_rack ?? '-' }}</div>
                        </td>
                        <td class="px-5 py-3.5">
                            <span class="px-2.5 py-1 rounded-full text-xs font-bold {{ $sp->isLowStock() ? 'bg-rose-100 text-rose-700' : 'bg-emerald-100 text-emerald-700' }}">
                                {{ $sp->stock }} {{ $sp->unit }}
                            </span>
                            <div class="text-[11px] text-slate-400 mt-0.5">Min: {{ $sp->min_stock }}</div>
                        </td>
                        <td class="px-5 py-3.5 font-mono text-xs font-semibold text-slate-800">
                            Rp {{ number_format($sp->unit_price, 0, ',', '.') }}
                        </td>
                        <td class="px-5 py-3.5">
                            <form method="POST" action="{{ route('master.spareparts.restock', $sp) }}" class="flex items-center gap-1.5">
                                @csrf
                                <input type="number" name="add_stock" min="1" value="5" class="w-16 px-2 py-1 rounded border border-slate-300 text-xs">
                                <button type="submit" class="px-2.5 py-1 rounded bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold cursor-pointer">+Stok</button>
                            </form>
                        </td>
                        <td class="px-5 py-3.5 text-right whitespace-nowrap">
                            <a href="{{ route('master.spareparts.edit', $sp) }}" class="text-xs font-semibold text-blue-600 hover:underline mr-3">Edit</a>
                            <form method="POST" action="{{ route('master.spareparts.destroy', $sp) }}" class="inline" onsubmit="return confirm('Hapus sparepart {{ $sp->code }}?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-xs font-semibold text-rose-600 hover:underline cursor-pointer">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-5 py-8 text-center text-slate-500">Tidak ada data sparepart.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-5 py-3 border-t border-slate-100">{{ $spareparts->links() }}</div>
</div>
@endsection
