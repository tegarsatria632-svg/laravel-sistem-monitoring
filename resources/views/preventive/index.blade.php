@extends('layouts.app')

@section('title', 'Jadwal Preventive Maintenance Rutin')
@section('header', 'Jadwal Preventive Maintenance Rutin')
@section('subheader', 'Atur interval pemeliharaan berkala dan terbitkan Work Order langsung ke teknisi')

@section('header-actions')
    <a href="{{ route('preventive.create') }}" class="cmms-btn cmms-btn-primary">
        + Buat Jadwal PM
    </a>
@endsection

@section('content')
<div class="cmms-panel overflow-hidden">
    <div class="overflow-x-auto">
        <table class="cmms-table">
            <thead>
                <tr>
                    <th>Kode &amp; Tugas PM</th>
                    <th>Mesin</th>
                    <th>Frekuensi</th>
                    <th>Jadwal Berikutnya</th>
                    <th>Teknisi</th>
                    <th>Status</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($schedules as $sch)
                    <tr>
                        <td>
                            <div class="font-bold cmms-text-primary">{{ $sch->title }}</div>
                            <div class="text-xs cmms-num cmms-text-muted mt-0.5">{{ $sch->schedule_code }} | {{ count($sch->checklist_template ?? []) }} item checklist | Est. Rp {{ number_format($sch->estimated_cost, 0, ',', '.') }}</div>
                        </td>
                        <td>
                            <div class="font-medium cmms-text-primary">{{ $sch->machine->name }}</div>
                            <div class="text-xs cmms-num cmms-text-muted">{{ $sch->machine->code }}</div>
                        </td>
                        <td class="text-xs cmms-text-secondary">{{ $sch->frequencyLabel() }}</td>
                        <td>
                            <span class="status-badge {{ $sch->isOverdue() ? 'status-badge--danger' : 'status-badge--neutral' }}">
                                {{ $sch->next_due_date->format('d M Y') }}
                            </span>
                            @if($sch->isOverdue())
                                <div class="text-[11px] font-semibold mt-1" style="color: var(--status-danger-fg);">Melewati jadwal</div>
                            @endif
                        </td>
                        <td class="text-xs cmms-text-secondary">{{ $sch->assignedTechnician?->name ?? 'Belum dipilih' }}</td>
                        <td>
                            <span class="status-badge {{ $sch->is_active ? 'status-badge--ok' : 'status-badge--neutral' }}">
                                {{ $sch->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="text-right whitespace-nowrap">
                            <form method="POST" action="{{ route('preventive.generate-wo', $sch) }}" class="inline">
                                @csrf
                                <button type="submit" class="cmms-btn cmms-btn-primary !min-h-[34px] !px-3 !py-1 text-xs mr-1">
                                    Terbitkan WO
                                </button>
                            </form>
                            <a href="{{ route('preventive.edit', $sch) }}" class="cmms-row-action cmms-text-secondary">Edit</a>
                            <form method="POST" action="{{ route('preventive.destroy', $sch) }}" class="inline" onsubmit="return confirm('Hapus jadwal PM ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" data-loading-text="off" class="cmms-row-action" style="color: var(--status-danger-fg);">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="py-10 text-center">
                            <p class="text-sm cmms-text-muted">Belum ada jadwal Preventive Maintenance terdaftar.</p>
                            <a href="{{ route('preventive.create') }}" class="cmms-btn cmms-btn-primary mt-3">+ Buat Jadwal PM Pertama</a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($schedules->hasPages())
        <div class="px-5 py-3" style="border-top: 1px solid var(--border-subtle);">{{ $schedules->links() }}</div>
    @endif
</div>
@endsection
