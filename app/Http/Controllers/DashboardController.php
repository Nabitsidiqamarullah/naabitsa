<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;
use App\Models\Attendance;
use App\Models\Leave;
use App\Models\JobVacancy;
use App\Models\JobApplication;
use App\Models\Department;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Dapatkan informasi user
        $user = auth()->user();
        $isAdmin = in_array($user->role, ['admin', 'super_admin']);
        $employee = Employee::where('user_id', $user->id)->first();

        // 2. Siapkan Data Statistik
        $sisaCuti = 0;
        $menunggu = 0;
        $disetujui = 0;
        $ditolak = 0;
        
        // Data Khusus Admin
        $totalKaryawan = 0;
        $hadirHariIni = 0;
        $cutiHariIni = 0;
        $pelamarMasuk = 0;
        $karyawanTerbaru = collect();
        $absenHariIni = collect();

        if ($isAdmin) {
            $totalKaryawan = Employee::count();
            $hadirHariIni = Attendance::whereDate('date', today())->count();
            $cutiHariIni = Leave::whereIn('status', ['disetujui', 'approved'])
                            ->whereDate('start_date', '<=', today())
                            ->whereDate('end_date', '>=', today())
                            ->count();
            $pelamarMasuk = JobApplication::where('status', 'pending')->count();
            
            $karyawanTerbaru = Employee::latest()->take(5)->get();
            $absenHariIni = Attendance::with('employee')->whereDate('date', today())->latest()->take(5)->get();
        } else {
            if ($employee) {
                $menunggu = Leave::where('employee_id', $employee->id)->whereIn('status', ['pending', 'tertunda'])->count();
                $disetujui = Leave::where('employee_id', $employee->id)->whereIn('status', ['disetujui', 'approved'])->count();
                $ditolak = Leave::where('employee_id', $employee->id)->whereIn('status', ['ditolak', 'rejected'])->count();
                
                // Hitung sisa cuti (Jatah tahunan default = 12)
                $cutiTerpakai = Leave::where('employee_id', $employee->id)
                    ->whereIn('status', ['disetujui', 'approved'])
                    ->whereYear('start_date', date('Y'))
                    ->sum('duration');
                $sisaCuti = max(0, 12 - $cutiTerpakai);
            }
        }

        // 3. Data Chart (Donut Chart) - Hanya untuk Karyawan
        $chartData = [
            'labels' => ['Disetujui', 'Menunggu', 'Ditolak'],
            'data' => [$disetujui, $menunggu, $ditolak]
        ];

        return view('dashboard', compact(
            'isAdmin', 
            'employee', 
            'sisaCuti', 
            'menunggu', 
            'disetujui', 
            'ditolak', 
            'totalKaryawan', 
            'hadirHariIni',
            'cutiHariIni',
            'pelamarMasuk',
            'karyawanTerbaru',
            'absenHariIni',
            'chartData'
        ));
    }
}