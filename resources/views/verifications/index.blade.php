@extends('layouts.app')

@section('title', 'Verifikasi Penyelesaian Pekerjaan (Closing WO)')
@section('header', 'Verifikasi Penyelesaian Pekerjaan (Closing WO)')
@section('subheader', 'Periksa kelengkapan foto bukti, checklist inspeksi, sparepart, dan temuan insidental sebelum menutup Work Order')

@section('content')
<div class="space-y-6">
    <!-- Pending Verification Queue -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-200 bg-purple-50/60 flex items-center justify-between">
            <div>
                <h2 class="text-base font-bold text-slate-900">Antrian Menunggu Verifikasi ({{ $pendingVerifications->count() }})</h2>
                <p class="text-xs text-slate-600">Work Order yang telah diselesaikan teknisi (100%) dan siap dilakukan Closing WO</p>
            </div>
        </div>

        <div class="divide-y divide-slate-200">
            @forelse($pendingVerifications as $wo)
                <div class="p-5 space-y-4">
                    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="font-mono text-xs font-bold text-purple-700 bg-purple-100 px-2 py-0.5 rounded">{{ $wo->wo_number }}</span>
                                <span class="text-xs font-semibold text-slate-600">{{ $wo->machine->code }} — {{ $wo->machine->name }}</span>
                                <span class="text-xs text-slate-400">• {{ $wo->typeLabel() }}</span>
                            </div>
                            <a href="{{ route('work-orders.show', $wo) }}" class="mt-1 block text-base font-bold text-slate-900 hover:text-blue-600">{{ $wo->title }}</a>
                            <div class="mt-1 text-xs text-slate-500">
                                Teknisi: <strong>{{ $wo->assignedTechnician?->name }}</strong> •
                                {{ $wo->progressUpdates->count() }} Log Foto &amp; Checklist •
                                {{ $wo->sparepartUsages->count() }} Sparepart •
                                Total Biaya: <strong class="text-emerald-700">Rp {{ number_format($wo->total_cost, 0, ',', '.') }}</strong>
                            </div>
                        </div>
                        <a href="{{ route('work-orders.show', $wo) }}" class="px-3.5 py-2 rounded-lg border border-slate-300 hover:bg-slate-50 text-xs font-semibold text-slate-700 shrink-0">
                            Tinjau Bukti Foto &amp; Checklist →
                        </a>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 pt-3 border-t border-slate-100">
                        <!-- Form Close WO -->
                        <form method="POST" action="{{ route('verifications.close', $wo) }}" class="p-4 rounded-xl bg-emerald-50/70 border border-emerald-200 space-y-3">
                            @csrf
                            <div class="text-xs font-bold text-emerald-900">Setujui &amp; Tutup Work Order (Closing WO)</div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Status Mesin Pasca Pekerjaan *</label>
                                <select name="machine_status_after" required class="w-full px-3 py-1.5 rounded-lg border border-emerald-300 bg-white text-xs">
                                    <option value="operational">Operasional (Kembali Beroperasi Normal)</option>
                                    <option value="standby">Standby</option>
                                    <option value="maintenance">Masih Perlu Maintenance Lanjutan</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Catatan Verifikasi Closing</label>
                                <input type="text" name="verification_notes" placeholder="Bukti foto & checklist terverifikasi lengkap." class="w-full px-3 py-1.5 rounded-lg border border-emerald-300 bg-white text-xs">
                            </div>
                            <button type="submit" class="px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold cursor-pointer">
                                ✓ Verifikasi &amp; Closing WO
                            </button>
                        </form>

                        <!-- Form Return for Revision -->
                        <form method="POST" action="{{ route('verifications.revise', $wo) }}" class="p-4 rounded-xl bg-amber-50/70 border border-amber-200 space-y-3">
                            @csrf
                            <div class="text-xs font-bold text-amber-900">Kembalikan ke Teknisi (Perlu Revisi)</div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Catatan Revisi *</label>
                                <textarea name="verification_notes" rows="2" required placeholder="Contoh: Foto hasil alignment belum jelas / checklist vibrasi belum lengkap..." class="w-full px-3 py-1.5 rounded-lg border border-amber-300 bg-white text-xs"></textarea>
                            </div>
                            <button type="submit" class="px-4 py-2 rounded-lg bg-amber-600 hover:bg-amber-700 text-white text-xs font-bold cursor-pointer">
                                ↩ Minta Revisi Teknisi
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="p-8 text-center text-sm text-slate-500">Tidak ada Work Order yang menunggu verifikasi saat ini.</div>
            @endforelse
        </div>
    </div>

    <!-- Closed History -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-200">
            <h2 class="text-sm font-bold text-slate-900">Riwayat Work Order Terverifikasi (Closed)</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="px-5 py-3">No. WO</th>
                        <th class="px-5 py-3">Mesin</th>
                        <th class="px-5 py-3">Teknisi</th>
                        <th class="px-5 py-3">Diverifikasi</th>
                        <th class="px-5 py-3">Total Biaya</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($closedWorkOrders as $closed)
                        <tr>
                            <td class="px-5 py-3">
                                <a href="{{ route('work-orders.show', $closed) }}" class="font-mono text-xs font-bold text-blue-700 hover:underline">{{ $closed->wo_number }}</a>
                                <div class="text-xs text-slate-700">{{ $closed->title }}</div>
                            </td>
                            <td class="px-5 py-3 text-xs">{{ $closed->machine->code }}</td>
                            <td class="px-5 py-3 text-xs">{{ $closed->assignedTechnician?->name }}</td>
                            <td class="px-5 py-3 text-xs text-slate-500">{{ $closed->verified_at?->format('d M Y H:i') }} ({{ $closed->verifier?->name }})</td>
                            <td class="px-5 py-3 font-mono text-xs font-bold text-emerald-700">Rp {{ number_format($closed->total_cost, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
