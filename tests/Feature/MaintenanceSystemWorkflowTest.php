<?php

namespace Tests\Feature;

use App\Models\Machine;
use App\Models\OverhaulProject;
use App\Models\PreventiveSchedule;
use App\Models\Sparepart;
use App\Models\User;
use App\Models\WorkOrder;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MaintenanceSystemWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_role_based_access_control_matches_use_case_diagram(): void
    {
        $admin = User::where('email', 'admin@overhaulops.test')->firstOrFail();
        $manajer = User::where('email', 'manajer@overhaulops.test')->firstOrFail();
        $teknisi = User::where('email', 'teknisi@overhaulops.test')->firstOrFail();

        // Guest redirected to login
        $this->get('/dashboard')->assertRedirect('/login');

        // Admin / Planner Maintenance permissions
        $this->actingAs($admin)->get('/dashboard')->assertOk();
        $this->actingAs($admin)->get('/master/machines')->assertOk();
        $this->actingAs($admin)->get('/master/spareparts')->assertOk();
        $this->actingAs($admin)->get('/preventive')->assertOk();
        $this->actingAs($admin)->get('/overhaul-projects')->assertOk();
        $this->actingAs($admin)->get('/verifications')->assertOk();
        $this->actingAs($admin)->get('/reports')->assertOk();
        // Admin cannot access Manajer approval or Teknisi field execution routes
        $this->actingAs($admin)->get('/approvals')->assertForbidden();
        $this->actingAs($admin)->get('/technician/work-orders')->assertForbidden();

        // Manajer Operasional permissions
        $this->actingAs($manajer)->get('/dashboard')->assertOk();
        $this->actingAs($manajer)->get('/approvals')->assertOk();
        $this->actingAs($manajer)->get('/reports')->assertOk();
        // Manajer cannot manage master data, PM schedules, closing WO, or technician tasks
        $this->actingAs($manajer)->get('/master/machines')->assertForbidden();
        $this->actingAs($manajer)->get('/preventive')->assertForbidden();
        $this->actingAs($manajer)->get('/verifications')->assertForbidden();
        $this->actingAs($manajer)->get('/technician/work-orders')->assertForbidden();

        // Teknisi / Mekanik permissions
        $this->actingAs($teknisi)->get('/technician/work-orders')->assertOk();
        $this->actingAs($teknisi)->get('/technician/sparepart-usages')->assertOk();
        // Teknisi cannot access dashboard, reports, approvals, master data, or closing WO
        $this->actingAs($teknisi)->get('/dashboard')->assertForbidden();
        $this->actingAs($teknisi)->get('/reports')->assertForbidden();
        $this->actingAs($teknisi)->get('/approvals')->assertForbidden();
        $this->actingAs($teknisi)->get('/master/machines')->assertForbidden();
        $this->actingAs($teknisi)->get('/verifications')->assertForbidden();
    }

    public function test_end_to_end_overhaul_lifecycle_including_include_and_extend_relations(): void
    {
        Storage::fake('public');

        $admin = User::where('email', 'admin@overhaulops.test')->firstOrFail();
        $manajer = User::where('email', 'manajer@overhaulops.test')->firstOrFail();
        $teknisi = User::where('email', 'teknisi@overhaulops.test')->firstOrFail();
        $machine = Machine::where('code', 'MCH-GEN-05')->firstOrFail();
        $sparepart = Sparepart::where('code', 'SP-BRG-6312')->firstOrFail();
        $initialStock = $sparepart->stock;

        // 1. Admin: Buat Proyek Overhaul tanpa Alokasi Teknisi harus gagal (<<include>> wajib)
        $this->actingAs($admin)->post('/overhaul-projects', [
            'project_code' => 'OVH-2026-999',
            'title' => 'Overhaul Genset 1500kVA',
            'machine_id' => $machine->id,
            'scope_description' => 'Overhaul top-end cylinder & injector.',
            'priority' => 'high',
            'target_start_date' => now()->addDays(2)->toDateString(),
            'target_end_date' => now()->addDays(10)->toDateString(),
            'estimated_budget' => 22000000,
            'lead_technician_id' => $teknisi->id,
            // technician_ids omitted intentionally
        ])->assertSessionHasErrors('technician_ids');

        // 2. Admin: Buat Proyek Overhaul dengan <<include>> Alokasi Teknisi & Target Waktu
        $response = $this->actingAs($admin)->post('/overhaul-projects', [
            'project_code' => 'OVH-2026-999',
            'title' => 'Overhaul Genset 1500kVA',
            'machine_id' => $machine->id,
            'scope_description' => 'Overhaul top-end cylinder, kalibrasi injector, dan pengujian beban.',
            'priority' => 'high',
            'target_start_date' => now()->addDays(2)->toDateString(),
            'target_end_date' => now()->addDays(10)->toDateString(),
            'estimated_budget' => 22000000,
            'estimated_labor_cost' => 3000000,
            'lead_technician_id' => $teknisi->id,
            'technician_ids' => [$teknisi->id],
            'technician_roles' => [$teknisi->id => 'Lead Mekanik Genset'],
            'technician_hours' => [$teknisi->id => 40],
        ]);
        $response->assertRedirect();

        $project = OverhaulProject::where('project_code', 'OVH-2026-999')->firstOrFail();
        $this->assertEquals('pending_approval', $project->status);
        $this->assertCount(1, $project->technicians);
        $wo = $project->workOrders()->firstOrFail();
        $this->assertEquals('pending_approval', $wo->status);
        $this->assertEquals(5, $wo->stages()->count());

        // 3. Manajer Operasional: Approval Rencana & Estimasi Proyek Overhaul
        $this->actingAs($manajer)->post("/approvals/{$project->id}/approve", [
            'approval_notes' => 'Disetujui sesuai RAB.',
        ])->assertRedirect('/approvals');

        $project->refresh();
        $wo->refresh();
        $this->assertEquals('approved', $project->status);
        $this->assertEquals('scheduled', $wo->status);

        // 4. Teknisi: Catat Pemakaian Sparepart & Biaya
        $this->actingAs($teknisi)->post('/technician/sparepart-usages', [
            'work_order_id' => $wo->id,
            'sparepart_id' => $sparepart->id,
            'quantity' => 2,
            'additional_cost' => 150000,
            'usage_date' => now()->toDateString(),
            'notes' => 'Penggantian bearing alternator.',
        ])->assertRedirect();

        $sparepart->refresh();
        $wo->refresh();
        $this->assertEquals($initialStock - 2, $sparepart->stock);
        $this->assertEquals((2 * 850000) + 150000, (float) $wo->sparepart_cost);
        $this->assertEquals(3000000 + (2 * 850000) + 150000, (float) $wo->total_cost);

        // 5. Teknisi: Update Progres tanpa foto bukti harus gagal (<<include>> wajib)
        $firstStage = $wo->stages()->firstOrFail();
        $this->actingAs($teknisi)->post("/technician/work-orders/{$wo->id}/progress", [
            'work_order_stage_id' => $firstStage->id,
            'stage_progress' => 100,
            'notes' => 'Persiapan selesai.',
            'checklist_items' => [
                ['item' => 'LOTO terpasang', 'status' => 'ok', 'note' => 'Aman'],
            ],
        ])->assertSessionHasErrors('evidence_photo');

        // 6. Teknisi: Update Progres + <<include>> Foto & Checklist + <<extend>> Temuan Insidental + ajukan verifikasi
        $fakeEvidence = UploadedFile::fake()->create('bukti-overhaul.svg', 10, 'image/svg+xml');
        $this->actingAs($teknisi)->post("/technician/work-orders/{$wo->id}/progress", [
            'work_order_stage_id' => $firstStage->id,
            'stage_progress' => 100,
            'notes' => 'Seluruh tahapan selesai diuji dengan hasil prima.',
            'evidence_photo' => $fakeEvidence,
            'checklist_items' => [
                ['item' => 'LOTO terpasang', 'status' => 'ok', 'note' => 'Terverifikasi'],
                ['item' => 'Uji beban 100%', 'status' => 'ok', 'note' => 'Stabil 50Hz'],
            ],
            'has_incidental_finding' => '1',
            'finding_title' => 'Selang bahan bakar getas',
            'finding_severity' => 'moderate',
            'finding_description' => 'Ditemukan retakan kecil pada selang supply solar.',
            'finding_recommended_action' => 'Ganti selang braided high-pressure.',
            'finding_estimated_cost' => 450000,
            'submit_for_verification' => '1',
        ])->assertRedirect();

        $wo->refresh();
        $this->assertEquals('waiting_verification', $wo->status);
        $this->assertEquals(1, $wo->progressUpdates()->count());
        $this->assertEquals(1, $wo->incidentalFindings()->count());

        // 7. Admin: Verifikasi Penyelesaian Pekerjaan (Closing WO)
        $this->actingAs($admin)->post("/verifications/{$wo->id}/close", [
            'machine_status_after' => 'operational',
            'verification_notes' => 'Terverifikasi lengkap, mesin kembali beroperasi.',
        ])->assertRedirect('/verifications');

        $wo->refresh();
        $project->refresh();
        $machine->refresh();
        $this->assertEquals('closed', $wo->status);
        $this->assertEquals('completed', $project->status);
        $this->assertEquals('operational', $machine->status);
    }

    public function test_preventive_schedule_generates_work_order_and_reports_export_pdf_and_excel(): void
    {
        $admin = User::where('email', 'admin@overhaulops.test')->firstOrFail();
        $manajer = User::where('email', 'manajer@overhaulops.test')->firstOrFail();
        $schedule = PreventiveSchedule::firstOrFail();

        // Generate WO from Preventive Maintenance schedule
        $woCountBefore = WorkOrder::count();
        $this->actingAs($admin)->post("/preventive/{$schedule->id}/generate-wo")->assertRedirect();
        $this->assertEquals($woCountBefore + 1, WorkOrder::count());

        // Export PDF (Manajer Operasional)
        $pdfResponse = $this->actingAs($manajer)->get('/reports/export-pdf');
        $pdfResponse->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $pdfResponse->headers->get('content-type'));
        $this->assertStringStartsWith('%PDF', $pdfResponse->getContent());

        // Export Excel .xlsx (Admin / Planner Maintenance)
        $excelResponse = $this->actingAs($admin)->get('/reports/export-excel');
        $excelResponse->assertOk();
        $this->assertStringContainsString(
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            (string) $excelResponse->headers->get('content-type')
        );
    }

    public function test_all_blade_views_render_without_errors_across_roles(): void
    {
        $admin = User::where('email', 'admin@overhaulops.test')->firstOrFail();
        $manajer = User::where('email', 'manajer@overhaulops.test')->firstOrFail();
        $teknisi = User::where('email', 'teknisi@overhaulops.test')->firstOrFail();

        $machine = Machine::firstOrFail();
        $sparepart = Sparepart::firstOrFail();
        $schedule = PreventiveSchedule::firstOrFail();
        $pendingOverhaul = OverhaulProject::where('status', 'pending_approval')->firstOrFail();
        $activeOverhaul = OverhaulProject::where('status', 'in_progress')->firstOrFail();
        $activeWo = WorkOrder::where('wo_number', 'WO-2026-0001')->firstOrFail();

        // Admin views
        foreach ([
            '/dashboard',
            '/master/machines',
            '/master/machines/create',
            "/master/machines/{$machine->id}",
            "/master/machines/{$machine->id}/edit",
            '/master/spareparts',
            '/master/spareparts/create',
            "/master/spareparts/{$sparepart->id}/edit",
            '/preventive',
            '/preventive/create',
            "/preventive/{$schedule->id}/edit",
            '/overhaul-projects',
            '/overhaul-projects/create',
            "/overhaul-projects/{$activeOverhaul->id}",
            '/work-orders',
            '/work-orders/create',
            "/work-orders/{$activeWo->id}",
            '/verifications',
            '/reports',
        ] as $uri) {
            $this->actingAs($admin)->get($uri)->assertOk();
        }

        // Manajer views
        foreach ([
            '/dashboard',
            '/approvals',
            "/approvals/{$pendingOverhaul->id}",
            "/overhaul-projects/{$pendingOverhaul->id}",
            "/work-orders/{$activeWo->id}",
            '/reports',
        ] as $uri) {
            $this->actingAs($manajer)->get($uri)->assertOk();
        }

        // Teknisi views
        foreach ([
            '/technician/work-orders',
            "/technician/work-orders/{$activeWo->id}/progress",
            "/work-orders/{$activeWo->id}",
            '/technician/sparepart-usages',
        ] as $uri) {
            $this->actingAs($teknisi)->get($uri)->assertOk();
        }
    }
}
