<?php

namespace App\Http\Controllers;

use App\Models\Machine;
use App\Models\OverhaulProject;
use App\Models\User;
use App\Models\WorkOrder;
use App\Models\WorkOrderStage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class OverhaulProjectController extends Controller
{
    public function index(Request $request): View
    {
        $query = OverhaulProject::with(['machine', 'technicians', 'approver', 'workOrders']);

        if ($status = $request->string('status')->value()) {
            $query->where('status', $status);
        }

        $projects = $query->latest()->paginate(10)->withQueryString();

        return view('overhaul.index', compact('projects'));
    }

    public function create(): View
    {
        $machines = Machine::orderBy('code')->get();
        $technicians = User::where('role', User::ROLE_TEKNISI)->where('is_active', true)->orderBy('name')->get();
        $nextId = OverhaulProject::max('id') + 1;
        $defaultCode = 'OVH-'.now()->format('Y').'-'.str_pad((string) $nextId, 3, '0', STR_PAD_LEFT);

        return view('overhaul.create', compact('machines', 'technicians', 'defaultCode'));
    }

    /**
     * Buat Proyek Overhaul Terjadwal & Work Order
     * <<include>> Alokasi Teknisi & Target Waktu
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'project_code' => ['required', 'string', 'max:40', 'unique:overhaul_projects,project_code'],
            'title' => ['required', 'string', 'max:180'],
            'machine_id' => ['required', 'exists:machines,id'],
            'scope_description' => ['required', 'string'],
            'priority' => ['required', 'in:normal,high,critical'],
            // <<include>> Target Waktu
            'target_start_date' => ['required', 'date'],
            'target_end_date' => ['required', 'date', 'after_or_equal:target_start_date'],
            'estimated_budget' => ['required', 'numeric', 'min:0'],
            'estimated_labor_cost' => ['nullable', 'numeric', 'min:0'],
            // <<include>> Alokasi Teknisi (minimal 1 teknisi wajib dialokasikan)
            'technician_ids' => ['required', 'array', 'min:1'],
            'technician_ids.*' => ['required', 'exists:users,id'],
            'technician_roles' => ['nullable', 'array'],
            'technician_hours' => ['nullable', 'array'],
            'lead_technician_id' => ['required', 'exists:users,id'],
            'checklist_lines' => ['nullable', 'string'],
        ], [
            'technician_ids.required' => 'Alokasi Teknisi wajib diisi minimal 1 teknisi (relasi <<include>> Alokasi Teknisi & Target Waktu).',
        ]);

        $project = DB::transaction(function () use ($request, $data) {
            $project = OverhaulProject::create([
                'project_code' => $data['project_code'],
                'title' => $data['title'],
                'machine_id' => $data['machine_id'],
                'scope_description' => $data['scope_description'],
                'target_start_date' => $data['target_start_date'],
                'target_end_date' => $data['target_end_date'],
                'estimated_budget' => $data['estimated_budget'],
                'status' => 'pending_approval',
                'priority' => $data['priority'],
                'created_by' => $request->user()->id,
            ]);

            $syncData = [];
            foreach ($data['technician_ids'] as $techId) {
                $syncData[$techId] = [
                    'role_in_project' => $data['technician_roles'][$techId] ?? ($techId == $data['lead_technician_id'] ? 'Lead Mekanik Overhaul' : 'Teknisi Pelaksana'),
                    'target_hours' => (float) ($data['technician_hours'][$techId] ?? 24),
                ];
            }
            // Pastikan lead technician juga teralokasi
            if (! isset($syncData[$data['lead_technician_id']])) {
                $syncData[$data['lead_technician_id']] = [
                    'role_in_project' => 'Lead Mekanik Overhaul',
                    'target_hours' => 32,
                ];
            }
            $project->technicians()->sync($syncData);

            // Otomatis generate Work Order Overhaul yang terhubung ke proyek ini
            $nextWoId = WorkOrder::max('id') + 1;
            $woNumber = 'WO-'.now()->format('Y').'-'.str_pad((string) $nextWoId, 4, '0', STR_PAD_LEFT);

            $checklist = collect(preg_split('/\r\n|\r|\n/', (string) ($data['checklist_lines'] ?? '')))
                ->map(fn ($line) => trim($line))
                ->filter()
                ->values()
                ->all();

            $workOrder = WorkOrder::create([
                'wo_number' => $woNumber,
                'title' => 'Eksekusi '.$data['title'],
                'type' => 'overhaul',
                'machine_id' => $data['machine_id'],
                'overhaul_project_id' => $project->id,
                'assigned_technician_id' => $data['lead_technician_id'],
                'priority' => $data['priority'] === 'normal' ? 'medium' : $data['priority'],
                'description' => $data['scope_description'],
                'checklist_template' => $checklist ?: [
                    'Verifikasi LOTO & isolasi seluruh sumber energi',
                    'Dokumentasi kondisi komponen saat pembongkaran',
                    'Inspeksi dimensi, clearance & NDT komponen kritis',
                    'Penggantian sparepart sesuai spesifikasi pabrikan',
                    'Alignment & commissioning uji beban akhir',
                ],
                'target_start_date' => $data['target_start_date'],
                'target_end_date' => $data['target_end_date'],
                'status' => 'pending_approval',
                'estimated_cost' => $data['estimated_budget'],
                'labor_cost' => (float) ($data['estimated_labor_cost'] ?? 0),
                'total_cost' => (float) ($data['estimated_labor_cost'] ?? 0),
                'created_by' => $request->user()->id,
            ]);

            foreach (WorkOrder::defaultOverhaulStages() as $idx => $stageName) {
                WorkOrderStage::create([
                    'work_order_id' => $workOrder->id,
                    'stage_order' => $idx + 1,
                    'name' => $stageName,
                    'status' => 'pending',
                    'progress_percent' => 0,
                ]);
            }

            return $project;
        });

        return redirect()->route('overhaul.show', $project)
            ->with('success', 'Proyek Overhaul '.$project->project_code.' beserta Alokasi Teknisi, Target Waktu & Work Order berhasil diajukan untuk Approval Manajer Operasional.');
    }

    public function show(OverhaulProject $overhaul): View
    {
        $overhaul->load([
            'machine.components',
            'technicians',
            'creator',
            'approver',
            'workOrders' => fn ($q) => $q->with([
                'assignedTechnician',
                'stages',
                'progressUpdates.technician',
                'incidentalFindings.component',
                'sparepartUsages.sparepart',
            ]),
        ]);

        return view('overhaul.show', ['project' => $overhaul]);
    }

    public function resubmit(Request $request, OverhaulProject $overhaul): RedirectResponse
    {
        abort_unless($overhaul->status === 'rejected', 422, 'Hanya proyek yang ditolak yang dapat diajukan ulang.');

        $data = $request->validate([
            'estimated_budget' => ['required', 'numeric', 'min:0'],
            'target_start_date' => ['required', 'date'],
            'target_end_date' => ['required', 'date', 'after_or_equal:target_start_date'],
            'scope_description' => ['required', 'string'],
        ]);

        DB::transaction(function () use ($overhaul, $data) {
            $overhaul->update([
                'estimated_budget' => $data['estimated_budget'],
                'target_start_date' => $data['target_start_date'],
                'target_end_date' => $data['target_end_date'],
                'scope_description' => $data['scope_description'],
                'status' => 'pending_approval',
                'approval_notes' => null,
            ]);

            $overhaul->workOrders()->update([
                'status' => 'pending_approval',
                'estimated_cost' => $data['estimated_budget'],
                'target_start_date' => $data['target_start_date'],
                'target_end_date' => $data['target_end_date'],
            ]);
        });

        return redirect()->route('overhaul.show', $overhaul)
            ->with('success', 'Revisi proyek '.$overhaul->project_code.' telah diajukan kembali ke Manajer Operasional.');
    }
}
