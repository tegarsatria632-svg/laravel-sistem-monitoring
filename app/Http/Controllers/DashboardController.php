<?php

namespace App\Http\Controllers;

use App\Models\IncidentalFinding;
use App\Models\Machine;
use App\Models\OverhaulProject;
use App\Models\PreventiveSchedule;
use App\Models\Sparepart;
use App\Models\WorkOrder;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $machines = Machine::withCount(['components', 'workOrders'])->orderBy('code')->get();

        $machineStatusCounts = [
            'operational' => $machines->where('status', 'operational')->count(),
            'maintenance' => $machines->where('status', 'maintenance')->count(),
            'overhaul' => $machines->where('status', 'overhaul')->count(),
            'breakdown' => $machines->where('status', 'breakdown')->count(),
            'standby' => $machines->where('status', 'standby')->count(),
        ];

        $overhaulProjects = OverhaulProject::with(['machine', 'technicians', 'approver'])
            ->latest()
            ->get();

        $workOrderStats = [
            'total' => WorkOrder::count(),
            'in_progress' => WorkOrder::where('status', 'in_progress')->count(),
            'waiting_verification' => WorkOrder::where('status', 'waiting_verification')->count(),
            'pending_approval' => OverhaulProject::where('status', 'pending_approval')->count(),
            'closed' => WorkOrder::where('status', 'closed')->count(),
        ];

        $upcomingSchedules = PreventiveSchedule::with(['machine', 'assignedTechnician'])
            ->where('is_active', true)
            ->orderBy('next_due_date')
            ->limit(6)
            ->get();

        $recentFindings = IncidentalFinding::with(['workOrder.machine', 'component', 'reporter'])
            ->latest()
            ->limit(5)
            ->get();

        $lowStockSpareparts = Sparepart::whereColumn('stock', '<=', 'min_stock')
            ->orderBy('stock')
            ->get();

        $totalEstimatedBudget = (float) $overhaulProjects->sum('estimated_budget');
        $totalActualCost = (float) WorkOrder::sum('total_cost');

        $overhaulChartData = $overhaulProjects->map(fn (OverhaulProject $p) => [
            'code' => $p->project_code,
            'title' => $p->title,
            'progress' => $p->progress_percent,
            'estimated' => round((float) $p->estimated_budget / 1000000, 2),
            'actual' => round((float) $p->actual_cost / 1000000, 2),
        ])->values();

        return view('dashboard.index', compact(
            'machines',
            'machineStatusCounts',
            'overhaulProjects',
            'workOrderStats',
            'upcomingSchedules',
            'recentFindings',
            'lowStockSpareparts',
            'totalEstimatedBudget',
            'totalActualCost',
            'overhaulChartData'
        ));
    }
}
