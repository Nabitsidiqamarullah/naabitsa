<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use App\Models\WorkSetting;
use App\Exports\AttendanceRecapExport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class AttendanceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $attendances = Attendance::with('employee')
            ->when(request('date'), function ($query, $date) {
                $query->whereDate('date', $date);
            })
            ->when(request('status'), function ($query, $status) {
                $query->where('status', $status);
            })
            ->latest()
            ->paginate(10);

        return view('attendances.index', compact('attendances'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $employees = Employee::active()->get();
        return view('attendances.form', compact('employees'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'date' => 'required|date',
            'clock_in' => 'required|date_format:H:i',
            'clock_out' => 'nullable|date_format:H:i|after:clock_in',
            'status' => 'required|in:present,absent,late,leave,sick',
            'notes' => 'nullable|string',
            'location_in' => 'nullable|string',
            'location_out' => 'nullable|string',
        ]);

        Attendance::create($validated + [
            'ip_address' => $request->ip(),
            'device' => $request->userAgent(),
        ]);

        return redirect()
            ->route('attendances.index')
            ->with('success', 'Data absensi berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Attendance $attendance)
    {
        return view('attendances.show', compact('attendance'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Attendance $attendance)
    {
        $employees = Employee::active()->get();
        return view('attendances.form', compact('attendance', 'employees'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Attendance $attendance)
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'date' => 'required|date',
            'clock_in' => 'required|date_format:H:i',
            'clock_out' => 'nullable|date_format:H:i|after:clock_in',
            'status' => 'required|in:present,absent,late,leave,sick',
            'notes' => 'nullable|string',
            'location_in' => 'nullable|string',
            'location_out' => 'nullable|string',
        ]);

        $attendance->update($validated);

        return redirect()
            ->route('attendances.index')
            ->with('success', 'Data absensi berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Attendance $attendance)
    {
        $attendance->delete();

        return redirect()
            ->route('attendances.index')
            ->with('success', 'Data absensi berhasil dihapus');
    }

    // ============================================================
    // METHOD TAMBAHAN UNTUK USER/KARYAWAN
    // ============================================================

    /**
     * Menampilkan riwayat absensi milik karyawan sendiri.
     */
    public function myAttendance()
    {
        $employee = auth()->user()->employee;
        if (!$employee) {
            return redirect()->route('dashboard')
                ->with('error', 'Data karyawan tidak ditemukan.');
        }

        $attendances = Attendance::where('employee_id', $employee->id)
            ->when(request('month'), fn($q, $m) => $q->whereMonth('date', $m))
            ->when(request('year'), fn($q, $y) => $q->whereYear('date', $y))
            ->latest()
            ->paginate(20);

        return view('attendances.mine', compact('attendances', 'employee'));
    }

    /**
     * Melakukan absensi masuk (Clock In) dengan validasi geolokasi.
     */
    public function clockIn(Request $request)
    {
        $employee = auth()->user()->employee;
        if (!$employee) {
            return response()->json(['message' => 'Data karyawan tidak ditemukan'], 403);
        }

        // Cek apakah sudah absen hari ini
        $existing = Attendance::where('employee_id', $employee->id)
            ->whereDate('date', today())->first();
        if ($existing) {
            return response()->json(['message' => 'Anda sudah melakukan clock in hari ini'], 422);
        }

        $validated = $request->validate([
            'latitude'  => 'required|numeric',
            'longitude' => 'required|numeric',
        ]);

        // Validasi jarak dari kantor (menggunakan WorkSetting)
        $setting = WorkSetting::first();
        if ($setting && $setting->office_latitude && $setting->office_longitude) {
            $distance = $this->calculateDistance(
                $validated['latitude'], $validated['longitude'],
                $setting->office_latitude, $setting->office_longitude
            );
            if ($distance > $setting->max_radius_meters) {
                return response()->json([
                    'message' => 'Anda tidak berada di area kantor. Jarak: ' . round($distance) . 'm'
                ], 422);
            }
        }

        $workStartTime = $setting->work_start_time ?? '08:00';
        $isLate = now()->format('H:i:s') > $workStartTime;

        $attendance = Attendance::create([
            'employee_id' => $employee->id,
            'date'        => today()->toDateString(),
            'clock_in'    => now()->format('H:i'),
            'status'      => $isLate ? 'late' : 'present',
            'location_in' => $validated['latitude'] . ',' . $validated['longitude'],
            'ip_address'  => $request->ip(),
            'device'      => $request->userAgent(),
        ]);

        return response()->json(['message' => 'Berhasil clock in', 'data' => $attendance]);
    }

    /**
     * Melakukan absensi keluar (Clock Out) dengan validasi geolokasi.
     */
    public function clockOut(Request $request)
    {
        $employee = auth()->user()->employee;
        if (!$employee) {
            return response()->json(['message' => 'Data karyawan tidak ditemukan'], 403);
        }

        $attendance = Attendance::where('employee_id', $employee->id)
            ->whereDate('date', today())
            ->first();

        if (!$attendance) {
            return response()->json(['message' => 'Anda belum melakukan clock in hari ini'], 422);
        }

        if ($attendance->clock_out) {
            return response()->json(['message' => 'Anda sudah melakukan clock out hari ini'], 422);
        }

        $validated = $request->validate([
            'latitude'  => 'required|numeric',
            'longitude' => 'required|numeric',
        ]);

        // Opsional: Validasi jarak untuk clock out jika diperlukan
        $setting = WorkSetting::first();
        if ($setting && $setting->office_latitude && $setting->office_longitude) {
            $distance = $this->calculateDistance(
                $validated['latitude'], $validated['longitude'],
                $setting->office_latitude, $setting->office_longitude
            );
            if ($distance > $setting->max_radius_meters) {
                return response()->json([
                    'message' => 'Anda tidak berada di area kantor saat clock out. Jarak: ' . round($distance) . 'm'
                ], 422);
            }
        }

        $workEndTime = $setting->work_end_time ?? '17:00';
        $isSufficient = now()->format('H:i:s') >= $workEndTime;

        $attendance->update([
            'clock_out'       => now()->format('H:i'),
            'location_out'    => $validated['latitude'] . ',' . $validated['longitude'],
            'checkout_status' => $isSufficient ? 'cukup' : 'kurang',
        ]);

        return response()->json(['message' => 'Berhasil clock out', 'data' => $attendance]);
    }

    /**
     * Menampilkan rekap absensi bulanan per karyawan.
     */
    public function recap(Request $request)
    {
        $month     = $request->input('month', now()->month);
        $year      = $request->input('year', now()->year);
        $department = $request->input('department');

        // Ambil semua karyawan aktif (dengan filter divisi jika ada)
        $employeeQuery = Employee::active()->with([
            'attendances' => function ($q) use ($month, $year) {
                $q->whereMonth('date', $month)->whereYear('date', $year);
            }
        ]);

        if ($department) {
            $employeeQuery->where('department', $department);
        }

        $employees = $employeeQuery->orderBy('name')->get();

        // Hitung hari kerja efektif dalam bulan tsb (Senin-Jumat)
        $startDate = Carbon::create($year, $month, 1)->startOfMonth();
        $endDate   = Carbon::create($year, $month, 1)->endOfMonth();
        $workDays  = 0;
        for ($d = $startDate->copy(); $d->lte($endDate); $d->addDay()) {
            if (!$d->isWeekend()) {
                $workDays++;
            }
        }

        // Bangun data rekap per karyawan
        $recapData = $employees->map(function ($employee) {
            $attendances = $employee->attendances;

            $present  = $attendances->where('status', 'present')->count();
            $late     = $attendances->where('status', 'late')->count();
            $absent   = $attendances->where('status', 'absent')->count();
            $leave    = $attendances->where('status', 'leave')->count();
            $sick     = $attendances->where('status', 'sick')->count();

            // Total jam kerja (dalam menit → jam)
            $totalMinutes = $attendances->sum(function ($a) {
                if ($a->clock_in && $a->clock_out) {
                    return $a->clock_in->diffInMinutes($a->clock_out);
                }
                return 0;
            });
            $totalHours = round($totalMinutes / 60, 1);

            return [
                'employee'   => $employee,
                'present'    => $present,
                'late'       => $late,
                'absent'     => $absent,
                'leave'      => $leave,
                'sick'       => $sick,
                'total_hours'=> $totalHours,
                'total_days' => $present + $late, // hari hadir (termasuk telat)
            ];
        });

        // Daftar divisi unik untuk filter dropdown
        $departments = Employee::active()->distinct()->pluck('department')->filter()->sort()->values();

        // Ringkasan keseluruhan
        $summary = [
            'total_present'  => $recapData->sum('present'),
            'total_late'     => $recapData->sum('late'),
            'total_absent'   => $recapData->sum('absent'),
            'total_leave'    => $recapData->sum('leave'),
            'total_sick'     => $recapData->sum('sick'),
            'total_hours'    => $recapData->sum('total_hours'),
        ];

        return view('attendances.recap', compact(
            'recapData', 'summary', 'departments',
            'month', 'year', 'department', 'workDays'
        ));
    }

    /**
     * Export rekap absensi ke format PDF
     */
    public function exportRecapPdf(Request $request)
    {
        $month     = $request->input('month', now()->month);
        $year      = $request->input('year', now()->year);
        $department = $request->input('department');

        // Ambil semua karyawan aktif (dengan filter divisi jika ada)
        $employeeQuery = Employee::active()->with([
            'attendances' => function ($q) use ($month, $year) {
                $q->whereMonth('date', $month)->whereYear('date', $year);
            }
        ]);

        if ($department) {
            $employeeQuery->where('department', $department);
        }

        $employees = $employeeQuery->orderBy('name')->get();

        // Hitung hari kerja efektif
        $startDate = Carbon::create($year, $month, 1)->startOfMonth();
        $endDate   = Carbon::create($year, $month, 1)->endOfMonth();
        $workDays  = 0;
        for ($d = $startDate->copy(); $d->lte($endDate); $d->addDay()) {
            if (!$d->isWeekend()) {
                $workDays++;
            }
        }

        // Bangun data rekap
        $recapData = $employees->map(function ($employee) {
            $attendances = $employee->attendances;

            $present  = $attendances->where('status', 'present')->count();
            $late     = $attendances->where('status', 'late')->count();
            $absent   = $attendances->where('status', 'absent')->count();
            $leave    = $attendances->where('status', 'leave')->count();
            $sick     = $attendances->where('status', 'sick')->count();

            $totalMinutes = $attendances->sum(function ($a) {
                if ($a->clock_in && $a->clock_out) {
                    return $a->clock_in->diffInMinutes($a->clock_out);
                }
                return 0;
            });
            $totalHours = round($totalMinutes / 60, 1);

            return [
                'employee'   => $employee,
                'present'    => $present,
                'late'       => $late,
                'absent'     => $absent,
                'leave'      => $leave,
                'sick'       => $sick,
                'total_hours'=> $totalHours,
                'total_days' => $present + $late,
            ];
        });

        // Ringkasan keseluruhan
        $summary = [
            'total_present'  => $recapData->sum('present'),
            'total_late'     => $recapData->sum('late'),
            'total_absent'   => $recapData->sum('absent'),
            'total_leave'    => $recapData->sum('leave'),
            'total_sick'     => $recapData->sum('sick'),
            'total_hours'    => $recapData->sum('total_hours'),
        ];

        $pdf = Pdf::loadView('attendances.recap-pdf', compact(
            'recapData', 'summary', 'month', 'year', 'department', 'workDays'
        ))->setPaper('a4', 'landscape');

        $filename = 'Rekap-Absensi-' . Carbon::create($year, $month, 1)->format('M-Y') . '.pdf';
        return $pdf->download($filename);
    }

    /**
     * Export rekap absensi ke format Excel
     */
    public function exportRecapExcel(Request $request)
    {
        $month     = $request->input('month', now()->month);
        $year      = $request->input('year', now()->year);
        $department = $request->input('department');

        // Ambil semua karyawan aktif (dengan filter divisi jika ada)
        $employeeQuery = Employee::active()->with([
            'attendances' => function ($q) use ($month, $year) {
                $q->whereMonth('date', $month)->whereYear('date', $year);
            }
        ]);

        if ($department) {
            $employeeQuery->where('department', $department);
        }

        $employees = $employeeQuery->orderBy('name')->get();

        // Hitung hari kerja efektif
        $startDate = Carbon::create($year, $month, 1)->startOfMonth();
        $endDate   = Carbon::create($year, $month, 1)->endOfMonth();
        $workDays  = 0;
        for ($d = $startDate->copy(); $d->lte($endDate); $d->addDay()) {
            if (!$d->isWeekend()) {
                $workDays++;
            }
        }

        // Bangun data rekap
        $recapData = $employees->map(function ($employee) {
            $attendances = $employee->attendances;

            $present  = $attendances->where('status', 'present')->count();
            $late     = $attendances->where('status', 'late')->count();
            $absent   = $attendances->where('status', 'absent')->count();
            $leave    = $attendances->where('status', 'leave')->count();
            $sick     = $attendances->where('status', 'sick')->count();

            $totalMinutes = $attendances->sum(function ($a) {
                if ($a->clock_in && $a->clock_out) {
                    return $a->clock_in->diffInMinutes($a->clock_out);
                }
                return 0;
            });
            $totalHours = round($totalMinutes / 60, 1);

            return [
                'employee'   => $employee,
                'present'    => $present,
                'late'       => $late,
                'absent'     => $absent,
                'leave'      => $leave,
                'sick'       => $sick,
                'total_hours'=> $totalHours,
                'total_days' => $present + $late,
            ];
        });

        // Ringkasan keseluruhan
        $summary = [
            'total_present'  => $recapData->sum('present'),
            'total_late'     => $recapData->sum('late'),
            'total_absent'   => $recapData->sum('absent'),
            'total_leave'    => $recapData->sum('leave'),
            'total_sick'     => $recapData->sum('sick'),
            'total_hours'    => $recapData->sum('total_hours'),
        ];

        $filename = 'Rekap-Absensi-' . Carbon::create($year, $month, 1)->format('M-Y') . '.xlsx';
        return Excel::download(new AttendanceRecapExport($recapData, $summary, $month, $year, $workDays, $department), $filename);
    }

    /**
     * Menghitung jarak antara dua koordinat (Haversine Formula).
     */
    private function calculateDistance($lat1, $lon1, $lat2, $lon2): float
    {
        $R = 6371000; // radius bumi dalam meter
        $phi1 = deg2rad($lat1);
        $phi2 = deg2rad($lat2);
        $dphi = deg2rad($lat2 - $lat1);
        $dlambda = deg2rad($lon2 - $lon1);
        $a = sin($dphi/2)**2 + cos($phi1)*cos($phi2)*sin($dlambda/2)**2;
        $c = 2 * atan2(sqrt($a), sqrt(1-$a));
        return $R * $c;
    }
}