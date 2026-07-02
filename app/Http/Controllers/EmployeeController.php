<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Department;
use App\Models\Position;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $query = Employee::query();

        $query->when($request->search, function ($q, $search) {
            $q->where(function ($inner) use ($search) {
                $inner->where('name', 'like', "%{$search}%")
                      ->orWhere('employee_id', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
            });
        });

        $query->when($request->department, function ($q, $department) {
            $q->where('department', $department);
        });

        $query->when($request->status, function ($q, $status) {
            $q->where('status', $status);
        });

        $employees = $query->latest()->paginate(10);
        $departments = Employee::whereNotNull('department')->where('department', '!=', '')->distinct()->pluck('department');

        $expiringContractsCount = Employee::where('status', 'aktif')
            ->whereNotNull('contract_end_date')
            ->where('contract_end_date', '<=', now()->addDays(30))
            ->where('contract_end_date', '>=', now()->startOfDay())
            ->count();
            
        $expiredContractsCount = Employee::where('status', 'aktif')
            ->whereNotNull('contract_end_date')
            ->where('contract_end_date', '<', now()->startOfDay())
            ->count();

        // Ambil data statistik divisi untuk ditampilkan di atas tabel
        $departmentStats = Employee::select('department', 
            \Illuminate\Support\Facades\DB::raw('count(*) as total_employees'),
            \Illuminate\Support\Facades\DB::raw('SUM(CASE WHEN status = "aktif" THEN 1 ELSE 0 END) as active_employees')
        )
        ->whereNotNull('department')
        ->where('department', '!=', '')
        ->groupBy('department')
        ->orderBy('department')
        ->get();

        return view('employees.index', compact('employees', 'departments', 'expiringContractsCount', 'expiredContractsCount', 'departmentStats'));
    }

    public function myProfile()
    {
        $employee = auth()->user()->employee;
        if (!$employee) {
            return redirect()->route('dashboard')->with('error', 'Profil karyawan belum diatur oleh Admin.');
        }
        return view('employees.show', compact('employee'));
    }

    public function create()
    {
        $departments = Department::all();
        $positions = Position::all();
        return view('employees.form', compact('departments', 'positions'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'employee_id'   => 'required|unique:employees,employee_id',
            'name'          => 'required|string|max:255',
            'email'         => 'required|email|unique:employees,email',
            'password'      => 'nullable|string|min:8|confirmed',
            'role'          => 'required|in:admin,employee',
            'phone'         => 'nullable',
            'address'       => 'nullable',
            'birth_date'    => 'required|date',
            'join_date'     => 'required|date',
            'gender'        => 'required|in:male,female',
            'department'    => 'required',
            'position'      => 'required',
            'base_salary'   => 'required|numeric|min:0',
            'status'        => 'required|in:aktif,masa_percobaan,dihentikan',
            'employment_status' => 'nullable|in:pkwt,pkwtt,magang,freelance',
            'contract_end_date' => 'nullable|date',
            'ktp_document'  => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'ijazah_document' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'bank_name'     => 'nullable',
            'bank_account'  => 'nullable',
            'npwp'          => 'nullable',
            'bpjs_tk'       => 'nullable',
            'bpjs_kes'      => 'nullable',
            'blood_type'    => 'nullable|string|max:5',
            'parents_name'  => 'nullable|string|max:255',
            'marital_status'=> 'nullable|string|in:lajang,menikah,cerai',
            'leave_quota'   => 'nullable|integer|min:0',
        ]);

        // Cek apakah user dengan email tersebut sudah ada
        $user = User::where('email', $validated['email'])->first();
        
        if (!$user) {
            // Jika user baru, password wajib diisi
            if (empty($validated['password'])) {
                return back()->withInput()->withErrors(['password' => 'Kata sandi wajib diisi untuk karyawan/pengguna baru.']);
            }
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => $validated['role'],
            ]);
        } else {
            // Jika user sudah ada, pastikan belum terhubung ke karyawan lain
            if (Employee::where('user_id', $user->id)->exists()) {
                return back()->withInput()->withErrors(['email' => 'Email ini sudah terhubung dengan data karyawan lain.']);
            }
            // Jika password diisi, update passwordnya
            if (!empty($validated['password'])) {
                $user->update(['password' => Hash::make($validated['password'])]);
            }
            $user->update(['role' => $validated['role']]);
        }

        // Create employee with user_id
        $validated['user_id'] = $user->id;
        $employee = Employee::create($validated);

        if ($request->hasFile('ktp_document')) {
            $employee->addMediaFromRequest('ktp_document')->toMediaCollection('ktp');
        }
        if ($request->hasFile('ijazah_document')) {
            $employee->addMediaFromRequest('ijazah_document')->toMediaCollection('ijazah');
        }

        return redirect()->route('employees.index')->with('success', 'Data karyawan berhasil ditambahkan');
    }

    public function show(Employee $employee)
    {
        return view('employees.show', compact('employee'));
    }

    public function edit(Employee $employee)
    {
        $departments = Department::all();
        $positions = Position::all();
        return view('employees.form', compact('employee', 'departments', 'positions'));
    }

    public function update(Request $request, Employee $employee)
    {
        $validated = $request->validate([
            'employee_id'   => 'required|unique:employees,employee_id,' . $employee->id,
            'name'          => 'required|string|max:255',
            'email'         => 'required|email|unique:employees,email,' . $employee->id . '|unique:users,email,' . $employee->user_id,
            'password'      => 'nullable|string|min:8|confirmed',
            'role'          => 'required|in:admin,employee',
            'phone'         => 'nullable',
            'address'       => 'nullable',
            'birth_date'    => 'required|date',
            'join_date'     => 'required|date',
            'gender'        => 'required|in:male,female',
            'department'    => 'required',
            'position'      => 'required',
            'base_salary'   => 'required|numeric|min:0',
            'status'        => 'required|in:aktif,masa_percobaan,dihentikan',
            'employment_status' => 'nullable|in:pkwt,pkwtt,magang,freelance',
            'contract_end_date' => 'nullable|date',
            'ktp_document'  => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'ijazah_document' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'bank_name'     => 'nullable',
            'bank_account'  => 'nullable',
            'npwp'          => 'nullable',
            'bpjs_tk'       => 'nullable',
            'bpjs_kes'      => 'nullable',
            'blood_type'    => 'nullable|string|max:5',
            'parents_name'  => 'nullable|string|max:255',
            'marital_status'=> 'nullable|string|in:lajang,menikah,cerai',
            'leave_quota'   => 'nullable|integer|min:0',
        ]);

        // Update user if email or name changed
        if ($employee->user) {
            $userData = [];
            if ($validated['email'] !== $employee->user->email) {
                $userData['email'] = $validated['email'];
            }
            if ($validated['name'] !== $employee->user->name) {
                $userData['name'] = $validated['name'];
            }
            if (!empty($validated['password'])) {
                $userData['password'] = Hash::make($validated['password']);
            }
            if ($validated['role'] !== $employee->user->role) {
                $userData['role'] = $validated['role'];
            }
            if (!empty($userData)) {
                $employee->user->update($userData);
            }
        }

        $employee->update($validated);

        if ($request->hasFile('ktp_document')) {
            $employee->addMediaFromRequest('ktp_document')->toMediaCollection('ktp');
        }
        if ($request->hasFile('ijazah_document')) {
            $employee->addMediaFromRequest('ijazah_document')->toMediaCollection('ijazah');
        }

        return redirect()->route('employees.index')->with('success', 'Data karyawan berhasil diperbarui');
    }

    public function destroy(Employee $employee)
    {
        $employee->delete();
        return redirect()->route('employees.index')->with('success', 'Data karyawan berhasil dihapus');
    }
}