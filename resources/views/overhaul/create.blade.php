@extends('layouts.app')

@section('title', 'Buat Proyek Overhaul Terjadwal')
@section('header', 'Buat Proyek Overhaul Terjadwal & Work Order')
@section('subheader', 'Tentukan ruang lingkup, anggaran, alokasi teknisi, dan target jadwal untuk diajukan ke Manajer Operasional')

@section('content')
<form method="POST" action="{{ route('overhaul.store') }}" class="space-y-5 max-w-4xl">
    @csrf

    <!-- Section 1: Project Scope -->
    <section class="cmms-panel p-6 space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-2 pb-3" style="border-bottom: 1px solid var(--border-subtle);">
            <h2 class="text-sm font-bold cmms-text-primary">1. Rencana &amp; Ruang Lingkup Proyek Overhaul</h2>
            <span class="status-badge status-badge--warn">Status Awal: Menunggu Approval Manajer</span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label for="ovh-code" class="cmms-label">Kode Proyek *</label>
                <input id="ovh-code" type="text" name="project_code" value="{{ old('project_code', $defaultCode) }}" required class="cmms-input font-mono">
            </div>
            <div>
                <label for="ovh-machine" class="cmms-label">Unit Mesin *</label>
                <select id="ovh-machine" name="machine_id" required class="cmms-input">
                    <option value="">Pilih Mesin</option>
                    @foreach($machines as $m)
                        <option value="{{ $m->id }}" @selected(old('machine_id') == $m->id)>{{ $m->code }} ({{ $m->name }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="ovh-prio" class="cmms-label">Prioritas *</label>
                <select id="ovh-prio" name="priority" required class="cmms-input">
                    <option value="normal" @selected(old('priority') === 'normal')>Normal</option>
                    <option value="high" @selected(old('priority', 'high') === 'high')>High</option>
                    <option value="critical" @selected(old('priority') === 'critical')>Critical</option>
                </select>
            </div>
        </div>

        <div>
            <label for="ovh-title" class="cmms-label">Judul Proyek Overhaul *</label>
            <input id="ovh-title" type="text" name="title" value="{{ old('title') }}" required placeholder="Major Overhaul Turbin / Kompresor 20.000 Jam" class="cmms-input">
        </div>

        <div>
            <label for="ovh-scope" class="cmms-label">Ruang Lingkup Pekerjaan (Scope of Work) *</label>
            <textarea id="ovh-scope" name="scope_description" rows="3" required placeholder="Jelaskan lingkup pembongkaran, komponen yang diinspeksi/diganti, pengujian NDT, dan target performa..." class="cmms-input">{{ old('scope_description') }}</textarea>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="ovh-budget" class="cmms-label">Estimasi Total Anggaran / RAB (Rp) *</label>
                <input id="ovh-budget" type="number" name="estimated_budget" min="0" step="10000" value="{{ old('estimated_budget', 25000000) }}" required class="cmms-input font-mono">
            </div>
            <div>
                <label for="ovh-labor" class="cmms-label">Estimasi Biaya Jasa / Tenaga Kerja (Rp)</label>
                <input id="ovh-labor" type="number" name="estimated_labor_cost" min="0" step="10000" value="{{ old('estimated_labor_cost', 5000000) }}" class="cmms-input font-mono">
            </div>
        </div>
    </section>

    <!-- Section 2: Technician Allocation & Schedule -->
    <section class="cmms-panel p-6 space-y-5" style="border-left: 3px solid var(--accent);">
        <div class="flex flex-wrap items-center justify-between gap-2 pb-3" style="border-bottom: 1px solid var(--border-subtle);">
            <div>
                <h2 class="text-sm font-bold cmms-text-primary">2. Alokasi Teknisi &amp; Target Waktu</h2>
                <p class="text-xs cmms-text-muted mt-0.5">Bagian wajib (relasi include) saat menerbitkan Proyek Overhaul &amp; Work Order</p>
            </div>
            <span class="status-badge status-badge--accent">Wajib Dilengkapi</span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label for="ovh-start" class="cmms-label">Target Tanggal Mulai *</label>
                <input id="ovh-start" type="date" name="target_start_date" value="{{ old('target_start_date', now()->addDays(5)->format('Y-m-d')) }}" required class="cmms-input">
            </div>
            <div>
                <label for="ovh-end" class="cmms-label">Target Tanggal Selesai *</label>
                <input id="ovh-end" type="date" name="target_end_date" value="{{ old('target_end_date', now()->addDays(14)->format('Y-m-d')) }}" required class="cmms-input">
            </div>
            <div>
                <label for="ovh-lead" class="cmms-label">Lead Teknisi / PIC Work Order *</label>
                <select id="ovh-lead" name="lead_technician_id" required class="cmms-input">
                    @foreach($technicians as $t)
                        <option value="{{ $t->id }}" @selected(old('lead_technician_id') == $t->id)>{{ $t->name }} ({{ $t->employee_code }})</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div>
            <div class="cmms-label mb-2">Alokasi Tim Teknisi &amp; Target Jam Kerja (pilih minimal 1 teknisi) *</div>
            <div class="space-y-2.5">
                @foreach($technicians as $t)
                    <div class="cmms-panel-subtle grid grid-cols-1 md:grid-cols-12 gap-3 items-center p-3">
                        <label for="tech-chk-{{ $t->id }}" class="md:col-span-4 flex items-center gap-2.5">
                            <input id="tech-chk-{{ $t->id }}" type="checkbox" name="technician_ids[]" value="{{ $t->id }}"
                                @checked(in_array($t->id, old('technician_ids', [$technicians->first()?->id])))
                                class="w-4 h-4 accent-[#C2410C]">
                            <div class="min-w-0">
                                <div class="text-sm font-semibold cmms-text-primary">{{ $t->name }}</div>
                                <div class="text-[11px] cmms-text-muted">{{ $t->specialization }}</div>
                            </div>
                        </label>
                        <div class="md:col-span-5">
                            <label for="tech-role-{{ $t->id }}" class="sr-only">Peran {{ $t->name }}</label>
                            <input id="tech-role-{{ $t->id }}" type="text" name="technician_roles[{{ $t->id }}]" value="{{ old('technician_roles.'.$t->id, $loop->first ? 'Lead Mekanik Overhaul' : 'Teknisi Pelaksana') }}"
                                placeholder="Peran di proyek" class="cmms-input !min-h-[38px] text-xs">
                        </div>
                        <div class="md:col-span-3 flex items-center gap-2">
                            <label for="tech-hrs-{{ $t->id }}" class="sr-only">Target jam {{ $t->name }}</label>
                            <input id="tech-hrs-{{ $t->id }}" type="number" name="technician_hours[{{ $t->id }}]" min="1" step="1" value="{{ old('technician_hours.'.$t->id, 32) }}"
                                class="cmms-input !min-h-[38px] text-xs font-mono">
                            <span class="text-xs cmms-text-muted shrink-0">jam</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div>
            <label for="ovh-chk" class="cmms-label">Checklist Inspeksi Standar Work Order (1 baris = 1 item)</label>
            <textarea id="ovh-chk" name="checklist_lines" rows="4" class="cmms-input font-mono text-xs">{{ old('checklist_lines', "Verifikasi LOTO & isolasi seluruh sumber energi\nDokumentasi kondisi komponen saat pembongkaran\nInspeksi dimensi, clearance & NDT komponen kritis\nPenggantian sparepart sesuai spesifikasi pabrikan\nAlignment & commissioning uji beban akhir") }}</textarea>
        </div>
    </section>

    <div class="flex items-center justify-end gap-3">
        <a href="{{ route('overhaul.index') }}" class="cmms-btn cmms-btn-secondary">Batal</a>
        <button type="submit" class="cmms-btn cmms-btn-primary">
            Simpan &amp; Ajukan Approval Manajer
        </button>
    </div>
</form>
@endsection
