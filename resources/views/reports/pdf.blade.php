<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Histori Maintenance &amp; Overhaul</title>
    <style>
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 10px; color: #1e293b; margin: 0; }
        .header { border-bottom: 2px solid #0f172a; padding-bottom: 10px; margin-bottom: 14px; }
        .header h1 { font-size: 16px; margin: 0 0 4px 0; color: #0f172a; }
        .header p { margin: 0; font-size: 10px; color: #475569; }
        .kpi-table { width: 100%; border-collapse: collapse; margin-bottom: 14px; }
        .kpi-table td { border: 1px solid #cbd5e1; padding: 8px; background: #f8fafc; width: 25%; }
        .kpi-label { font-size: 9px; color: #64748b; text-transform: uppercase; }
        .kpi-value { font-size: 13px; font-weight: bold; color: #0f172a; margin-top: 2px; }
        h2 { font-size: 12px; color: #0f172a; margin: 14px 0 6px 0; padding-left: 6px; border-left: 3px solid #2563eb; }
        table.data { width: 100%; border-collapse: collapse; margin-bottom: 12px; }
        table.data th { background: #0f172a; color: #ffffff; text-align: left; padding: 6px; font-size: 9px; }
        table.data td { border: 1px solid #e2e8f0; padding: 5px 6px; vertical-align: top; }
        table.data tr:nth-child(even) td { background: #f8fafc; }
        .right { text-align: right; }
        .mono { font-family: DejaVu Sans Mono, monospace; }
        .footer { margin-top: 24px; width: 100%; }
        .sig-table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        .sig-table td { width: 33%; text-align: center; vertical-align: top; padding-top: 8px; }
        .sig-line { margin-top: 46px; border-top: 1px solid #334155; display: inline-block; width: 150px; padding-top: 4px; font-weight: bold; }
    </style>
</head>
<body>
    <div class="header">
        <h1>LAPORAN HISTORI PEMELIHARAAN MESIN &amp; PROYEK OVERHAUL TERJADWAL</h1>
        <p>OverhaulOps CMMS • Dicetak oleh: {{ $printedBy->name }} ({{ $printedBy->roleLabel() }}) • Tanggal Cetak: {{ $printedAt->format('d/m/Y H:i') }}</p>
    </div>

    <table class="kpi-table">
        <tr>
            <td><div class="kpi-label">Total Work Order</div><div class="kpi-value">{{ $summary['total_wo'] }} ({{ $summary['closed_wo'] }} Closed)</div></td>
            <td><div class="kpi-label">Total Proyek Overhaul</div><div class="kpi-value">{{ $summary['total_overhaul'] }} Proyek</div></td>
            <td><div class="kpi-label">Estimasi Biaya</div><div class="kpi-value">Rp {{ number_format($summary['total_estimated_cost'], 0, ',', '.') }}</div></td>
            <td><div class="kpi-label">Realisasi Biaya Aktual</div><div class="kpi-value">Rp {{ number_format($summary['total_actual_cost'], 0, ',', '.') }}</div></td>
        </tr>
    </table>

    <h2>1. Rekap Histori Work Order Maintenance &amp; Overhaul</h2>
    <table class="data">
        <thead>
            <tr>
                <th>No. WO</th>
                <th>Mesin</th>
                <th>Pekerjaan</th>
                <th>Tipe</th>
                <th>Teknisi</th>
                <th>Target</th>
                <th>Progres</th>
                <th>Status</th>
                <th class="right">Biaya Aktual</th>
            </tr>
        </thead>
        <tbody>
            @foreach($workOrders as $wo)
                <tr>
                    <td class="mono">{{ $wo->wo_number }}</td>
                    <td>{{ $wo->machine->code }}<br>{{ $wo->machine->name }}</td>
                    <td>{{ $wo->title }}</td>
                    <td>{{ $wo->typeLabel() }}</td>
                    <td>{{ $wo->assignedTechnician?->name ?? '-' }}</td>
                    <td>{{ $wo->target_start_date->format('d/m/y') }} - {{ $wo->target_end_date->format('d/m/y') }}</td>
                    <td>{{ $wo->progress_percent }}%</td>
                    <td>{{ $wo->statusLabel() }}</td>
                    <td class="right mono">Rp {{ number_format($wo->total_cost, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <h2>2. Rekap Proyek Overhaul Terjadwal</h2>
    <table class="data">
        <thead>
            <tr>
                <th>Kode</th>
                <th>Nama Proyek</th>
                <th>Mesin</th>
                <th>Jadwal Target</th>
                <th>Progres</th>
                <th>Status</th>
                <th>Approver</th>
                <th class="right">Estimasi RAB</th>
                <th class="right">Realisasi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($overhaulProjects as $project)
                <tr>
                    <td class="mono">{{ $project->project_code }}</td>
                    <td>{{ $project->title }}</td>
                    <td>{{ $project->machine->code }}</td>
                    <td>{{ $project->target_start_date->format('d/m/y') }} - {{ $project->target_end_date->format('d/m/y') }}</td>
                    <td>{{ $project->progress_percent }}%</td>
                    <td>{{ $project->statusLabel() }}</td>
                    <td>{{ $project->approver?->name ?? '-' }}</td>
                    <td class="right mono">Rp {{ number_format($project->estimated_budget, 0, ',', '.') }}</td>
                    <td class="right mono">Rp {{ number_format($project->actual_cost, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <h2>3. Pemakaian Sparepart &amp; Biaya</h2>
    <table class="data">
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>No. WO</th>
                <th>Sparepart</th>
                <th>Qty</th>
                <th class="right">Harga Satuan</th>
                <th class="right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @forelse($sparepartUsages as $u)
                <tr>
                    <td>{{ $u->usage_date->format('d/m/Y') }}</td>
                    <td class="mono">{{ $u->workOrder->wo_number }}</td>
                    <td>{{ $u->sparepart->code }} - {{ $u->sparepart->name }}</td>
                    <td>{{ $u->quantity }} {{ $u->sparepart->unit }}</td>
                    <td class="right mono">Rp {{ number_format($u->unit_price, 0, ',', '.') }}</td>
                    <td class="right mono">Rp {{ number_format($u->subtotal, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr><td colspan="6">Tidak ada transaksi pemakaian sparepart.</td></tr>
            @endforelse
        </tbody>
    </table>

    @if($incidentalFindings->isNotEmpty())
        <h2>4. Temuan Kerusakan Tambahan (Insidental)</h2>
        <table class="data">
            <thead>
                <tr>
                    <th>No. WO</th>
                    <th>Mesin / Komponen</th>
                    <th>Temuan</th>
                    <th>Severity</th>
                    <th>Pelapor</th>
                    <th class="right">Est. Biaya Tambahan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($incidentalFindings as $f)
                    <tr>
                        <td class="mono">{{ $f->workOrder->wo_number }}</td>
                        <td>{{ $f->workOrder->machine->code }} / {{ $f->component?->name ?? '-' }}</td>
                        <td>{{ $f->title }}</td>
                        <td>{{ $f->severityLabel() }}</td>
                        <td>{{ $f->reporter?->name }}</td>
                        <td class="right mono">Rp {{ number_format($f->estimated_additional_cost, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <table class="sig-table">
        <tr>
            <td>Disiapkan Oleh,<div class="sig-line">Admin / Planner Maintenance</div></td>
            <td>Diperiksa Oleh,<div class="sig-line">Lead Teknisi / Mekanik</div></td>
            <td>Disetujui Oleh,<div class="sig-line">Manajer Operasional</div></td>
        </tr>
    </table>
</body>
</html>
