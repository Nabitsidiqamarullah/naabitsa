<?php

namespace App\Http\Controllers;

use App\Models\Leave;
use App\Models\Employee;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class LeaveController extends Controller
{
    public function index(Request $request)
    {
        if (Auth::user()->role === 'employee') {
            return redirect()->route('leaves.mine');
        }

        $query = Leave::with(['employee'])->latest();
        
        if ($request->has('status')) {
            if ($request->status == 'pending') {
                $query->whereIn('status', ['pending', 'tertunda']);
            } elseif ($request->status == 'approved') {
                $query->whereIn('status', ['disetujui', 'approved']);
            } elseif ($request->status == 'rejected') {
                $query->whereIn('status', ['ditolak', 'rejected']);
            }
        }

        $leaves = $query->paginate(10);
        $employees = Employee::all();
        return view('leaves.index', compact('leaves', 'employees'));
    }

    public function create()
    {
        return view('leaves.show');
    }

    public function show(Leave $leave)
    {
        $leave->load(['employee']);

        if (Auth::user()->role === 'employee') {
            $userEmployee = Auth::user()->employee;
            if (!$userEmployee || $leave->employee_id !== $userEmployee->id) {
                abort(403, 'Anda tidak memiliki akses ke data ini.');
            }
        }

        return view('leaves.show', compact('leave'));
    }

    // Fungsi penting agar Menu Karyawan tidak error
    public function myLeaves(Request $request)
    {
        $employee = Auth::user()->employee;
        if (!$employee) {
            return redirect()->route('dashboard')->with('error', 'Data karyawan Anda belum terdaftar.');
        }
        
        $query = Leave::where('employee_id', $employee->id)->latest();
        
        if ($request->has('status')) {
            if ($request->status == 'pending') {
                $query->whereIn('status', ['pending', 'tertunda']);
            } elseif ($request->status == 'approved') {
                $query->whereIn('status', ['disetujui', 'approved']);
            } elseif ($request->status == 'rejected') {
                $query->whereIn('status', ['ditolak', 'rejected']);
            }
        }
        
        $leaves = $query->get();
        return view('leaves.mine', compact('leaves', 'employee'));
    }

    public function store(Request $request)
    {
        $employee = Auth::user()->employee;
        if (!$employee) {
            return back()->with('error', 'Profil karyawan tidak ditemukan.');
        }

        $request->validate([
            'type' => 'required', 
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'required|string',
            'attachment' => 'nullable|file|mimes:pdf,jpeg,png,jpg|max:2048',
            'delegate_to' => 'nullable|string',
            'delegate_task' => 'nullable|string',
        ]);

        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('leave-attachments', 'public');
        }

        $start = Carbon::parse($request->start_date);
        $end = Carbon::parse($request->end_date);
        $duration = $start->diffInDays($end) + 1;

        if ($request->type === 'annual') {
            $remainingQuota = $employee->remaining_leave_quota;
            if ($duration > $remainingQuota) {
                return back()->withInput()->with('error', "Pengajuan gagal. Sisa kuota cuti tahunan Anda: {$remainingQuota} hari, namun Anda mengajukan {$duration} hari.");
            }
        }

        Leave::create([
            'employee_id' => $employee->id,
            'type' => $request->type,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'duration' => $duration,
            'reason' => $request->reason,
            'status' => 'pending', 
            'attachment' => $attachmentPath,
            'delegate_to' => $request->delegate_to,
            'delegate_task' => $request->delegate_task,
        ]);

        if (Auth::user()->role === 'employee') {
            return redirect()->route('leaves.mine')->with('success', 'Cuti berhasil diajukan!');
        }
        
        return redirect()->route('leaves.index')->with('success', 'Cuti berhasil diajukan!');
    }

    public function approve(Leave $leave)
    {
        $leave->update(['status' => 'approved', 'approved_by' => Auth::id()]);
        return back()->with('success', 'Cuti berhasil disetujui.');
    }

    public function reject(Request $request, Leave $leave)
    {
        $leave->update([
            'status' => 'rejected',
            'rejection_reason' => $request->rejection_reason
        ]);
        return back()->with('success', 'Cuti telah ditolak.');
    }
}