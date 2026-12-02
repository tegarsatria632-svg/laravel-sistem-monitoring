@extends('layouts.app')

@section('title', 'Data Master Sparepart')
@section('header', 'Data Master Sparepart')
@section('subheader', 'Inventaris suku cadang, stok gudang, harga satuan, dan peringatan stok minimum')

@section('header-actions')
    <a href="{{ route('master.spareparts.create') }}" class="cmms-btn cmms-btn-primary">
        + Tambah Sparepart
    </a>
@endsection

@section('content')
<div class="cmms-panel overflow-hidden">
    <form method="GET" class="p-4 flex flex-wrap gap-3 items-center" style="background-color: var(--surface-subtle); border-bottom: 1px solid var(--border-default);">
        <label for="sp-search" class="sr-only">Cari sparepart</label>
        <input id="sp-search" type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode, nama, atau kategori sparepart..."
            class="cmms-input flex-1 min-w-[200px]">
        <label for="sp-low-stock" class="inline-flex items-center gap-2 min-h-[42px] px-3 rounded-[6px] text-xs font-semibold" style="background-color: var(--status-danger-bg); color: var(--status-danger-fg); border: 1px solid var(--status-danger-border);">
            <input id="sp-low-stock" type="checkbox" name="low_stock" value="1" @checked(request()->boolean('low_stock')) class="w-4 h-4 accent-[#BE123C]">
            <span>Stok Kritis ({{ $lowStockCount }})</span>
        </label>
        <button type="submit" class="cmms-btn cmms-btn-dark">Filter</button>
        @if(request()->hasAny(['search', 'low_stock']))
            <a href="{{ route('master.spareparts.index') }}" class="cmms-btn cmms-btn-secondary">Reset</a>
        @endif
    </form>

    <div class="overflow-x-auto">
        <table class="cmms-table">
            <thead>
                <tr>
                    <th>Kode &amp; Nama Sparepart</th>
                    <th>Kategori / Rak</th>
                    <th>Stok</th>
                    <th>Harga Satuan</th>
                    <th>Restock Cepat</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($spareparts as $sp)
                    <tr>
                        <td>
                            <div class="font-bold cmms-text-primary">{{ $sp->name }}</div>
                            <div class="text-xs cmms-num cmms-text-muted mt-0.5">{{ $sp->code }} | {{ $sp->supplier ?? '-' }}</div>
                        </td>
                        <td>
                            <div class="text-xs font-semibold cmms-text-primary">{{ $sp->category }}</div>
                            <div class="text-xs cmms-text-muted">{{ $sp->location_rack ?? '-' }}</div>
                        </td>
                        <td>
                            <span class="status-badge {{ $sp->isLowStock() ? 'status-badge--danger' : 'status-badge--ok' }}">
                                {{ $sp->stock }} {{ $sp->unit }}
                            </span>
                            <div class="text-[11px] cmms-text-muted mt-1">Min: {{ $sp->min_stock }}</div>
                        </td>
                        <td class="cmms-num text-xs font-semibold cmms-text-primary">
                            Rp {{ number_format($sp->unit_price, 0, ',', '.') }}
                        </td>
                        <td>
                            <form method="POST" action="{{ route('master.spareparts.restock', $sp) }}" class="flex items-center gap-1.5">
                                @csrf
                                <label for="restock-{{ $sp->id }}" class="sr-only">Jumlah tambah stok {{ $sp->name }}</label>
                                <input id="restock-{{ $sp->id }}" type="number" name="add_stock" min="1" value="5" class="cmms-input !w-16 !min-h-[36px] !px-2 !py-1 text-xs font-mono">
                                <button type="submit" class="cmms-btn cmms-btn-ok !min-h-[36px] !px-2.5 !py-1 text-xs">+Stok</button>
                            </form>
                        </td>
                        <td class="text-right whitespace-nowrap">
                            <a href="{{ route('master.spareparts.edit', $sp) }}" class="cmms-row-action cmms-text-accent">Edit</a>
                            <form method="POST" action="{{ route('master.spareparts.destroy', $sp) }}" class="inline" onsubmit="return confirm('Hapus sparepart {{ $sp->code }}?')">
                                @csrf @method('DELETE')
                                <button type="submit" data-loading-text="off" class="cmms-row-action" style="color: var(--status-danger-fg);">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-10 text-center">
                            <p class="text-sm cmms-text-muted">Tidak ada data sparepart sesuai filter.</p>
                            <div class="mt-3 flex justify-center gap-2">
                                <a href="{{ route('master.spareparts.index') }}" class="cmms-btn cmms-btn-secondary">Tampilkan Semua</a>
                                <a href="{{ route('master.spareparts.create') }}" class="cmms-btn cmms-btn-primary">+ Tambah Sparepart</a>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($spareparts->hasPages())
        <div class="px-5 py-3" style="border-top: 1px solid var(--border-subtle);">{{ $spareparts->links() }}</div>
    @endif
</div>
@endsection
