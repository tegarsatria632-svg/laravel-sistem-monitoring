@extends('layouts.app')

@section('title', 'Data Master Mesin & Komponen')
@section('header', 'Data Master Mesin & Komponen')
@section('subheader', 'Inventaris unit mesin industri, spesifikasi teknis, jam operasi, dan komponen terpasang')

@section('header-actions')
    <a href="{{ route('master.machines.create') }}" class="cmms-btn cmms-btn-primary">
        + Tambah Mesin Baru
    </a>
@endsection

@section('content')
<div class="cmms-panel overflow-hidden">
    <form method="GET" class="p-4 flex flex-wrap gap-3 items-center" style="background-color: var(--surface-subtle); border-bottom: 1px solid var(--border-default);">
        <label for="machine-search" class="sr-only">Cari mesin</label>
        <input id="machine-search" type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode, nama mesin, atau lokasi..."
            class="cmms-input flex-1 min-w-[200px]">
        <label for="machine-status" class="sr-only">Filter status mesin</label>
        <select id="machine-status" name="status" class="cmms-input !w-auto min-w-[160px]">
            <option value="">Semua Status</option>
            @foreach(['operational' => 'Operasional', 'maintenance' => 'Maintenance', 'overhaul' => 'Overhaul', 'breakdown' => 'Breakdown', 'standby' => 'Standby'] as $val => $lbl)
                <option value="{{ $val }}" @selected(request('status') === $val)>{{ $lbl }}</option>
            @endforeach
        </select>
        <button type="submit" class="cmms-btn cmms-btn-dark">Filter</button>
        @if(request()->hasAny(['search', 'status']))
            <a href="{{ route('master.machines.index') }}" class="cmms-btn cmms-btn-secondary">Reset</a>
        @endif
    </form>

    <div class="overflow-x-auto">
        <table class="cmms-table">
            <thead>
                <tr>
                    <th>Kode &amp; Nama Mesin</th>
                    <th>Kategori / Lokasi</th>
                    <th>Jam Operasi</th>
                    <th>Komponen</th>
                    <th>Kritikalitas</th>
                    <th>Status</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($machines as $machine)
                    <tr>
                        <td>
                            <a href="{{ route('master.machines.show', $machine) }}" class="font-bold cmms-text-primary hover:text-[var(--accent-text)]">{{ $machine->name }}</a>
                            <div class="text-xs cmms-num cmms-text-muted mt-0.5">{{ $machine->code }} | {{ $machine->manufacturer ?? '-' }} {{ $machine->model_number }}</div>
                        </td>
                        <td>
                            <div class="font-medium cmms-text-primary">{{ $machine->category }}</div>
                            <div class="text-xs cmms-text-muted">{{ $machine->location }}</div>
                        </td>
                        <td class="cmms-num text-xs cmms-text-secondary">{{ number_format($machine->operating_hours) }} jam</td>
                        <td>
                            <a href="{{ route('master.machines.show', $machine) }}" class="status-badge status-badge--neutral hover:underline">
                                {{ $machine->components_count }} Komponen
                            </a>
                        </td>
                        <td>
                            <span class="status-badge uppercase {{ $machine->criticalityBadgeClass() }}">{{ $machine->criticality }}</span>
                        </td>
                        <td>
                            <span class="status-badge {{ $machine->statusBadgeClass() }}">{{ $machine->statusLabel() }}</span>
                        </td>
                        <td class="text-right whitespace-nowrap">
                            <a href="{{ route('master.machines.show', $machine) }}" class="cmms-row-action cmms-text-accent">Detail</a>
                            <a href="{{ route('master.machines.edit', $machine) }}" class="cmms-row-action cmms-text-secondary">Edit</a>
                            <form action="{{ route('master.machines.destroy', $machine) }}" method="POST" class="inline" onsubmit="return confirm('Hapus mesin {{ $machine->code }} beserta data terkait?')">
                                @csrf @method('DELETE')
                                <button type="submit" data-loading-text="off" class="cmms-row-action" style="color: var(--status-danger-fg);">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="py-10 text-center">
                            <p class="text-sm cmms-text-muted">Tidak ada data mesin yang cocok dengan filter saat ini.</p>
                            <div class="mt-3 flex justify-center gap-2">
                                @if(request()->hasAny(['search', 'status']))
                                    <a href="{{ route('master.machines.index') }}" class="cmms-btn cmms-btn-secondary">Reset Filter</a>
                                @endif
                                <a href="{{ route('master.machines.create') }}" class="cmms-btn cmms-btn-primary">+ Tambah Mesin</a>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($machines->hasPages())
        <div class="px-5 py-3" style="border-top: 1px solid var(--border-subtle);">{{ $machines->links() }}</div>
    @endif
</div>
@endsection
