@extends('layouts.app')

@section('title', 'Catat Pemakaian Sparepart & Biaya')
@section('header', 'Catat Pemakaian Sparepart & Biaya')
@section('subheader', 'Penggunaan sparepart otomatis mengurangi stok gudang dan menghitung biaya aktual Work Order & Overhaul')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
    <!-- Entry Form -->
    <div class="lg:col-span-5">
        <div class="cmms-panel p-6">
            <h2 class="text-sm font-bold cmms-text-primary pb-3 mb-4" style="border-bottom: 1px solid var(--border-subtle);">Form Pemakaian Sparepart</h2>
            <form method="POST" action="{{ route('technician.spareparts.store') }}" class="space-y-4">
                @csrf
                <div>
                    <label for="sp-wo" class="cmms-label">Work Order Aktif *</label>
                    <select id="sp-wo" name="work_order_id" required class="cmms-input">
                        <option value="">Pilih Work Order</option>
                        @foreach($activeWorkOrders as $wo)
                            <option value="{{ $wo->id }}" @selected(old('work_order_id') == $wo->id)>{{ $wo->wo_number }} | {{ $wo->machine->code }} ({{ $wo->title }})</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="sparepart-select" class="cmms-label">Sparepart dari Gudang *</label>
                    <select id="sparepart-select" name="sparepart_id" required onchange="updateSubtotalPreview()" class="cmms-input">
                        <option value="" data-price="0" data-stock="0">Pilih Sparepart</option>
                        @foreach($spareparts as $sp)
                            <option value="{{ $sp->id }}" data-price="{{ $sp->unit_price }}" data-stock="{{ $sp->stock }}" data-unit="{{ $sp->unit }}" @selected(old('sparepart_id') == $sp->id)>
                                {{ $sp->code }} ({{ $sp->name }}) | Stok: {{ $sp->stock }} {{ $sp->unit }} | Rp {{ number_format($sp->unit_price, 0, ',', '.') }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="qty-input" class="cmms-label">Jumlah Dipakai *</label>
                        <input id="qty-input" type="number" name="quantity" min="1" value="{{ old('quantity', 1) }}" required oninput="updateSubtotalPreview()" class="cmms-input font-mono">
                    </div>
                    <div>
                        <label for="usage-date" class="cmms-label">Tanggal Pemakaian *</label>
                        <input id="usage-date" type="date" name="usage_date" value="{{ old('usage_date', now()->format('Y-m-d')) }}" required class="cmms-input">
                    </div>
                </div>

                <div>
                    <label for="add-cost-input" class="cmms-label">Biaya Tambahan / Konsumabel / Jasa Khusus (Rp)</label>
                    <input id="add-cost-input" type="number" name="additional_cost" min="0" step="5000" value="{{ old('additional_cost', 0) }}" oninput="updateSubtotalPreview()" class="cmms-input font-mono">
                </div>

                <div class="cmms-panel-subtle p-3.5 flex items-center justify-between">
                    <span class="text-xs font-semibold cmms-text-secondary">Estimasi Subtotal Biaya</span>
                    <span id="subtotal-preview" class="cmms-num text-base font-bold" style="color: var(--status-ok-fg);">Rp 0</span>
                </div>

                <div>
                    <label for="sp-notes" class="cmms-label">Catatan Pemakaian</label>
                    <textarea id="sp-notes" name="notes" rows="2" placeholder="Keterangan lokasi pemasangan atau komponen..." class="cmms-input">{{ old('notes') }}</textarea>
                </div>

                <button type="submit" class="cmms-btn cmms-btn-primary w-full !min-h-[44px]">
                    Simpan Pemakaian Sparepart &amp; Biaya
                </button>
            </form>
        </div>
    </div>

    <!-- History Table -->
    <div class="lg:col-span-7">
        <div class="cmms-panel overflow-hidden">
            <div class="cmms-panel-header">
                <h2 class="text-sm font-bold cmms-text-primary">Riwayat Pemakaian Sparepart Anda</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="cmms-table">
                    <thead>
                        <tr>
                            <th>Tanggal / WO</th>
                            <th>Sparepart</th>
                            <th>Qty</th>
                            <th class="text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($usages as $u)
                            <tr>
                                <td>
                                    <span class="cmms-mono-code">{{ $u->workOrder->wo_number }}</span>
                                    <div class="text-[11px] cmms-text-muted mt-1">{{ $u->usage_date->format('d M Y') }} | {{ $u->workOrder->machine->code }}</div>
                                </td>
                                <td>
                                    <div class="text-xs font-semibold cmms-text-primary">{{ $u->sparepart->name }}</div>
                                    @if($u->notes)
                                        <div class="text-[11px] cmms-text-muted mt-0.5">{{ $u->notes }}</div>
                                    @endif
                                </td>
                                <td class="text-xs cmms-num cmms-text-secondary">{{ $u->quantity }} {{ $u->sparepart->unit }}</td>
                                <td class="text-right cmms-num text-xs font-bold" style="color: var(--status-ok-fg);">
                                    Rp {{ number_format($u->subtotal, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="py-8 text-center text-xs cmms-text-muted">Belum ada catatan pemakaian sparepart.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($usages->hasPages())
                <div class="px-4 py-3" style="border-top: 1px solid var(--border-subtle);">{{ $usages->links() }}</div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function updateSubtotalPreview() {
    const sel = document.getElementById('sparepart-select');
    const opt = sel.options[sel.selectedIndex];
    const price = parseFloat(opt?.dataset?.price || 0);
    const qty = parseInt(document.getElementById('qty-input').value || 0, 10);
    const add = parseFloat(document.getElementById('add-cost-input').value || 0);
    const total = (price * qty) + add;
    document.getElementById('subtotal-preview').textContent = 'Rp ' + total.toLocaleString('id-ID');
}
document.addEventListener('DOMContentLoaded', updateSubtotalPreview);
</script>
@endpush
