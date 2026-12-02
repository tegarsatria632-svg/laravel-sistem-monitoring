@extends('layouts.app')

@section('title', 'Detail Mesin '.$machine->code)
@section('header', $machine->code.' — '.$machine->name)
@section('subheader', $machine->category.' • '.$machine->location)

@section('header-actions')
    <a href="{{ route('master.machines.edit', $machine) }}" class="px-3.5 py-2 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-xs font-semibold text-slate-700">Edit Mesin</a>
    <a href="{{ route('master.machines.index') }}" class="px-3.5 py-2 rounded-lg bg-slate-800 text-white text-xs font-semibold">Kembali</a>
@endsection

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <!-- Left: Machine Details & History -->
    <div class="lg:col-span-5 space-y-6">
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-sm font-bold text-slate-900">Spesifikasi Mesin</h2>
                <span class="px-2.5 py-1 text-xs font-semibold rounded-full border {{ $machine->statusBadgeClass() }}">{{ $machine->statusLabel() }}</span>
            </div>
            <dl class="space-y-2.5 text-sm">
                <div class="flex justify-between"><dt class="text-slate-500">Kode</dt><dd class="font-mono font-semibold">{{ $machine->code }}</dd></div>
                <div class="flex justify-between"><dt class="text-slate-500">Pabrikan</dt><dd>{{ $machine->manufacturer ?? '-' }}</dd></div>
                <div class="flex justify-between"><dt class="text-slate-500">Model / Serial</dt><dd class="font-mono text-xs">{{ $machine->model_number ?? '-' }} / {{ $machine->serial_number ?? '-' }}</dd></div>
                <div class="flex justify-between"><dt class="text-slate-500">Tanggal Instalasi</dt><dd>{{ $machine->installation_date?->format('d M Y') ?? '-' }}</dd></div>
                <div class="flex justify-between"><dt class="text-slate-500">Jam Operasi</dt><dd class="font-mono font-semibold">{{ number_format($machine->operating_hours) }} jam</dd></div>
                <div class="flex justify-between"><dt class="text-slate-500">Kritikalitas</dt><dd class="uppercase text-xs font-bold">{{ $machine->criticality }}</dd></div>
            </dl>
            @if($machine->notes)
                <div class="mt-4 pt-3 border-t border-slate-100 text-xs text-slate-600">{{ $machine->notes }}</div>
            @endif
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="px-5 py-3.5 border-b border-slate-200">
                <h2 class="text-sm font-bold text-slate-900">Riwayat Work Order Terbaru</h2>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse($machine->workOrders as $wo)
                    <a href="{{ route('work-orders.show', $wo) }}" class="block px-5 py-3 hover:bg-slate-50">
                        <div class="flex items-center justify-between">
                            <span class="font-mono text-xs font-bold text-blue-700">{{ $wo->wo_number }}</span>
                            <span class="px-2 py-0.5 text-[11px] font-semibold rounded-full border {{ $wo->statusBadgeClass() }}">{{ $wo->statusLabel() }}</span>
                        </div>
                        <div class="text-xs font-semibold text-slate-800 mt-1">{{ $wo->title }}</div>
                        <div class="text-[11px] text-slate-500 mt-0.5">Progres {{ $wo->progress_percent }}% • Biaya Rp {{ number_format($wo->total_cost, 0, ',', '.') }}</div>
                    </a>
                @empty
                    <div class="p-5 text-xs text-slate-500 text-center">Belum ada histori work order.</div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Right: Components CRUD -->
    <div class="lg:col-span-7 space-y-6">
        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-200">
                <h2 class="text-base font-bold text-slate-900">Daftar Komponen Mesin ({{ $machine->components->count() }})</h2>
                <p class="text-xs text-slate-500">Sub-komponen utama untuk pelacakan inspeksi &amp; temuan kerusakan</p>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="px-4 py-3">Komponen</th>
                            <th class="px-4 py-3">Spesifikasi</th>
                            <th class="px-4 py-3">Kondisi</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($machine->components as $comp)
                            <tr>
                                <td class="px-4 py-3">
                                    <div class="font-semibold text-slate-900">{{ $comp->name }}</div>
                                    <div class="text-xs font-mono text-slate-500">{{ $comp->code }}</div>
                                </td>
                                <td class="px-4 py-3 text-xs text-slate-600">
                                    {{ $comp->specification ?? '-' }}
                                    @if($comp->lifespan_hours)
                                        <div class="text-[11px] text-slate-400">Umur pakai: {{ number_format($comp->lifespan_hours) }} jam</div>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    <span class="px-2 py-0.5 text-xs font-semibold rounded-full {{ $comp->conditionBadgeClass() }}">{{ $comp->conditionLabel() }}</span>
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <form action="{{ route('master.machines.components.destroy', [$machine, $comp]) }}" method="POST" onsubmit="return confirm('Hapus komponen ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-xs font-semibold text-rose-600 hover:underline cursor-pointer">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-4 py-6 text-center text-xs text-slate-500">Belum ada komponen terdaftar.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Add Component Form -->
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
            <h3 class="text-sm font-bold text-slate-900 mb-3">+ Tambah Komponen Baru ke {{ $machine->code }}</h3>
            <form method="POST" action="{{ route('master.machines.components.store', $machine) }}" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Kode Komponen *</label>
                        <input type="text" name="code" required placeholder="CMP01-VLV" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Komponen *</label>
                        <input type="text" name="name" required placeholder="Discharge Check Valve" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm">
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Spesifikasi</label>
                        <input type="text" name="specification" placeholder="PN40 DN150" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Kondisi *</label>
                        <select name="condition" required class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm">
                            <option value="good">Baik</option>
                            <option value="warning">Perlu Pantauan</option>
                            <option value="critical">Kritis</option>
                            <option value="replaced">Sudah Diganti</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Umur Pakai (Jam)</label>
                        <input type="number" name="lifespan_hours" min="0" placeholder="12000" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm">
                    </div>
                </div>
                <div class="flex justify-end">
                    <button type="submit" class="px-4 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold cursor-pointer">Tambah Komponen</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
