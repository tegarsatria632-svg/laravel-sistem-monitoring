<?php

use App\Http\Controllers\ApprovalController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MachineController;
use App\Http\Controllers\OverhaulProjectController;
use App\Http\Controllers\PreventiveScheduleController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SparepartController;
use App\Http\Controllers\TechnicianWorkOrderController;
use App\Http\Controllers\VerificationController;
use App\Http\Controllers\WorkOrderController;
use Illuminate\Support\Facades\Route;

// Redirect root sesuai role autentikasi
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route(auth()->user()->homeRoute());
    }

    return redirect()->route('login');
});

// =========================================================================
// USE CASE: Login & Autentikasi Role (<<include>> oleh modul-modul utama)
// =========================================================================
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {

    // =====================================================================
    // AKTOR: Admin / Planner Maintenance & Manajer Operasional
    // 1. Pantau Dashboard Status Mesin & Progres Overhaul
    // 2. Cetak Laporan Histori Maintenance & Overhaul (PDF/Excel)
    // =====================================================================
    Route::middleware('role:admin,manajer')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/export-pdf', [ReportController::class, 'exportPdf'])->name('reports.pdf');
        Route::get('/reports/export-excel', [ReportController::class, 'exportExcel'])->name('reports.excel');
    });

    // =====================================================================
    // AKTOR: Admin / Planner Maintenance
    // 1. Kelola Data Master Mesin, Komponen & Sparepart
    // 2. Kelola Jadwal Preventive Maintenance Rutin
    // 3. Buat Proyek Overhaul Terjadwal & Work Order (<<include>> Alokasi Teknisi & Target Waktu)
    // 4. Verifikasi Penyelesaian Pekerjaan (Closing WO)
    // =====================================================================
    Route::middleware('role:admin')->group(function () {
        // Master Mesin & Komponen
        Route::prefix('master')->name('master.')->group(function () {
            Route::resource('machines', MachineController::class);
            Route::post('machines/{machine}/components', [MachineController::class, 'storeComponent'])->name('machines.components.store');
            Route::put('machines/{machine}/components/{component}', [MachineController::class, 'updateComponent'])->name('machines.components.update');
            Route::delete('machines/{machine}/components/{component}', [MachineController::class, 'destroyComponent'])->name('machines.components.destroy');

            Route::resource('spareparts', SparepartController::class)->except(['show']);
            Route::post('spareparts/{sparepart}/restock', [SparepartController::class, 'restock'])->name('spareparts.restock');
        });

        // Jadwal Preventive Maintenance Rutin
        Route::resource('preventive', PreventiveScheduleController::class)->except(['show']);
        Route::post('preventive/{preventive}/generate-wo', [PreventiveScheduleController::class, 'generateWorkOrder'])->name('preventive.generate-wo');

        // Proyek Overhaul Terjadwal & Work Order (+ Alokasi Teknisi & Target Waktu)
        Route::get('/overhaul-projects', [OverhaulProjectController::class, 'index'])->name('overhaul.index');
        Route::get('/overhaul-projects/create', [OverhaulProjectController::class, 'create'])->name('overhaul.create');
        Route::post('/overhaul-projects', [OverhaulProjectController::class, 'store'])->name('overhaul.store');
        Route::post('/overhaul-projects/{overhaul}/resubmit', [OverhaulProjectController::class, 'resubmit'])->whereNumber('overhaul')->name('overhaul.resubmit');

        Route::get('/work-orders', [WorkOrderController::class, 'index'])->name('work-orders.index');
        Route::get('/work-orders/create', [WorkOrderController::class, 'create'])->name('work-orders.create');
        Route::post('/work-orders', [WorkOrderController::class, 'store'])->name('work-orders.store');

        // Verifikasi Penyelesaian Pekerjaan (Closing WO)
        Route::get('/verifications', [VerificationController::class, 'index'])->name('verifications.index');
        Route::post('/verifications/{workOrder}/close', [VerificationController::class, 'close'])->whereNumber('workOrder')->name('verifications.close');
        Route::post('/verifications/{workOrder}/revise', [VerificationController::class, 'revise'])->whereNumber('workOrder')->name('verifications.revise');
    });

    // Shared Detail Views (diletakkan setelah static routes /create + whereNumber)
    Route::middleware('role:admin,manajer')->group(function () {
        Route::get('/overhaul-projects/{overhaul}', [OverhaulProjectController::class, 'show'])->whereNumber('overhaul')->name('overhaul.show');
    });

    Route::get('/work-orders/{workOrder}', [WorkOrderController::class, 'show'])->whereNumber('workOrder')->name('work-orders.show');

    // =====================================================================
    // AKTOR: Manajer Operasional
    // - Approval Rencana & Estimasi Proyek Overhaul
    // =====================================================================
    Route::middleware('role:manajer')->prefix('approvals')->name('approvals.')->group(function () {
        Route::get('/', [ApprovalController::class, 'index'])->name('index');
        Route::get('/{overhaulProject}', [ApprovalController::class, 'show'])->name('show');
        Route::post('/{overhaulProject}/approve', [ApprovalController::class, 'approve'])->name('approve');
        Route::post('/{overhaulProject}/reject', [ApprovalController::class, 'reject'])->name('reject');
    });

    // =====================================================================
    // AKTOR: Teknisi / Mekanik
    // 1. Lihat Daftar Jadwal & Work Order
    // 2. Update Progres Tahapan Overhaul & Maintenance
    //    - <<include>> Unggah Foto Bukti & Checklist Inspeksi
    //    - <<extend>> Laporkan Temuan Kerusakan Tambahan (Insidental)
    // 3. Catat Pemakaian Sparepart & Biaya
    // =====================================================================
    Route::middleware('role:teknisi')->prefix('technician')->name('technician.')->group(function () {
        Route::get('/work-orders', [TechnicianWorkOrderController::class, 'index'])->name('work-orders.index');
        Route::get('/work-orders/{workOrder}/progress', [TechnicianWorkOrderController::class, 'editProgress'])->name('work-orders.progress');
        Route::post('/work-orders/{workOrder}/progress', [TechnicianWorkOrderController::class, 'storeProgress'])->name('work-orders.progress.store');

        Route::get('/sparepart-usages', [TechnicianWorkOrderController::class, 'sparepartIndex'])->name('spareparts.index');
        Route::post('/sparepart-usages', [TechnicianWorkOrderController::class, 'storeSparepartUsage'])->name('spareparts.store');
    });
});
