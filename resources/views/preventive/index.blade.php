@extends('layouts.app')

@section('title', 'Jadwal Preventive Maintenance Rutin')
@section('header', 'Kelola Jadwal Preventive Maintenance Rutin')
@section('subheader', 'Atur interval pemeliharaan berkala dan terbitkan Work Order langsung ke teknisi')

@section('header-actions')
    <a href="{{ route('preventive.create') }}" class="px-4 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold shadow-sm">
        + Buat Jadwal PM
    </a>
@endsection

@section('content')
<div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                <tr>
                    <th class="px-5 py-3.5">Kode &amp; Tugas PM</th>
                    <th class="px-5 py-3.5">Mesin</th>
                    <th class="px-5 py-3.5">Frekuensi</th>
                    <th class="px-5 py-3.5">Jadwal Berikutnya</th>
                    <th class="px-5 py-3.5">Teknisi</th>
                    <th class="px-5 py-3.5">Status</th>
                    <th class="px-5 py-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($schedules as $sch)
                    <tr class="hover:bg-slate-50/70">
                        <td class="px-5 py-4">
                            <div class="font-bold text-slate-900">{{ $sch->title }}</div>
                            <div class="text-xs font-mono text-slate-500">{{ $sch->schedule_code }} • {{ count($sch->checklist_template ?? []) }} item checklist • Est. Rp {{ number_format($sch->estimated_cost, 0, ',', '.') }}</div>
                        </td>
                        <td class="px-5 py-4">
                            <div class="font-medium text-slate-800">{{ $sch->machine->name }}</div>
                            <div class="text-xs font-mono text-slate-500">{{ $sch->machine->code }}</div>
                        </td>
                        <td class="px-5 py-4 text-xs text-slate-700">{{ $sch->frequencyLabel() }}</td>
                        <td class="px-5 py-4">
                            <span class="px-2.5 py-1 rounded-full text-xs font-bold {{ $sch->isOverdue() ? 'bg-rose-100 text-rose-700' : 'bg-sky-100 text-sky-700' }}">
                                {{ $sch->next_due_date->format('d M Y') }}
                            </span>
                            @if($sch->isOverdue())
                                <div class="text-[11px] font-semibold text-rose-600 mt-0.5">Melewati jadwal!</div>
                            @endif
                        </td>
                        <td class="px-5 py-4 text-xs text-slate-700">{{ $sch->assignedTechnician?->name ?? 'Belum dipilih' }}</td>
                        <td class="px-5 py-4">
                            <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $sch->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                                {{ $sch->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="px-5 py-4 text-right whitespace-nowrap">
                            <form method="POST" action="{{ route('preventive.generate-wo', $sch) }}" class="inline">
                                @csrf
                                <button type="submit" class="px-3 py-1.5 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold mr-2 cursor-pointer">
                                    Terbitkan WO
                                </button>
                            </form>
                            <a href="{{ route('preventive.edit', $sch) }}" class="text-xs font-semibold text-slate-600 hover:underline mr-2">Edit</a>
                            <form method="POST" action="{{ route('preventive.destroy', $sch) }}" class="inline" onsubmit="return confirm('Hapus jadwal PM ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-xs font-semibold text-rose-600 hover:underline cursor-pointer">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-5 py-8 text-center text-slate-500">Belum ada jadwal Preventive Maintenance.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-5 py-3 border-t border-slate-100">{{ $schedules->links() }}</div>
</div>
@endsection
