@extends('layouts.app')

@section('title', 'Detail Mesin '.$machine->code)
@section('header', $machine->code.': '.$machine->name)
@section('subheader', $machine->category.' | '.$machine->location)

@section('header-actions')
    <a href="{{ route('master.machines.edit', $machine) }}" class="cmms-btn cmms-btn-secondary">Edit Mesin</a>
    <a href="{{ route('master.machines.index') }}" class="cmms-btn cmms-btn-dark">Kembali</a>
@endsection

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
    <!-- Left: Machine Specifications & History -->
    <div class="lg:col-span-5 space-y-5">
        <div class="cmms-panel p-5">
            <div class="flex items-center justify-between gap-2 pb-3 mb-4" style="border-bottom: 1px solid var(--border-subtle);">
                <h2 class="text-sm font-bold cmms-text-primary">Spesifikasi Mesin</h2>
                <span class="status-badge {{ $machine->statusBadgeClass() }}">{{ $machine->statusLabel() }}</span>
            </div>
            <dl class="space-y-2.5 text-sm">
                <div class="flex justify-between gap-3"><dt class="cmms-text-muted">Kode</dt><dd class="cmms-mono-code">{{ $machine->code }}</dd></div>
                <div class="flex justify-between gap-3"><dt class="cmms-text-muted">Pabrikan</dt><dd class="cmms-text-primary font-medium">{{ $machine->manufacturer ?? '-' }}</dd></div>
                <div class="flex justify-between gap-3"><dt class="cmms-text-muted">Model / Serial</dt><dd class="cmms-num text-xs cmms-text-secondary">{{ $machine->model_number ?? '-' }} / {{ $machine->serial_number ?? '-' }}</dd></div>
                <div class="flex justify-between gap-3"><dt class="cmms-text-muted">Tanggal Instalasi</dt><dd class="cmms-text-secondary">{{ $machine->installation_date?->format('d M Y') ?? '-' }}</dd></div>
                <div class="flex justify-between gap-3"><dt class="cmms-text-muted">Jam Operasi</dt><dd class="cmms-num font-semibold cmms-text-primary">{{ number_format($machine->operating_hours) }} jam</dd></div>
                <div class="flex justify-between gap-3"><dt class="cmms-text-muted">Kritikalitas</dt><dd><span class="status-badge uppercase {{ $machine->criticalityBadgeClass() }}">{{ $machine->criticality }}</span></dd></div>
            </dl>
            @if($machine->notes)
                <div class="mt-4 pt-3 text-xs cmms-text-secondary leading-relaxed" style="border-top: 1px solid var(--border-subtle);">{{ $machine->notes }}</div>
            @endif
        </div>

        <div class="cmms-panel overflow-hidden">
            <div class="cmms-panel-header">
                <h2 class="text-sm font-bold cmms-text-primary">Riwayat Work Order Terbaru</h2>
            </div>
            <div class="divide-y cmms-divider">
                @forelse($machine->workOrders as $wo)
                    <a href="{{ route('work-orders.show', $wo) }}" class="block px-5 py-3.5 hover:bg-[var(--surface-hover)] transition-colors">
                        <div class="flex items-center justify-between gap-2">
                            <span class="cmms-mono-code">{{ $wo->wo_number }}</span>
                            <span class="status-badge {{ $wo->statusBadgeClass() }}">{{ $wo->statusLabel() }}</span>
                        </div>
                        <div class="text-xs font-semibold cmms-text-primary mt-1.5">{{ $wo->title }}</div>
                        <div class="text-[11px] cmms-text-muted mt-0.5">Progres {{ $wo->progress_percent }}% | Biaya <span class="cmms-num">Rp {{ number_format($wo->total_cost, 0, ',', '.') }}</span></div>
                    </a>
                @empty
                    <div class="p-6 text-xs cmms-text-muted text-center">Belum ada histori work order untuk mesin ini.</div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Right: Components CRUD -->
    <div class="lg:col-span-7 space-y-5">
        <div class="cmms-panel overflow-hidden">
            <div class="cmms-panel-header">
                <h2 class="text-sm font-bold cmms-text-primary">Daftar Komponen Mesin ({{ $machine->components->count() }})</h2>
                <p class="text-xs cmms-text-muted mt-0.5">Sub-komponen utama untuk pelacakan inspeksi dan temuan kerusakan</p>
            </div>
            <div class="overflow-x-auto">
                <table class="cmms-table">
                    <thead>
                        <tr>
                            <th>Komponen</th>
                            <th>Spesifikasi</th>
                            <th>Kondisi</th>
                            <th class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($machine->components as $comp)
                            <tr>
                                <td>
                                    <div class="font-semibold cmms-text-primary">{{ $comp->name }}</div>
                                    <div class="text-xs cmms-num cmms-text-muted mt-0.5">{{ $comp->code }}</div>
                                </td>
                                <td class="text-xs cmms-text-secondary">
                                    {{ $comp->specification ?? '-' }}
                                    @if($comp->lifespan_hours)
                                        <div class="text-[11px] cmms-text-muted mt-0.5">Umur pakai: <span class="cmms-num">{{ number_format($comp->lifespan_hours) }} jam</span></div>
                                    @endif
                                </td>
                                <td>
                                    <span class="status-badge {{ $comp->conditionBadgeClass() }}">{{ $comp->conditionLabel() }}</span>
                                </td>
                                <td class="text-right">
                                    <form action="{{ route('master.machines.components.destroy', [$machine, $comp]) }}" method="POST" onsubmit="return confirm('Hapus komponen ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" data-loading-text="off" class="cmms-row-action" style="color: var(--status-danger-fg);">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="py-6 text-center text-xs cmms-text-muted">Belum ada komponen terdaftar. Tambahkan komponen melalui form di bawah.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Add Component Form -->
        <div class="cmms-panel p-5">
            <h3 class="text-sm font-bold cmms-text-primary mb-4">Tambah Komponen Baru ke {{ $machine->code }}</h3>
            <form method="POST" action="{{ route('master.machines.components.store', $machine) }}" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div>
                        <label for="comp-code" class="cmms-label">Kode Komponen *</label>
                        <input id="comp-code" type="text" name="code" required placeholder="CMP01-VLV" class="cmms-input font-mono">
                    </div>
                    <div>
                        <label for="comp-name" class="cmms-label">Nama Komponen *</label>
                        <input id="comp-name" type="text" name="name" required placeholder="Discharge Check Valve" class="cmms-input">
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
                    <div>
                        <label for="comp-spec" class="cmms-label">Spesifikasi</label>
                        <input id="comp-spec" type="text" name="specification" placeholder="PN40 DN150" class="cmms-input">
                    </div>
                    <div>
                        <label for="comp-cond" class="cmms-label">Kondisi *</label>
                        <select id="comp-cond" name="condition" required class="cmms-input">
                            <option value="good">Baik</option>
                            <option value="warning">Perlu Pantauan</option>
                            <option value="critical">Kritis</option>
                            <option value="replaced">Sudah Diganti</option>
                        </select>
                    </div>
                    <div>
                        <label for="comp-life" class="cmms-label">Umur Pakai (Jam)</label>
                        <input id="comp-life" type="number" name="lifespan_hours" min="0" placeholder="12000" class="cmms-input font-mono">
                    </div>
                </div>
                <div class="flex justify-end pt-2">
                    <button type="submit" class="cmms-btn cmms-btn-primary">Simpan Komponen</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
