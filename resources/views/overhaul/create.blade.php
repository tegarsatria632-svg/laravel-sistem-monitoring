@extends('layouts.app')

@section('title', 'Buat Proyek Overhaul Terjadwal')
@section('header', 'Buat Proyek Overhaul Terjadwal & Work Order')
@section('subheader', 'Relasi <<include>> wajib: Alokasi Teknisi & Target Waktu serta Pengajuan Approval Manajer Operasional')

@section('content')
<form method="POST" action="{{ route('overhaul.store') }}" class="space-y-6 max-w-4xl">
    @csrf

    <!-- Informasi Proyek -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-4">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <h2 class="text-base font-bold text-slate-900">1. Rencana &amp; Ruang Lingkup Proyek Overhaul</h2>
            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-amber-100 text-amber-800">Status Awal: Menunggu Approval Manajer</span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Kode Proyek *</label>
                <input type="text" name="project_code" value="{{ old('project_code', $defaultCode) }}" required class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm font-mono">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Unit Mesin *</label>
                <select name="machine_id" required class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
                    <option value="">-- Pilih Mesin --</option>
                    @foreach($machines as $m)
                        <option value="{{ $m->id }}" @selected(old('machine_id') == $m->id)>{{ $m->code }} — {{ $m->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Prioritas *</label>
                <select name="priority" required class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
                    <option value="normal" @selected(old('priority') === 'normal')>Normal</option>
                    <option value="high" @selected(old('priority', 'high') === 'high')>High</option>
                    <option value="critical" @selected(old('priority') === 'critical')>Critical</option>
                </select>
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Judul Proyek Overhaul *</label>
            <input type="text" name="title" value="{{ old('title') }}" required placeholder="Major Overhaul Turbin / Kompresor 20.000 Jam" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Ruang Lingkup Pekerjaan (Scope of Work) *</label>
            <textarea name="scope_description" rows="3" required placeholder="Jelaskan lingkup pembongkaran, komponen yang diinspeksi/diganti, pengujian NDT, dan target performa..." class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">{{ old('scope_description') }}</textarea>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Estimasi Total Anggaran / RAB (Rp) *</label>
                <input type="number" name="estimated_budget" min="0" step="10000" value="{{ old('estimated_budget', 25000000) }}" required class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm font-mono">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Estimasi Biaya Jasa / Tenaga Kerja (Rp)</label>
                <input type="number" name="estimated_labor_cost" min="0" step="10000" value="{{ old('estimated_labor_cost', 5000000) }}" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm font-mono">
            </div>
        </div>
    </div>

    <!-- <<include>> Alokasi Teknisi & Target Waktu -->
    <div class="bg-white rounded-2xl border-2 border-blue-200 p-6 shadow-xs space-y-5">
        <div class="flex items-center justify-between border-b border-blue-100 pb-3">
            <div>
                <h2 class="text-base font-bold text-slate-900">2. Alokasi Teknisi &amp; Target Waktu</h2>
                <p class="text-xs text-slate-500">Bagian wajib (<code class="text-blue-700 font-semibold">&lt;&lt;include&gt;&gt;</code>) saat menerbitkan Proyek Overhaul &amp; Work Order</p>
            </div>
            <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-blue-100 text-blue-800">&lt;&lt;include&gt;&gt; WAJIB</span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Target Tanggal Mulai *</label>
                <input type="date" name="target_start_date" value="{{ old('target_start_date', now()->addDays(5)->format('Y-m-d')) }}" required class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Target Tanggal Selesai *</label>
                <input type="date" name="target_end_date" value="{{ old('target_end_date', now()->addDays(14)->format('Y-m-d')) }}" required class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Lead Teknisi / PIC Work Order *</label>
                <select name="lead_technician_id" required class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
                    @foreach($technicians as $t)
                        <option value="{{ $t->id }}" @selected(old('lead_technician_id') == $t->id)>{{ $t->name }} ({{ $t->employee_code }})</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-2">Alokasi Tim Teknisi &amp; Target Jam Kerja (pilih minimal 1 teknisi) *</label>
            <div class="space-y-2.5">
                @foreach($technicians as $t)
                    <div class="grid grid-cols-1 md:grid-cols-12 gap-3 items-center p-3 rounded-xl border border-slate-200 bg-slate-50/70">
                        <label class="md:col-span-4 flex items-center gap-2.5 cursor-pointer">
                            <input type="checkbox" name="technician_ids[]" value="{{ $t->id }}"
                                @checked(in_array($t->id, old('technician_ids', [$technicians->first()?->id])))
                                class="rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                            <div>
                                <div class="text-sm font-semibold text-slate-900">{{ $t->name }}</div>
                                <div class="text-[11px] text-slate-500">{{ $t->specialization }}</div>
                            </div>
                        </label>
                        <div class="md:col-span-5">
                            <input type="text" name="technician_roles[{{ $t->id }}]" value="{{ old('technician_roles.'.$t->id, $loop->first ? 'Lead Mekanik Overhaul' : 'Teknisi Pelaksana') }}"
                                placeholder="Peran di proyek" class="w-full px-3 py-1.5 rounded-lg border border-slate-300 bg-white text-xs">
                        </div>
                        <div class="md:col-span-3 flex items-center gap-1.5">
                            <input type="number" name="technician_hours[{{ $t->id }}]" min="1" step="1" value="{{ old('technician_hours.'.$t->id, 32) }}"
                                class="w-full px-3 py-1.5 rounded-lg border border-slate-300 bg-white text-xs font-mono">
                            <span class="text-xs text-slate-500 shrink-0">jam</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Checklist Inspeksi Standar Work Order (1 baris = 1 item)</label>
            <textarea name="checklist_lines" rows="4" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm font-mono">{{ old('checklist_lines', "Verifikasi LOTO & isolasi seluruh sumber energi\nDokumentasi kondisi komponen saat pembongkaran\nInspeksi dimensi, clearance & NDT komponen kritis\nPenggantian sparepart sesuai spesifikasi pabrikan\nAlignment & commissioning uji beban akhir") }}</textarea>
        </div>
    </div>

    <div class="flex items-center justify-end gap-3">
        <a href="{{ route('overhaul.index') }}" class="px-4 py-2.5 rounded-xl border border-slate-300 bg-white text-slate-700 text-sm font-medium">Batal</a>
        <button type="submit" class="px-6 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold shadow-sm cursor-pointer">
            Simpan &amp; Ajukan Approval Manajer
        </button>
    </div>
</form>
@endsection
