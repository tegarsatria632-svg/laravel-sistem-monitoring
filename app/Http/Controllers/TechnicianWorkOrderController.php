<?php

namespace App\Http\Controllers;

use App\Models\IncidentalFinding;
use App\Models\PreventiveSchedule;
use App\Models\ProgressUpdate;
use App\Models\Sparepart;
use App\Models\SparepartUsage;
use App\Models\WorkOrder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class TechnicianWorkOrderController extends Controller
{
    /**
     * Lihat Daftar Jadwal & Work Order (Teknisi / Mekanik)
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        $workOrdersQuery = WorkOrder::with(['machine', 'overhaulProject', 'stages', 'sparepartUsages'])
            ->where(function ($q) use ($user) {
                $q->where('assigned_technician_id', $user->id)
                    ->orWhereHas('overhaulProject.technicians', fn ($tq) => $tq->where('users.id', $user->id));
            })
            ->whereNotIn('status', ['pending_approval', 'rejected']);

        if ($status = $request->string('status')->value()) {
            $workOrdersQuery->where('status', $status);
        }

        $workOrders = $workOrdersQuery->orderByRaw("CASE status WHEN 'in_progress' THEN 1 WHEN 'scheduled' THEN 2 WHEN 'waiting_verification' THEN 3 ELSE 4 END")
            ->orderBy('target_end_date')
            ->get();

        $schedules = PreventiveSchedule::with('machine')
            ->where('assigned_technician_id', $user->id)
            ->where('is_active', true)
            ->orderBy('next_due_date')
            ->get();

        $stats = [
            'active' => $workOrders->whereIn('status', ['scheduled', 'in_progress'])->count(),
            'waiting' => $workOrders->where('status', 'waiting_verification')->count(),
            'closed' => $workOrders->where('status', 'closed')->count(),
            'schedules' => $schedules->count(),
        ];

        return view('technician.work-orders.index', compact('workOrders', 'schedules', 'stats'));
    }

    /**
     * Form Update Progres Tahapan Overhaul & Maintenance
     * <<include>> Unggah Foto Bukti & Checklist Inspeksi
     * <<extend>> Laporkan Temuan Kerusakan Tambahan (Insidental)
     */
    public function editProgress(Request $request, WorkOrder $workOrder): View
    {
        $this->authorizeTechnicianWorkOrder($request->user()->id, $workOrder);

        $workOrder->load([
            'machine.components',
            'stages',
            'progressUpdates.technician',
            'progressUpdates.incidentalFindings.component',
            'overhaulProject',
        ]);

        return view('technician.work-orders.progress', compact('workOrder'));
    }

    public function storeProgress(Request $request, WorkOrder $workOrder): RedirectResponse
    {
        $this->authorizeTechnicianWorkOrder($request->user()->id, $workOrder);

        if (in_array($workOrder->status, ['pending_approval', 'rejected', 'closed'], true)) {
            return back()->withErrors(['work_order' => 'Work Order ini tidak dapat diupdate progresnya pada status saat ini.']);
        }

        $rules = [
            'work_order_stage_id' => ['required', 'exists:work_order_stages,id'],
            'stage_progress' => ['required', 'integer', 'min:0', 'max:100'],
            'notes' => ['required', 'string', 'min:5'],
            // <<include>> Unggah Foto Bukti & Checklist Inspeksi (WAJIB)
            'evidence_photo' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,svg', 'max:5120'],
            'checklist_items' => ['required', 'array', 'min:1'],
            'checklist_items.*.item' => ['required', 'string'],
            'checklist_items.*.status' => ['required', 'in:ok,ng,na'],
            'checklist_items.*.note' => ['nullable', 'string', 'max:255'],
            'submit_for_verification' => ['nullable', 'boolean'],
            // <<extend>> Laporkan Temuan Kerusakan Tambahan (Insidental) — Opsional
            'has_incidental_finding' => ['nullable', 'boolean'],
        ];

        if ($request->boolean('has_incidental_finding')) {
            $rules['finding_title'] = ['required', 'string', 'max:180'];
            $rules['finding_severity'] = ['required', 'in:minor,moderate,major,critical'];
            $rules['finding_component_id'] = ['nullable', 'exists:machine_components,id'];
            $rules['finding_description'] = ['required', 'string'];
            $rules['finding_recommended_action'] = ['nullable', 'string'];
            $rules['finding_estimated_cost'] = ['nullable', 'numeric', 'min:0'];
            $rules['finding_photo'] = ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,svg', 'max:5120'];
        }

        $data = $request->validate($rules, [
            'evidence_photo.required' => 'Foto bukti pekerjaan wajib diunggah (relasi <<include>> Unggah Foto Bukti & Checklist Inspeksi).',
            'checklist_items.required' => 'Checklist inspeksi wajib diisi (relasi <<include>> Unggah Foto Bukti & Checklist Inspeksi).',
        ]);

        $stage = $workOrder->stages()->where('id', $data['work_order_stage_id'])->firstOrFail();

        $evidencePath = $request->file('evidence_photo')->store('evidence', 'public');
        $findingPhotoPath = $request->hasFile('finding_photo')
            ? $request->file('finding_photo')->store('evidence/findings', 'public')
            : null;

        DB::transaction(function () use ($request, $workOrder, $stage, $data, $evidencePath, $findingPhotoPath) {
            $stageProgress = (int) $data['stage_progress'];
            $stageStatus = $stageProgress >= 100 ? 'completed' : ($stageProgress > 0 ? 'in_progress' : 'pending');

            $stage->update([
                'progress_percent' => $stageProgress,
                'status' => $stageStatus,
                'completed_at' => $stageStatus === 'completed' ? now() : null,
            ]);

            $progressUpdate = ProgressUpdate::create([
                'work_order_id' => $workOrder->id,
                'work_order_stage_id' => $stage->id,
                'user_id' => $request->user()->id,
                'stage_name' => $stage->name,
                'progress_percent' => $stageProgress,
                'notes' => $data['notes'],
                'evidence_photo_path' => $evidencePath,
                'checklist_results' => array_values($data['checklist_items']),
                'logged_at' => now(),
            ]);

            // <<extend>> Laporkan Temuan Kerusakan Tambahan (Insidental)
            if ($request->boolean('has_incidental_finding')) {
                IncidentalFinding::create([
                    'progress_update_id' => $progressUpdate->id,
                    'work_order_id' => $workOrder->id,
                    'machine_component_id' => $data['finding_component_id'] ?? null,
                    'reported_by' => $request->user()->id,
                    'title' => $data['finding_title'],
                    'severity' => $data['finding_severity'],
                    'description' => $data['finding_description'],
                    'recommended_action' => $data['finding_recommended_action'] ?? null,
                    'estimated_additional_cost' => (float) ($data['finding_estimated_cost'] ?? 0),
                    'photo_path' => $findingPhotoPath,
                    'status' => 'reported',
                ]);
            }

            // Recalculate WO progress from stages
            $avgProgress = (int) round($workOrder->stages()->avg('progress_percent'));
            $newWoStatus = $workOrder->status === 'scheduled' ? 'in_progress' : $workOrder->status;

            if ($avgProgress >= 100 || $request->boolean('submit_for_verification')) {
                $newWoStatus = 'waiting_verification';
            }

            $workOrder->update([
                'started_at' => $workOrder->started_at ?? now(),
                'completed_at' => $newWoStatus === 'waiting_verification' ? now() : $workOrder->completed_at,
                'progress_percent' => $newWoStatus === 'waiting_verification' ? max($avgProgress, 100) : $avgProgress,
                'status' => $newWoStatus,
            ]);

            // Update machine status automatically when work starts
            $workOrder->machine()->update([
                'status' => $workOrder->type === 'overhaul' ? 'overhaul' : 'maintenance',
            ]);

            if ($workOrder->overhaulProject) {
                $workOrder->overhaulProject->recalculateMetrics();
            }
        });

        $msg = 'Progres tahapan, foto bukti & checklist inspeksi berhasil disimpan.';
        if ($request->boolean('has_incidental_finding')) {
            $msg .= ' Temuan kerusakan tambahan (insidental) juga telah tercatat.';
        }

        return redirect()->route('technician.work-orders.progress', $workOrder)->with('success', $msg);
    }

    /**
     * Catat Pemakaian Sparepart & Biaya (Teknisi / Mekanik)
     */
    public function sparepartIndex(Request $request): View
    {
        $user = $request->user();

        $activeWorkOrders = WorkOrder::with('machine')
            ->where(function ($q) use ($user) {
                $q->where('assigned_technician_id', $user->id)
                    ->orWhereHas('overhaulProject.technicians', fn ($tq) => $tq->where('users.id', $user->id));
            })
            ->whereIn('status', ['scheduled', 'in_progress', 'waiting_verification'])
            ->orderBy('wo_number')
            ->get();

        $spareparts = Sparepart::where('stock', '>', 0)->orderBy('name')->get();

        $usages = SparepartUsage::with(['workOrder.machine', 'sparepart'])
            ->where('recorded_by', $user->id)
            ->latest('usage_date')
            ->latest()
            ->paginate(15);

        return view('technician.spareparts.index', compact('activeWorkOrders', 'spareparts', 'usages'));
    }

    public function storeSparepartUsage(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'work_order_id' => ['required', 'exists:work_orders,id'],
            'sparepart_id' => ['required', 'exists:spareparts,id'],
            'quantity' => ['required', 'integer', 'min:1'],
            'additional_cost' => ['nullable', 'numeric', 'min:0'],
            'usage_date' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $workOrder = WorkOrder::findOrFail($data['work_order_id']);
        $this->authorizeTechnicianWorkOrder($request->user()->id, $workOrder);

        if (in_array($workOrder->status, ['pending_approval', 'rejected', 'closed'], true)) {
            return back()->withErrors(['work_order_id' => 'Tidak dapat mencatat sparepart pada Work Order dengan status ini.'])->withInput();
        }

        $sparepart = Sparepart::findOrFail($data['sparepart_id']);
        if ($sparepart->stock < $data['quantity']) {
            return back()->withErrors([
                'quantity' => 'Stok tidak mencukupi. Stok tersedia untuk '.$sparepart->name.' hanya '.$sparepart->stock.' '.$sparepart->unit.'.',
            ])->withInput();
        }

        DB::transaction(function () use ($request, $workOrder, $sparepart, $data) {
            $unitPrice = (float) $sparepart->unit_price;
            $additionalCost = (float) ($data['additional_cost'] ?? 0);
            $subtotal = ($unitPrice * (int) $data['quantity']) + $additionalCost;

            SparepartUsage::create([
                'work_order_id' => $workOrder->id,
                'sparepart_id' => $sparepart->id,
                'recorded_by' => $request->user()->id,
                'quantity' => $data['quantity'],
                'unit_price' => $unitPrice,
                'additional_cost' => $additionalCost,
                'subtotal' => $subtotal,
                'usage_date' => $data['usage_date'],
                'notes' => $data['notes'] ?? null,
            ]);

            $sparepart->decrement('stock', (int) $data['quantity']);

            if ($workOrder->status === 'scheduled') {
                $workOrder->update([
                    'status' => 'in_progress',
                    'started_at' => $workOrder->started_at ?? now(),
                ]);
            }

            $workOrder->recalculateCosts();
        });

        return back()->with('success', 'Pemakaian '.$data['quantity'].' '.$sparepart->unit.' '.$sparepart->name.' berhasil dicatat. Stok gudang & biaya WO otomatis diperbarui.');
    }

    private function authorizeTechnicianWorkOrder(int $userId, WorkOrder $workOrder): void
    {
        $isAllocated = $workOrder->assigned_technician_id === $userId
            || ($workOrder->overhaulProject && $workOrder->overhaulProject->technicians()->where('users.id', $userId)->exists());

        if (! $isAllocated) {
            abort(403, 'Anda tidak dialokasikan pada Work Order ini.');
        }
    }
}
