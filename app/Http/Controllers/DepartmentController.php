<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DepartmentController extends Controller
{
    public function index()
    {
        // Ambil data divisi langsung dari tabel employees, hitung total & karyawan aktif
        $departments = Employee::select('department', 
            DB::raw('count(*) as total_employees'),
            DB::raw('SUM(CASE WHEN status = "aktif" THEN 1 ELSE 0 END) as active_employees')
        )
        ->whereNotNull('department')
        ->where('department', '!=', '')
        ->groupBy('department')
        ->orderBy('department')
        ->paginate(15);

        return view('departments.index', compact('departments'));
    }

    public function show($department)
    {
        // Decode nama divisi jika ada spasi
        $departmentName = urldecode($department);

        $employees = Employee::where('department', $departmentName)
            ->latest()
            ->get();

        return view('departments.show', ['department' => $departmentName, 'employees' => $employees]);
    }
}

