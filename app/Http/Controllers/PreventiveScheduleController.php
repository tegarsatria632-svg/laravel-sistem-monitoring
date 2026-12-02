<?php

namespace App\Http\Controllers;

use App\Models\Machine;
use App\Models\PreventiveSchedule;
use App\Models\User;
use App\Models\WorkOrder;
use App\Models\WorkOrderStage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PreventiveScheduleController extends Controller
{
    public function index(): View
    {
        $schedules = PreventiveSchedule::with(['machine', 'assignedTechnician'])
            ->withCount('workOrders')
            ->orderBy('next_due_date')
            ->paginate(12);

        return view('preventive.index', compact('schedules'));
    }

    public function create(): View
    {
        $machines = Machine::orderBy('code')->get();
        $technicians = User::where('role', User::ROLE_TEKNISI)->where('is_active', true)->orderBy('name')->get();

        return view('preventive.form', [
            'schedule' => new PreventiveSchedule(['frequency' => 'monthly', 'estimated_duration_hours' => 2, 'is_active' => true]),
            'machines' => $machines,
            'technicians' => $technicians,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'schedule_code' => ['required', 'string', 'max:40', 'unique:preventive_schedules,schedule_code'],
            'machine_id' => ['required', 'exists:machines,id'],
            'title' => ['required', 'string', 'max:180'],
            'description' => ['nullable', 'string'],
            'frequency' => ['required', 'in:weekly,biweekly,monthly,quarterly,semiannual,annual'],
            'next_due_date' => ['required', 'date'],
            'assigned_technician_id' => ['nullable', 'exists:users,id'],
            'checklist_lines' => ['nullable', 'string'],
            'estimated_duration_hours' => ['required', 'numeric', 'min:0.5'],
            'estimated_cost' => ['required', 'numeric', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $checklist = collect(preg_split('/\r\n|\r|\n/', (string) ($data['checklist_lines'] ?? '')))
            ->map(fn ($line) => trim($line))
            ->filter()
            ->values()
            ->all();

        PreventiveSchedule::create([
            'schedule_code' => $data['schedule_code'],
            'machine_id' => $data['machine_id'],
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'frequency' => $data['frequency'],
            'interval_days' => PreventiveSchedule::intervalFromFrequency($data['frequency']),
            'next_due_date' => $data['next_due_date'],
            'assigned_technician_id' => $data['assigned_technician_id'] ?? null,
            'checklist_template' => $checklist ?: ['Pemeriksaan visual mesin & safety LOTO', 'Pelumasan dan pembersihan komponen', 'Pengujian operasi normal'],
            'estimated_duration_hours' => $data['estimated_duration_hours'],
            'estimated_cost' => $data['estimated_cost'],
            'is_active' => $request->boolean('is_active', true),
            'created_by' => $request->user()->id,
        ]);

        return redirect()->route('preventive.index')
            ->with('success', 'Jadwal Preventive Maintenance '.$data['schedule_code'].' berhasil dibuat.');
    }

    public function edit(PreventiveSchedule $preventive): View
    {
        $machines = Machine::orderBy('code')->get();
        $technicians = User::where('role', User::ROLE_TEKNISI)->where('is_active', true)->orderBy('name')->get();

        return view('preventive.form', [
            'schedule' => $preventive,
            'machines' => $machines,
            'technicians' => $technicians,
        ]);
    }

    public function update(Request $request, PreventiveSchedule $preventive): RedirectResponse
    {
        $data = $request->validate([
            'schedule_code' => ['required', 'string', 'max:40', 'unique:preventive_schedules,schedule_code,'.$preventive->id],
            'machine_id' => ['required', 'exists:machines,id'],
            'title' => ['required', 'string', 'max:180'],
            'description' => ['nullable', 'string'],
            'frequency' => ['required', 'in:weekly,biweekly,monthly,quarterly,semiannual,annual'],
            'next_due_date' => ['required', 'date'],
            'assigned_technician_id' => ['nullable', 'exists:users,id'],
            'checklist_lines' => ['nullable', 'string'],
            'estimated_duration_hours' => ['required', 'numeric', 'min:0.5'],
            'estimated_cost' => ['required', 'numeric', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $checklist = collect(preg_split('/\r\n|\r|\n/', (string) ($data['checklist_lines'] ?? '')))
            ->map(fn ($line) => trim($line))
            ->filter()
            ->values()
            ->all();

        $preventive->update([
            'schedule_code' => $data['schedule_code'],
            'machine_id' => $data['machine_id'],
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'frequency' => $data['frequency'],
            'interval_days' => PreventiveSchedule::intervalFromFrequency($data['frequency']),
            'next_due_date' => $data['next_due_date'],
            'assigned_technician_id' => $data['assigned_technician_id'] ?? null,
            'checklist_template' => $checklist ?: $preventive->checklist_template,
            'estimated_duration_hours' => $data['estimated_duration_hours'],
            'estimated_cost' => $data['estimated_cost'],
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('preventive.index')
            ->with('success', 'Jadwal Preventive Maintenance '.$preventive->schedule_code.' berhasil diperbarui.');
    }

    public function generateWorkOrder(Request $request, PreventiveSchedule $preventive): RedirectResponse
    {
        $wo = DB::transaction(function () use ($request, $preventive) {
            $nextNumber = WorkOrder::max('id') + 1;
            $woNumber = 'WO-'.now()->format('Y').'-'.str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);

            $startDate = $preventive->next_due_date?->isFuture()
                ? $preventive->next_due_date->copy()
                : now();

            $workOrder = WorkOrder::create([
                'wo_number' => $woNumber,
                'title' => '[PM] '.$preventive->title,
                'type' => 'preventive',
                'machine_id' => $preventive->machine_id,
                'preventive_schedule_id' => $preventive->id,
                'assigned_technician_id' => $preventive->assigned_technician_id,
                'priority' => 'medium',
                'description' => $preventive->description,
                'checklist_template' => $preventive->checklist_template,
                'target_start_date' => $startDate->toDateString(),
                'target_end_date' => $startDate->copy()->addDay()->toDateString(),
                'status' => 'scheduled',
                'estimated_cost' => $preventive->estimated_cost,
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

            $preventive->update([
                'last_performed_date' => now()->toDateString(),
                'next_due_date' => $startDate->copy()->addDays($preventive->interval_days)->toDateString(),
            ]);

            return $workOrder;
        });

        return redirect()->route('work-orders.show', $wo)
            ->with('success', 'Work Order '.$wo->wo_number.' berhasil digenerate dari jadwal PM '.$preventive->schedule_code.' dan siap dikerjakan teknisi.');
    }

    public function destroy(PreventiveSchedule $preventive): RedirectResponse
    {
        $code = $preventive->schedule_code;
        $preventive->delete();

        return redirect()->route('preventive.index')
            ->with('success', 'Jadwal Preventive Maintenance '.$code.' berhasil dihapus.');
    }
}
