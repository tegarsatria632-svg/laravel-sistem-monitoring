@extends('layouts.app')

@section('title', 'Catat Pemakaian Sparepart & Biaya')
@section('header', 'Catat Pemakaian Sparepart & Biaya')
@section('subheader', 'Penggunaan sparepart otomatis mengurangi stok gudang dan menghitung biaya aktual Work Order & Overhaul')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <!-- Entry Form -->
    <div class="lg:col-span-5">
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs">
            <h2 class="text-base font-bold text-slate-900 mb-4">Form Pemakaian Sparepart</h2>
            <form method="POST" action="{{ route('technician.spareparts.store') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Work Order Aktif *</label>
                    <select name="work_order_id" required class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
                        <option value="">-- Pilih Work Order --</option>
                        @foreach($activeWorkOrders as $wo)
                            <option value="{{ $wo->id }}" @selected(old('work_order_id') == $wo->id)>{{ $wo->wo_number }} — {{ $wo->machine->code }} ({{ $wo->title }})</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Sparepart dari Gudang *</label>
                    <select id="sparepart-select" name="sparepart_id" required onchange="updateSubtotalPreview()" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
                        <option value="" data-price="0" data-stock="0">-- Pilih Sparepart --</option>
                        @foreach($spareparts as $sp)
                            <option value="{{ $sp->id }}" data-price="{{ $sp->unit_price }}" data-stock="{{ $sp->stock }}" data-unit="{{ $sp->unit }}" @selected(old('sparepart_id') == $sp->id)>
                                {{ $sp->code }} — {{ $sp->name }} (Stok: {{ $sp->stock }} {{ $sp->unit }} • Rp {{ number_format($sp->unit_price, 0, ',', '.') }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Jumlah Dipakai *</label>
                        <input id="qty-input" type="number" name="quantity" min="1" value="{{ old('quantity', 1) }}" required oninput="updateSubtotalPreview()" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm font-mono">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal Pemakaian *</label>
                        <input type="date" name="usage_date" value="{{ old('usage_date', now()->format('Y-m-d')) }}" required class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Biaya Tambahan / Konsumabel / Jasa Khusus (Rp)</label>
                    <input id="add-cost-input" type="number" name="additional_cost" min="0" step="5000" value="{{ old('additional_cost', 0) }}" oninput="updateSubtotalPreview()" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm font-mono">
                </div>

                <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 flex items-center justify-between">
                    <span class="text-xs font-semibold text-slate-600">Estimasi Subtotal Biaya</span>
                    <span id="subtotal-preview" class="font-mono text-base font-extrabold text-emerald-700">Rp 0</span>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Catatan Pemakaian</label>
                    <textarea name="notes" rows="2" placeholder="Keterangan lokasi pemasangan / komponen..." class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">{{ old('notes') }}</textarea>
                </div>

                <button type="submit" class="w-full py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold shadow-sm cursor-pointer">
                    Simpan Pemakaian Sparepart &amp; Biaya
                </button>
            </form>
        </div>
    </div>

    <!-- History Table -->
    <div class="lg:col-span-7">
        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-200">
                <h2 class="text-base font-bold text-slate-900">Riwayat Pemakaian Sparepart Anda</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="px-4 py-3">Tanggal / WO</th>
                            <th class="px-4 py-3">Sparepart</th>
                            <th class="px-4 py-3">Qty</th>
                            <th class="px-4 py-3 text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($usages as $u)
                            <tr>
                                <td class="px-4 py-3">
                                    <div class="font-mono text-xs font-bold text-blue-700">{{ $u->workOrder->wo_number }}</div>
                                    <div class="text-[11px] text-slate-500">{{ $u->usage_date->format('d M Y') }} • {{ $u->workOrder->machine->code }}</div>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="text-xs font-semibold text-slate-900">{{ $u->sparepart->name }}</div>
                                    @if($u->notes)
                                        <div class="text-[11px] text-slate-500">{{ $u->notes }}</div>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-xs font-mono">{{ $u->quantity }} {{ $u->sparepart->unit }}</td>
                                <td class="px-4 py-3 text-right font-mono text-xs font-bold text-emerald-700">
                                    Rp {{ number_format($u->subtotal, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-4 py-8 text-center text-xs text-slate-500">Belum ada catatan pemakaian sparepart.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-4 py-3 border-t border-slate-100">{{ $usages->links() }}</div>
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
