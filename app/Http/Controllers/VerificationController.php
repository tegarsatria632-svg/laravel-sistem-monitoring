<?php

namespace App\Http\Controllers;

use App\Models\WorkOrder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class VerificationController extends Controller
{
    public function index(): View
    {
        $pendingVerifications = WorkOrder::with([
            'machine',
            'assignedTechnician',
            'overhaulProject',
            'progressUpdates',
            'incidentalFindings',
            'sparepartUsages.sparepart',
        ])
            ->where('status', 'waiting_verification')
            ->latest('completed_at')
            ->get();

        $closedWorkOrders = WorkOrder::with(['machine', 'assignedTechnician', 'verifier'])
            ->where('status', 'closed')
            ->latest('verified_at')
            ->limit(15)
            ->get();

        return view('verifications.index', compact('pendingVerifications', 'closedWorkOrders'));
    }

    public function close(Request $request, WorkOrder $workOrder): RedirectResponse
    {
        abort_unless($workOrder->status === 'waiting_verification', 422, 'Work Order ini belum dalam status menunggu verifikasi.');

        $data = $request->validate([
            'verification_notes' => ['nullable', 'string', 'max:1000'],
            'machine_status_after' => ['required', 'in:operational,standby,maintenance'],
        ]);

        DB::transaction(function () use ($request, $workOrder, $data) {
            $workOrder->update([
                'status' => 'closed',
                'progress_percent' => 100,
                'verified_by' => $request->user()->id,
                'verified_at' => now(),
                'verification_status' => 'approved',
                'verification_notes' => $data['verification_notes'] ?: 'Pekerjaan terverifikasi lengkap sesuai checklist dan bukti foto. WO ditutup.',
            ]);

            $workOrder->machine()->update([
                'status' => $data['machine_status_after'],
            ]);

            // Tandai temuan insidental yang terkait sebagai acknowledged bila masih reported
            $workOrder->incidentalFindings()
                ->where('status', 'reported')
                ->update(['status' => 'acknowledged']);

            if ($workOrder->overhaulProject) {
                $workOrder->overhaulProject->recalculateMetrics();
            }
        });

        return redirect()->route('verifications.index')
            ->with('success', 'Work Order '.$workOrder->wo_number.' berhasil diverifikasi dan DITUTUP (Closed). Status mesin diperbarui.');
    }

    public function revise(Request $request, WorkOrder $workOrder): RedirectResponse
    {
        abort_unless($workOrder->status === 'waiting_verification', 422, 'Work Order ini tidak dalam status menunggu verifikasi.');

        $data = $request->validate([
            'verification_notes' => ['required', 'string', 'max:1000'],
        ], [
            'verification_notes.required' => 'Catatan revisi wajib diisi agar teknisi mengetahui perbaikan yang diperlukan.',
        ]);

        DB::transaction(function () use ($request, $workOrder, $data) {
            $workOrder->update([
                'status' => 'in_progress',
                'verified_by' => $request->user()->id,
                'verified_at' => now(),
                'verification_status' => 'revision_needed',
                'verification_notes' => $data['verification_notes'],
            ]);

            if ($workOrder->overhaulProject) {
                $workOrder->overhaulProject->update(['status' => 'in_progress']);
            }
        });

        return redirect()->route('verifications.index')
            ->with('warning', 'Work Order '.$workOrder->wo_number.' dikembalikan ke teknisi untuk revisi.');
    }
}
