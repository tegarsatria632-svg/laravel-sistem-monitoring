<?php

namespace App\Http\Controllers;

use App\Models\Machine;
use App\Models\User;
use App\Models\WorkOrder;
use App\Models\WorkOrderStage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class WorkOrderController extends Controller
{
    public function index(Request $request): View
    {
        $query = WorkOrder::with(['machine', 'assignedTechnician', 'overhaulProject']);

        if ($type = $request->string('type')->value()) {
            $query->where('type', $type);
        }

        if ($status = $request->string('status')->value()) {
            $query->where('status', $status);
        }

        $workOrders = $query->latest()->paginate(12)->withQueryString();

        return view('work-orders.index', compact('workOrders'));
    }

    public function create(): View
    {
        $machines = Machine::orderBy('code')->get();
        $technicians = User::where('role', User::ROLE_TEKNISI)->where('is_active', true)->orderBy('name')->get();
        $nextId = WorkOrder::max('id') + 1;
        $defaultWoNumber = 'WO-'.now()->format('Y').'-'.str_pad((string) $nextId, 4, '0', STR_PAD_LEFT);

        return view('work-orders.create', compact('machines', 'technicians', 'defaultWoNumber'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'wo_number' => ['required', 'string', 'max:40', 'unique:work_orders,wo_number'],
            'title' => ['required', 'string', 'max:180'],
            'type' => ['required', 'in:preventive,corrective'],
            'machine_id' => ['required', 'exists:machines,id'],
            'assigned_technician_id' => ['required', 'exists:users,id'],
            'priority' => ['required', 'in:low,medium,high,critical'],
            'description' => ['required', 'string'],
            'target_start_date' => ['required', 'date'],
            'target_end_date' => ['required', 'date', 'after_or_equal:target_start_date'],
            'estimated_cost' => ['required', 'numeric', 'min:0'],
            'labor_cost' => ['nullable', 'numeric', 'min:0'],
            'checklist_lines' => ['nullable', 'string'],
        ]);

        $wo = DB::transaction(function () use ($request, $data) {
            $checklist = collect(preg_split('/\r\n|\r|\n/', (string) ($data['checklist_lines'] ?? '')))
                ->map(fn ($line) => trim($line))
                ->filter()
                ->values()
                ->all();

            $workOrder = WorkOrder::create([
                'wo_number' => $data['wo_number'],
                'title' => $data['title'],
                'type' => $data['type'],
                'machine_id' => $data['machine_id'],
                'assigned_technician_id' => $data['assigned_technician_id'],
                'priority' => $data['priority'],
                'description' => $data['description'],
                'checklist_template' => $checklist ?: [
                    'Isolasi energi & safety LOTO terpasang',
                    'Pemeriksaan kondisi komponen & pembersihan',
                    'Penggantian/perbaikan komponen bermasalah',
                    'Uji operasi mesin & verifikasi parameter normal',
                ],
                'target_start_date' => $data['target_start_date'],
                'target_end_date' => $data['target_end_date'],
                'status' => 'scheduled',
                'estimated_cost' => $data['estimated_cost'],
                'labor_cost' => (float) ($data['labor_cost'] ?? 0),
                'total_cost' => (float) ($data['labor_cost'] ?? 0),
                'created_by' => $request->user()->id,
            ]);

            foreach (WorkOrder::defaultPreventiveStages() as $idx => $stageName) {
                WorkOrderStage::create([
                    'work_order_id' => $workOrder->id,
                    'stage_order' => $idx + 1,
                    'name' => $stageName,
                    'status' => 'pending',
                    'progress_percent' => 0,
                ]);
            }

            return $workOrder;
        });

        return redirect()->route('work-orders.show', $wo)
            ->with('success', 'Work Order '.$wo->wo_number.' berhasil dibuat dan dialokasikan ke teknisi.');
    }

    public function show(Request $request, WorkOrder $workOrder): View
    {
        $user = $request->user();

        if ($user->isTeknisi()) {
            $isAllocatedToProject = $workOrder->overhaulProject
                ? $workOrder->overhaulProject->technicians()->where('users.id', $user->id)->exists()
                : false;

            if ($workOrder->assigned_technician_id !== $user->id && ! $isAllocatedToProject) {
                abort(403, 'Work Order ini tidak ditugaskan kepada Anda.');
            }
        }

        $workOrder->load([
            'machine.components',
            'overhaulProject.technicians',
            'preventiveSchedule',
            'assignedTechnician',
            'creator',
            'verifier',
            'stages',
            'progressUpdates.technician',
            'progressUpdates.incidentalFindings.component',
            'incidentalFindings.component',
            'incidentalFindings.reporter',
            'sparepartUsages.sparepart',
            'sparepartUsages.recorder',
        ]);

        return view('work-orders.show', compact('workOrder'));
    }
}
