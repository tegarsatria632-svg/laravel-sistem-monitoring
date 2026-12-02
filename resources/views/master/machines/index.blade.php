@extends('layouts.app')

@section('title', 'Data Master Mesin & Komponen')
@section('header', 'Kelola Data Master Mesin & Komponen')
@section('subheader', 'Inventaris unit mesin industri, spesifikasi teknis, jam operasi, dan komponen terpasang')

@section('header-actions')
    <a href="{{ route('master.machines.create') }}" class="px-4 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold shadow-sm transition">
        + Tambah Mesin Baru
    </a>
@endsection

@section('content')
<div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
    <form method="GET" class="p-4 border-b border-slate-200 bg-slate-50/70 flex flex-wrap gap-3 items-center">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode, nama mesin, lokasi..."
            class="flex-1 min-w-56 px-3.5 py-2 rounded-lg border border-slate-300 bg-white text-sm focus:border-blue-500 outline-none">
        <select name="status" class="px-3.5 py-2 rounded-lg border border-slate-300 bg-white text-sm">
            <option value="">Semua Status</option>
            @foreach(['operational' => 'Operasional', 'maintenance' => 'Maintenance', 'overhaul' => 'Overhaul', 'breakdown' => 'Breakdown', 'standby' => 'Standby'] as $val => $lbl)
                <option value="{{ $val }}" @selected(request('status') === $val)>{{ $lbl }}</option>
            @endforeach
        </select>
        <button type="submit" class="px-4 py-2 rounded-lg bg-slate-800 hover:bg-slate-900 text-white text-sm font-medium cursor-pointer">Filter</button>
        @if(request()->hasAny(['search', 'status']))
            <a href="{{ route('master.machines.index') }}" class="text-xs text-slate-500 hover:text-slate-800">Reset</a>
        @endif
    </form>

    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                <tr>
                    <th class="px-5 py-3.5">Kode &amp; Nama Mesin</th>
                    <th class="px-5 py-3.5">Kategori / Lokasi</th>
                    <th class="px-5 py-3.5">Jam Operasi</th>
                    <th class="px-5 py-3.5">Komponen</th>
                    <th class="px-5 py-3.5">Kritikalitas</th>
                    <th class="px-5 py-3.5">Status</th>
                    <th class="px-5 py-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($machines as $machine)
                    <tr class="hover:bg-slate-50/70">
                        <td class="px-5 py-4">
                            <a href="{{ route('master.machines.show', $machine) }}" class="font-bold text-slate-900 hover:text-blue-600">{{ $machine->name }}</a>
                            <div class="text-xs font-mono text-slate-500">{{ $machine->code }} • {{ $machine->manufacturer ?? '-' }} {{ $machine->model_number }}</div>
                        </td>
                        <td class="px-5 py-4">
                            <div class="font-medium text-slate-700">{{ $machine->category }}</div>
                            <div class="text-xs text-slate-500">{{ $machine->location }}</div>
                        </td>
                        <td class="px-5 py-4 font-mono text-xs text-slate-700">{{ number_format($machine->operating_hours) }} jam</td>
                        <td class="px-5 py-4">
                            <a href="{{ route('master.machines.show', $machine) }}" class="inline-flex items-center px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-blue-50 text-xs font-semibold text-slate-700 hover:text-blue-700">
                                {{ $machine->components_count }} Komponen
                            </a>
                        </td>
                        <td class="px-5 py-4">
                            <span class="px-2 py-0.5 text-xs font-semibold rounded uppercase {{ $machine->criticalityBadgeClass() }}">{{ $machine->criticality }}</span>
                        </td>
                        <td class="px-5 py-4">
                            <span class="px-2.5 py-1 text-xs font-semibold rounded-full border {{ $machine->statusBadgeClass() }}">{{ $machine->statusLabel() }}</span>
                        </td>
                        <td class="px-5 py-4 text-right whitespace-nowrap">
                            <a href="{{ route('master.machines.show', $machine) }}" class="text-xs font-semibold text-blue-600 hover:underline mr-3">Detail &amp; Komponen</a>
                            <a href="{{ route('master.machines.edit', $machine) }}" class="text-xs font-semibold text-slate-600 hover:underline mr-3">Edit</a>
                            <form action="{{ route('master.machines.destroy', $machine) }}" method="POST" class="inline" onsubmit="return confirm('Hapus mesin {{ $machine->code }} beserta data terkait?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-xs font-semibold text-rose-600 hover:underline cursor-pointer">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-5 py-8 text-center text-slate-500">Belum ada data mesin.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-5 py-3 border-t border-slate-100">{{ $machines->links() }}</div>
</div>
@endsection
