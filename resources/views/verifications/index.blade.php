@extends('layouts.app')

@section('title', 'Verifikasi Penyelesaian Pekerjaan (Closing WO)')
@section('header', 'Verifikasi Penyelesaian Pekerjaan (Closing WO)')
@section('subheader', 'Periksa kelengkapan foto bukti, checklist inspeksi, sparepart, dan temuan insidental sebelum menutup Work Order')

@section('content')
<div class="space-y-5">
    <!-- Pending Verification Queue -->
    <div class="cmms-panel overflow-hidden">
        <div class="cmms-panel-header" style="background-color: var(--status-warn-bg); border-bottom-color: var(--status-warn-border);">
            <h2 class="text-sm font-bold" style="color: var(--status-warn-fg);">Antrian Menunggu Verifikasi ({{ $pendingVerifications->count() }})</h2>
            <p class="text-xs mt-0.5" style="color: var(--status-warn-fg);">Work Order yang telah diselesaikan teknisi (100%) dan siap dilakukan Closing WO</p>
        </div>

        <div class="divide-y cmms-divider-strong">
            @forelse($pendingVerifications as $wo)
                <div class="p-5 space-y-4">
                    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="cmms-mono-code">{{ $wo->wo_number }}</span>
                                <span class="text-xs font-semibold cmms-text-secondary">{{ $wo->machine->code }} ({{ $wo->machine->name }})</span>
                                <span class="text-xs cmms-text-muted">| {{ $wo->typeLabel() }}</span>
                            </div>
                            <a href="{{ route('work-orders.show', $wo) }}" class="mt-1.5 block text-base font-bold cmms-text-primary hover:text-[var(--accent-text)]">{{ $wo->title }}</a>
                            <div class="mt-1 text-xs cmms-text-muted">
                                Teknisi: <strong class="cmms-text-secondary">{{ $wo->assignedTechnician?->name }}</strong> |
                                {{ $wo->progressUpdates->count() }} Log Foto &amp; Checklist |
                                {{ $wo->sparepartUsages->count() }} Sparepart |
                                Total Biaya: <strong class="cmms-num" style="color: var(--status-ok-fg);">Rp {{ number_format($wo->total_cost, 0, ',', '.') }}</strong>
                            </div>
                        </div>
                        <a href="{{ route('work-orders.show', $wo) }}" class="cmms-btn cmms-btn-secondary shrink-0">
                            Tinjau Bukti Foto &amp; Checklist
                        </a>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 pt-4" style="border-top: 1px solid var(--border-subtle);">
                        <!-- Form Close WO -->
                        <form method="POST" action="{{ route('verifications.close', $wo) }}" class="p-4 rounded-[6px] space-y-3" style="background-color: var(--status-ok-bg); border: 1px solid var(--status-ok-border);">
                            @csrf
                            <div class="text-xs font-bold" style="color: var(--status-ok-fg);">Setujui &amp; Tutup Work Order (Closing WO)</div>
                            <div>
                                <label for="status-after-{{ $wo->id }}" class="cmms-label">Status Mesin Pasca Pekerjaan *</label>
                                <select id="status-after-{{ $wo->id }}" name="machine_status_after" required class="cmms-input text-xs">
                                    <option value="operational">Operasional (Kembali Beroperasi Normal)</option>
                                    <option value="standby">Standby</option>
                                    <option value="maintenance">Masih Perlu Maintenance Lanjutan</option>
                                </select>
                            </div>
                            <div>
                                <label for="close-note-{{ $wo->id }}" class="cmms-label">Catatan Verifikasi Closing</label>
                                <input id="close-note-{{ $wo->id }}" type="text" name="verification_notes" placeholder="Bukti foto dan checklist terverifikasi lengkap." class="cmms-input text-xs">
                            </div>
                            <button type="submit" class="cmms-btn cmms-btn-ok">
                                Verifikasi &amp; Closing WO
                            </button>
                        </form>

                        <!-- Form Return for Revision -->
                        <form method="POST" action="{{ route('verifications.revise', $wo) }}" class="p-4 rounded-[6px] space-y-3" style="background-color: var(--status-warn-bg); border: 1px solid var(--status-warn-border);">
                            @csrf
                            <div class="text-xs font-bold" style="color: var(--status-warn-fg);">Kembalikan ke Teknisi (Perlu Revisi)</div>
                            <div>
                                <label for="rev-note-{{ $wo->id }}" class="cmms-label">Catatan Revisi *</label>
                                <textarea id="rev-note-{{ $wo->id }}" name="verification_notes" rows="2" required placeholder="Contoh: Foto hasil alignment belum jelas atau checklist vibrasi belum lengkap..." class="cmms-input text-xs"></textarea>
                            </div>
                            <button type="submit" class="cmms-btn cmms-btn-warn">
                                Minta Revisi Teknisi
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="p-8 text-center text-sm cmms-text-muted">Tidak ada Work Order yang menunggu verifikasi saat ini.</div>
            @endforelse
        </div>
    </div>

    <!-- Closed History -->
    <div class="cmms-panel overflow-hidden">
        <div class="cmms-panel-header">
            <h2 class="text-sm font-bold cmms-text-primary">Riwayat Work Order Terverifikasi (Closed)</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="cmms-table">
                <thead>
                    <tr>
                        <th>No. WO</th>
                        <th>Mesin</th>
                        <th>Teknisi</th>
                        <th>Diverifikasi</th>
                        <th class="text-right">Total Biaya</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($closedWorkOrders as $closed)
                        <tr>
                            <td>
                                <a href="{{ route('work-orders.show', $closed) }}" class="cmms-mono-code hover:underline">{{ $closed->wo_number }}</a>
                                <div class="text-xs cmms-text-primary font-medium mt-1">{{ $closed->title }}</div>
                            </td>
                            <td class="text-xs cmms-num cmms-text-secondary">{{ $closed->machine->code }}</td>
                            <td class="text-xs cmms-text-secondary">{{ $closed->assignedTechnician?->name }}</td>
                            <td class="text-xs cmms-text-muted">{{ $closed->verified_at?->format('d M Y H:i') }} ({{ $closed->verifier?->name }})</td>
                            <td class="text-right cmms-num text-xs font-bold" style="color: var(--status-ok-fg);">Rp {{ number_format($closed->total_cost, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="py-6 text-center text-xs cmms-text-muted">Belum ada Work Order berstatus closed.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
