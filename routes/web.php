<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\PayrollController;
use App\Http\Controllers\JobVacancyController;
use App\Http\Controllers\JobApplicationController;
use App\Http\Controllers\LeaveController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\PositionController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use App\Models\Employee;
use App\Models\Attendance;
use Carbon\Carbon;
use App\Models\JobVacancy;
use App\Models\Leave;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        $totalEmployees = Employee::count();
        $departmentDistribution = Employee::select('department', DB::raw('count(*) as count'))
            ->groupBy('department')
            ->get();

        $presentToday = Attendance::whereDate('clock_in', Carbon::today())
            ->distinct('employee_id')
            ->count('employee_id');

        $activeVacancies = JobVacancy::where('status', 'active')
            ->where('end_date', '>=', now())
            ->count();

        $pendingLeaves = Leave::where('status', 'pending')->count();

        // Gather recent activities
        $recentLeaves = Leave::with('employee')
            ->latest()
            ->take(5)
            ->get()
            ->map(function ($leave) {
                return [
                    'type' => 'leave',
                    'date' => $leave->created_at,
                    'description' => $leave->employee->name . ' mengajukan cuti ' . strtolower($leave->type),
                    'status' => $leave->status
                ];
            });

        $recentAttendances = Attendance::with('employee')
            ->latest()
            ->take(5)
            ->get()
            ->map(function ($attendance) {
                return [
                    'type' => 'attendance',
                    'date' => $attendance->clock_in,
                    'description' => $attendance->employee->name . ' melakukan ' . ($attendance->clock_out ? 'clock out' : 'clock in'),
                    'status' => 'completed'
                ];
            });

        $recentApplications = JobVacancy::withCount('applications')
            ->latest()
            ->take(5)
            ->get()
            ->map(function ($vacancy) {
                return [
                    'type' => 'job',
                    'date' => $vacancy->created_at,
                    'description' => 'Lowongan baru: ' . $vacancy->title . ' (' . $vacancy->applications_count . ' pelamar)',
                    'status' => $vacancy->status
                ];
            });

        $recentActivities = $recentLeaves->concat($recentAttendances)
            ->concat($recentApplications)
            ->sortByDesc('date')
            ->take(10)
            ->values();

        return view('dashboard', compact(
            'totalEmployees',
            'departmentDistribution',
            'presentToday',
            'activeVacancies',
            'pendingLeaves',
            'recentActivities'
        ));
    })->name('dashboard');

    // ============================================================
    // SUPER ADMIN ONLY - Akses penuh sistem & konfigurasi
    // ============================================================
    Route::middleware('role:super_admin')->group(function () {
        // System Config & User Management akan ditambah di sini
        // (Belum ada di fase ini, siap untuk expansion)
    });

    // ============================================================
    // HR ADMIN ONLY (admin, super_admin) - Operasional harian
    // Kelola: Karyawan, Absensi, Payroll, Rekrutmen, Cuti Approval
    // ============================================================
    Route::middleware('role:admin,super_admin')->group(function () {
        // Karyawan Management
        Route::resource('employees', EmployeeController::class);

        // Absensi Management (manual input + approve)
        Route::resource('attendances', AttendanceController::class);
        Route::post('attendances/clock-in', [AttendanceController::class, 'clockIn'])->name('attendances.clockIn');
        Route::post('attendances/clock-out', [AttendanceController::class, 'clockOut'])->name('attendances.clockOut');

        // Payroll Management
        Route::resource('payrolls', PayrollController::class);
        Route::get('payrolls/{payroll}/print', [PayrollController::class, 'print'])->name('payrolls.print');
        Route::post('payrolls/generate', [PayrollController::class, 'generate'])->name('payrolls.generate');

        // Rekrutmen Internal Management
        Route::resource('jobs', JobVacancyController::class);
        Route::resource('applications', JobApplicationController::class);
        Route::post('applications/{application}/schedule-interview', [JobApplicationController::class, 'scheduleInterview'])
            ->name('applications.scheduleInterview');

        // Cuti Approval (View & Approve/Reject only)
        Route::post('leaves/{leave}/approve', [LeaveController::class, 'approve'])->name('leaves.approve');
        Route::post('leaves/{leave}/reject', [LeaveController::class, 'reject'])->name('leaves.reject');
    });

    // ============================================================
    // ALL AUTHENTICATED USERS (admin, super_admin, user)
    // Self-service: Cuti, Profil, Slip Gaji
    // ============================================================
    // Cuti - Viewable & manageable by all authenticated users
    Route::resource('leaves', LeaveController::class);
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
