<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\AttendanceController;

use App\Http\Controllers\JobVacancyController;
use App\Http\Controllers\JobApplicationController;
use App\Http\Controllers\LeaveController;
use App\Http\Controllers\OvertimeController;

use App\Http\Controllers\UserController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\WorkSettingController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', [\App\Http\Controllers\PublicController::class, 'home'])->name('home');
Route::get('/apply/{vacancy}', [\App\Http\Controllers\PublicController::class, 'applyForm'])->name('public.apply');
Route::post('/apply/{vacancy}', [\App\Http\Controllers\PublicController::class, 'applyStore'])->name('public.apply.store');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // ================================================
    // FITUR KARYAWAN (TAMPIL UNTUK SEMUA ROLE)
    // ================================================
    Route::get('my-profile', [EmployeeController::class, 'myProfile'])->name('employees.mine');
    
    Route::get('my-leaves', [LeaveController::class, 'myLeaves'])->name('leaves.mine');

    Route::get('my-attendance-history', [AttendanceController::class, 'myAttendance'])->name('attendances.mine');

    Route::post('my-attendances/clock-in', [AttendanceController::class, 'clockIn'])->name('attendances.check-in');
    Route::post('my-attendances/clock-out', [AttendanceController::class, 'clockOut'])->name('attendances.check-out');
    
    // Resource leave ditaruh di sini agar karyawan bisa buat/lihat data cuti
    Route::resource('leaves', LeaveController::class)->parameters([
        'leaves' => 'leave'
    ]);
    
    Route::get('my-overtimes', [OvertimeController::class, 'myOvertimes'])->name('overtimes.mine');
    Route::resource('overtimes', OvertimeController::class)->only(['index', 'create', 'store']);
    


    // ================================================
    // AREA ADMIN & SUPER ADMIN (MANAGEMENT)
    // ================================================
    Route::middleware('role:admin,super_admin')->group(function () {
        Route::resource('employees', EmployeeController::class);
        Route::get('attendances/recap', [AttendanceController::class, 'recap'])->name('attendances.recap');
        Route::get('attendances/export-recap-pdf', [AttendanceController::class, 'exportRecapPdf'])->name('attendances.export-recap-pdf');
        Route::get('attendances/export-recap-excel', [AttendanceController::class, 'exportRecapExcel'])->name('attendances.export-recap-excel');
        Route::resource('attendances', AttendanceController::class);

        Route::resource('jobs', JobVacancyController::class);
        Route::resource('applications', JobApplicationController::class);
        Route::get('departments', [\App\Http\Controllers\DepartmentController::class, 'index'])->name('departments.index');
        Route::get('departments/{department}', [\App\Http\Controllers\DepartmentController::class, 'show'])->name('departments.show');
        Route::resource('positions', \App\Http\Controllers\PositionController::class);
        
        // Persetujuan cuti oleh atasan
        Route::post('leaves/{leave}/approve', [LeaveController::class, 'approve'])->name('leaves.approve');
        Route::post('leaves/{leave}/reject', [LeaveController::class, 'reject'])->name('leaves.reject');
        
        // Persetujuan lembur oleh atasan
        Route::post('overtimes/{overtime}/approve', [OvertimeController::class, 'approve'])->name('overtimes.approve');
        Route::post('overtimes/{overtime}/reject', [OvertimeController::class, 'reject'])->name('overtimes.reject');
        
        // Export Rekap Lembur
        Route::get('overtimes/export-excel', [OvertimeController::class, 'exportExcel'])->name('overtimes.export-excel');

    });

    // ================================================
    // AREA KHUSUS SUPER ADMIN
    // ================================================
    Route::middleware('role:super_admin')->group(function () {
        Route::resource('users', UserController::class);
        Route::get('work-settings', [WorkSettingController::class, 'index'])->name('work-settings.index');
        Route::post('work-settings', [WorkSettingController::class, 'update'])->name('work-settings.update');
        Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
    });
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';