<?php

namespace App\Http\Controllers;

use App\Models\IncidentalFinding;
use App\Models\Machine;
use App\Models\OverhaulProject;
use App\Models\SparepartUsage;
use App\Models\WorkOrder;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Common\Entity\Style\Color;
use OpenSpout\Common\Entity\Style\Style;
use OpenSpout\Writer\XLSX\Writer;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $this->extractFilters($request);
        $data = $this->buildReportData($filters);
        $machines = Machine::orderBy('code')->get();

        return view('reports.index', array_merge($data, [
            'filters' => $filters,
            'machines' => $machines,
        ]));
    }

    public function exportPdf(Request $request): Response
    {
        $filters = $this->extractFilters($request);
        $data = $this->buildReportData($filters);

        $pdf = Pdf::loadView('reports.pdf', array_merge($data, [
            'filters' => $filters,
            'printedBy' => $request->user(),
            'printedAt' => now(),
        ]))->setPaper('a4', 'landscape');

        $filename = 'Laporan-Histori-Maintenance-Overhaul-'.now()->format('Ymd-His').'.pdf';

        return $pdf->download($filename);
    }

    public function exportExcel(Request $request): BinaryFileResponse
    {
        $filters = $this->extractFilters($request);
        $data = $this->buildReportData($filters);

        $tempDir = storage_path('app/temp');
        if (! is_dir($tempDir)) {
            mkdir($tempDir, 0755, true);
        }

        $filename = 'Laporan-Histori-Maintenance-Overhaul-'.now()->format('Ymd-His').'.xlsx';
        $filePath = $tempDir.DIRECTORY_SEPARATOR.$filename;

        $writer = new Writer();
        $writer->openToFile($filePath);

        $headerStyle = (new Style())
            ->setFontBold()
            ->setFontColor(Color::WHITE)
            ->setBackgroundColor('0F172A');

        // Sheet 1: Histori Work Order
        $sheet1 = $writer->getCurrentSheet();
        $sheet1->setName('Histori Work Order');
        $writer->addRow(Row::fromValues([
            'No. WO',
            'Judul Pekerjaan',
            'Tipe',
            'Kode Mesin',
            'Nama Mesin',
            'Teknisi',
            'Target Mulai',
            'Target Selesai',
            'Progres (%)',
            'Status',
            'Estimasi Biaya (Rp)',
            'Biaya Jasa (Rp)',
            'Biaya Sparepart (Rp)',
            'Total Biaya Aktual (Rp)',
        ], $headerStyle));

        foreach ($data['workOrders'] as $wo) {
            $writer->addRow(Row::fromValues([
                $wo->wo_number,
                $wo->title,
                $wo->typeLabel(),
                $wo->machine?->code ?? '-',
                $wo->machine?->name ?? '-',
                $wo->assignedTechnician?->name ?? '-',
                $wo->target_start_date?->format('Y-m-d') ?? '-',
                $wo->target_end_date?->format('Y-m-d') ?? '-',
                $wo->progress_percent,
                $wo->statusLabel(),
                (float) $wo->estimated_cost,
                (float) $wo->labor_cost,
                (float) $wo->sparepart_cost,
                (float) $wo->total_cost,
            ]));
        }

        // Sheet 2: Proyek Overhaul
        $sheet2 = $writer->addNewSheetAndMakeItCurrent();
        $sheet2->setName('Proyek Overhaul');
        $writer->addRow(Row::fromValues([
            'Kode Proyek',
            'Nama Proyek Overhaul',
            'Mesin',
            'Target Mulai',
            'Target Selesai',
            'Progres (%)',
            'Status',
            'Approver',
            'Estimasi Anggaran (Rp)',
            'Realisasi Biaya (Rp)',
        ], $headerStyle));

        foreach ($data['overhaulProjects'] as $project) {
            $writer->addRow(Row::fromValues([
                $project->project_code,
                $project->title,
                ($project->machine?->code ?? '').' - '.($project->machine?->name ?? ''),
                $project->target_start_date?->format('Y-m-d') ?? '-',
                $project->target_end_date?->format('Y-m-d') ?? '-',
                $project->progress_percent,
                $project->statusLabel(),
                $project->approver?->name ?? 'Belum di-approve',
                (float) $project->estimated_budget,
                (float) $project->actual_cost,
            ]));
        }

        // Sheet 3: Pemakaian Sparepart & Biaya
        $sheet3 = $writer->addNewSheetAndMakeItCurrent();
        $sheet3->setName('Pemakaian Sparepart');
        $writer->addRow(Row::fromValues([
            'Tanggal',
            'No. WO',
            'Mesin',
            'Kode Sparepart',
            'Nama Sparepart',
            'Qty',
            'Satuan',
            'Harga Satuan (Rp)',
            'Biaya Tambahan (Rp)',
            'Subtotal (Rp)',
            'Dicatat Oleh',
        ], $headerStyle));

        foreach ($data['sparepartUsages'] as $usage) {
            $writer->addRow(Row::fromValues([
                $usage->usage_date?->format('Y-m-d') ?? '-',
                $usage->workOrder?->wo_number ?? '-',
                $usage->workOrder?->machine?->name ?? '-',
                $usage->sparepart?->code ?? '-',
                $usage->sparepart?->name ?? '-',
                $usage->quantity,
                $usage->sparepart?->unit ?? '-',
                (float) $usage->unit_price,
                (float) $usage->additional_cost,
                (float) $usage->subtotal,
                $usage->recorder?->name ?? '-',
            ]));
        }

        // Sheet 4: Temuan Kerusakan Insidental
        $sheet4 = $writer->addNewSheetAndMakeItCurrent();
        $sheet4->setName('Temuan Insidental');
        $writer->addRow(Row::fromValues([
            'Tanggal Lapor',
            'No. WO',
            'Mesin',
            'Komponen',
            'Judul Temuan',
            'Severity',
            'Estimasi Biaya Tambahan (Rp)',
            'Pelapor',
            'Status',
        ], $headerStyle));

        foreach ($data['incidentalFindings'] as $finding) {
            $writer->addRow(Row::fromValues([
                $finding->created_at?->format('Y-m-d H:i') ?? '-',
                $finding->workOrder?->wo_number ?? '-',
                $finding->workOrder?->machine?->name ?? '-',
                $finding->component?->name ?? '-',
                $finding->title,
                $finding->severityLabel(),
                (float) $finding->estimated_additional_cost,
                $finding->reporter?->name ?? '-',
                ucfirst($finding->status),
            ]));
        }

        $writer->close();

        return response()->download($filePath, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend(true);
    }

    private function extractFilters(Request $request): array
    {
        return [
            'machine_id' => $request->input('machine_id'),
            'type' => $request->input('type'),
            'status' => $request->input('status'),
            'date_from' => $request->input('date_from'),
            'date_to' => $request->input('date_to'),
        ];
    }

    private function buildReportData(array $filters): array
    {
        $woQuery = WorkOrder::with(['machine', 'assignedTechnician', 'overhaulProject', 'verifier'])
            ->latest('target_start_date');

        if (! empty($filters['machine_id'])) {
            $woQuery->where('machine_id', $filters['machine_id']);
        }
        if (! empty($filters['type'])) {
            $woQuery->where('type', $filters['type']);
        }
        if (! empty($filters['status'])) {
            $woQuery->where('status', $filters['status']);
        }
        if (! empty($filters['date_from'])) {
            $woQuery->whereDate('target_start_date', '>=', $filters['date_from']);
        }
        if (! empty($filters['date_to'])) {
            $woQuery->whereDate('target_start_date', '<=', $filters['date_to']);
        }

        $workOrders = $woQuery->get();
        $woIds = $workOrders->pluck('id');

        $overhaulQuery = OverhaulProject::with(['machine', 'approver', 'technicians'])->latest();
        if (! empty($filters['machine_id'])) {
            $overhaulQuery->where('machine_id', $filters['machine_id']);
        }
        $overhaulProjects = $overhaulQuery->get();

        $sparepartUsages = SparepartUsage::with(['workOrder.machine', 'sparepart', 'recorder'])
            ->whereIn('work_order_id', $woIds)
            ->latest('usage_date')
            ->get();

        $incidentalFindings = IncidentalFinding::with(['workOrder.machine', 'component', 'reporter'])
            ->whereIn('work_order_id', $woIds)
            ->latest()
            ->get();

        $summary = [
            'total_wo' => $workOrders->count(),
            'closed_wo' => $workOrders->where('status', 'closed')->count(),
            'total_overhaul' => $overhaulProjects->count(),
            'total_estimated_cost' => (float) $workOrders->sum('estimated_cost'),
            'total_actual_cost' => (float) $workOrders->sum('total_cost'),
            'total_sparepart_cost' => (float) $sparepartUsages->sum('subtotal'),
            'total_findings' => $incidentalFindings->count(),
        ];

        return compact('workOrders', 'overhaulProjects', 'sparepartUsages', 'incidentalFindings', 'summary');
    }
}
