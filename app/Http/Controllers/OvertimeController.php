<?php

namespace App\Http\Controllers;

use App\Models\Overtime;
use App\Models\Employee;
use App\Models\WorkSetting;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\OvertimeRecapExport;

class OvertimeController extends Controller
{
    public function index(Request $request)
    {
        if (Auth::user()->role === 'employee') {
            return redirect()->route('overtimes.mine');
        }

        $query = Overtime::with(['employee'])->latest();
        
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        $overtimes = $query->paginate(10);
        return view('overtimes.index', compact('overtimes'));
    }

    public function myOvertimes(Request $request)
    {
        $employee = Auth::user()->employee;
        if (!$employee) {
            return redirect()->route('dashboard')->with('error', 'Data karyawan Anda belum terdaftar.');
        }
        
        $query = Overtime::where('employee_id', $employee->id)->latest();
        
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }
        
        $overtimes = $query->paginate(10);
        return view('overtimes.mine', compact('overtimes', 'employee'));
    }

    public function create()
    {
        return view('overtimes.form');
    }

    public function store(Request $request)
    {
        $employee = Auth::user()->employee;
        if (!$employee) {
            return back()->with('error', 'Profil karyawan tidak ditemukan.');
        }

        $request->validate([
            'date' => 'required|date',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'reason' => 'required|string',
        ]);

        Overtime::create([
            'employee_id' => $employee->id,
            'date' => $request->date,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'reason' => $request->reason,
            'status' => 'pending', 
        ]);

        if (Auth::user()->role === 'employee') {
            return redirect()->route('overtimes.mine')->with('success', 'Pengajuan lembur berhasil dibuat!');
        }
        
        return redirect()->route('overtimes.index')->with('success', 'Pengajuan lembur berhasil dibuat!');
    }

    public function approve(Overtime $overtime)
    {
        $setting = WorkSetting::first();
        $rate = $setting ? $setting->overtime_rate_per_hour : 0;

        $start = Carbon::parse($overtime->date . ' ' . $overtime->start_time);
        $end = Carbon::parse($overtime->date . ' ' . $overtime->end_time);
        
        // Cek jika end_time lebih kecil dari start_time (lewat tengah malam)
        if ($end->lt($start)) {
            $end->addDay();
        }

        // Durasi dalam jam
        $durationHours = $start->diffInMinutes($end) / 60;
        
        $totalAmount = $durationHours * $rate;

        $overtime->update([
            'status' => 'approved',
            'approved_by_id' => Auth::id(),
            'duration_hours' => $durationHours,
            'rate_per_hour' => $rate,
            'total_amount' => $totalAmount,
        ]);

        return back()->with('success', 'Pengajuan lembur disetujui. Total dihitung: Rp ' . number_format($totalAmount, 0, ',', '.'));
    }

    public function reject(Overtime $overtime)
    {
        $overtime->update([
            'status' => 'rejected',
            'approved_by_id' => Auth::id(),
        ]);
        return back()->with('success', 'Pengajuan lembur ditolak.');
    }

    public function exportExcel(Request $request)
    {
        $month = $request->input('month', now()->month);
        $year = $request->input('year', now()->year);

        // Fetch employees who have approved overtimes in the given month/year
        $employees = Employee::whereHas('overtimes', function ($query) use ($month, $year) {
            $query->where('status', 'approved')
                  ->whereMonth('date', $month)
                  ->whereYear('date', $year);
        })->with(['overtimes' => function ($query) use ($month, $year) {
            $query->where('status', 'approved')
                  ->whereMonth('date', $month)
                  ->whereYear('date', $year);
        }])->orderBy('name')->get();

        $recapData = [];
        $totalDaysAll = 0;
        $totalHoursAll = 0;
        $totalAmountAll = 0;

        foreach ($employees as $employee) {
            $totalDays = $employee->overtimes->count();
            $totalHours = $employee->overtimes->sum('duration_hours');
            $totalAmount = $employee->overtimes->sum('total_amount');

            $recapData[] = [
                'employee' => $employee,
                'total_days' => $totalDays,
                'total_hours' => $totalHours,
                'total_amount' => $totalAmount,
            ];

            $totalDaysAll += $totalDays;
            $totalHoursAll += $totalHours;
            $totalAmountAll += $totalAmount;
        }

        $summary = [
            'total_days' => $totalDaysAll,
            'total_hours' => $totalHoursAll,
            'total_amount' => $totalAmountAll,
        ];

        $filename = 'Rekap-Lembur-' . Carbon::create($year, $month, 1)->format('M-Y') . '.xlsx';
        return Excel::download(new OvertimeRecapExport($recapData, $summary, $month, $year), $filename);
    }
}
