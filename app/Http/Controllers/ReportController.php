<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Attendance;
use App\Models\Leave;
use App\Models\JobVacancy;
use App\Models\User;
use App\Models\Department;
use App\Models\Position;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index()
    {
        $summary = [
            'total_employees' => Employee::count(),
            'total_users' => User::count(),
            'total_admins' => User::whereIn('role', ['admin', 'super_admin'])->count(),
            'total_departments' => Department::count(),
            'total_positions' => Position::count(),
            'active_vacancies' => JobVacancy::where('status', 'active')->where('end_date', '>=', now())->count(),
            'pending_leaves' => Leave::where('status', 'pending')->count(),
            'present_today' => Attendance::whereDate('clock_in', now())->distinct('employee_id')->count('employee_id'),
        ];

        return view('reports.index', compact('summary'));
    }
}
