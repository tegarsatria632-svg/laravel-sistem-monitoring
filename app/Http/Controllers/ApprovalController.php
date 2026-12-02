<?php

namespace App\Http\Controllers;

use App\Models\OverhaulProject;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ApprovalController extends Controller
{
    public function index(): View
    {
        $pendingProjects = OverhaulProject::with(['machine', 'technicians', 'creator', 'workOrders'])
            ->where('status', 'pending_approval')
            ->orderBy('target_start_date')
            ->get();

        $reviewedProjects = OverhaulProject::with(['machine', 'approver', 'technicians'])
            ->whereIn('status', ['approved', 'in_progress', 'waiting_verification', 'completed', 'rejected'])
            ->latest('approved_at')
            ->limit(15)
            ->get();

        return view('approvals.index', compact('pendingProjects', 'reviewedProjects'));
    }

    public function show(OverhaulProject $overhaulProject): View
    {
        $overhaulProject->load(['machine.components', 'technicians', 'creator', 'approver', 'workOrders.stages']);

        return view('approvals.show', ['project' => $overhaulProject]);
    }

    public function approve(Request $request, OverhaulProject $overhaulProject): RedirectResponse
    {
        abort_unless($overhaulProject->status === 'pending_approval', 422, 'Proyek ini tidak dalam status menunggu approval.');

        $data = $request->validate([
            'approval_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($request, $overhaulProject, $data) {
            $overhaulProject->update([
                'status' => 'approved',
                'approved_by' => $request->user()->id,
                'approved_at' => now(),
                'approval_notes' => $data['approval_notes'] ?: 'Rencana dan estimasi anggaran overhaul disetujui.',
            ]);

            $overhaulProject->workOrders()
                ->where('status', 'pending_approval')
                ->update(['status' => 'scheduled']);
        });

        return redirect()->route('approvals.index')
            ->with('success', 'Proyek Overhaul '.$overhaulProject->project_code.' DISETUJUI! Work Order terkait kini aktif dan siap dikerjakan teknisi.');
    }

    public function reject(Request $request, OverhaulProject $overhaulProject): RedirectResponse
    {
        abort_unless($overhaulProject->status === 'pending_approval', 422, 'Proyek ini tidak dalam status menunggu approval.');

        $data = $request->validate([
            'approval_notes' => ['required', 'string', 'max:1000'],
        ], [
            'approval_notes.required' => 'Mohon tuliskan alasan penolakan / catatan revisi anggaran untuk Planner.',
        ]);

        DB::transaction(function () use ($request, $overhaulProject, $data) {
            $overhaulProject->update([
                'status' => 'rejected',
                'approved_by' => $request->user()->id,
                'approved_at' => now(),
                'approval_notes' => $data['approval_notes'],
            ]);

            $overhaulProject->workOrders()->update(['status' => 'rejected']);
        });

        return redirect()->route('approvals.index')
            ->with('warning', 'Proyek Overhaul '.$overhaulProject->project_code.' ditolak / dikembalikan ke Planner untuk revisi.');
    }
}
