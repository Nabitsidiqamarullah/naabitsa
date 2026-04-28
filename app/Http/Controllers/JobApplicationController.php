<?php

namespace App\Http\Controllers;

use App\Models\JobApplication;
use App\Models\JobVacancy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class JobApplicationController extends Controller
{
    /**
     * Tampilan Daftar Lamaran
     */
    public function index(Request $request)
    {
        $query = JobApplication::with('jobVacancy');

        if (!auth()->user()->isAdmin()) {
            $query->where('user_id', auth()->id());
        }

        $query->when($request->search, function ($q, $search) {
            $q->where(function ($inner) use ($search) {
                $inner->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
            });
        })
        ->when($request->status, function ($q, $status) {
            $q->where('status', $status);
        });

        $applications = $query->latest()->paginate(10);
        
        // Menggunakan 'active' sesuai database kamu
        $vacancies = JobVacancy::where('status', 'active')->get();

        return view('applications.index', compact('applications', 'vacancies'));
    }

    /**
     * Form Tambah Lamaran
     */
    public function create(Request $request)
    {
        $jobs = JobVacancy::where('status', 'active')
            ->where('end_date', '>=', now())
            ->get();

        $selectedJobId = $request->query('job');

        return view('applications.form', compact('jobs', 'selectedJobId'));
    }

    /**
     * Simpan Lamaran Baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'job_vacancy_id' => 'required|exists:job_vacancies,id',
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'cover_letter' => 'required|string',
            'resume' => 'required|file|mimes:pdf|max:2048',
            'expected_salary' => 'required|numeric|min:0',
        ]);

        $resumePath = $request->file('resume')->store('resumes', 'public');

        JobApplication::create([
            'user_id' => auth()->id(), 
            'job_vacancy_id' => $validated['job_vacancy_id'],
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'cover_letter' => $validated['cover_letter'],
            'resume_path' => $resumePath,
            'expected_salary' => $validated['expected_salary'],
            'status' => 'pending', 
        ]);

        return redirect()->route('applications.index')->with('success', 'Lamaran Anda berhasil dikirim!');
    }

    /**
     * INI YANG TADI HILANG: Menampilkan Detail Lamaran
     */
    public function show(JobApplication $application)
    {
        // Proteksi: Hanya admin atau pemilik lamaran yang bisa lihat
        if (!auth()->user()->isAdmin() && $application->user_id !== auth()->id()) {
            abort(403);
        }

        // Load relasi lowongan agar detailnya muncul
        $application->load('jobVacancy');

        return view('applications.show', compact('application'));
    }

    /**
     * Form Edit Lamaran
     */
    public function edit(JobApplication $application)
    {
        if (!auth()->user()->isAdmin() && $application->user_id !== auth()->id()) {
            abort(403);
        }

        $jobs = JobVacancy::where('status', 'active')->get();
        return view('applications.form', compact('application', 'jobs'));
    }

    /**
     * Update Lamaran
     */
    public function update(Request $request, JobApplication $application)
    {
        if (!auth()->user()->isAdmin() && $application->user_id !== auth()->id()) {
            abort(403);
        }

        $input = $request->all();
        
        if (!auth()->user()->isAdmin()) {
            unset($input['status'], $input['notes'], $input['interview_date']);
        }

        $application->update($input);

        return redirect()->route('applications.index')->with('success', 'Data berhasil diperbarui');
    }

    /**
     * Hapus Lamaran
     */
    public function destroy(JobApplication $application)
    {
        if (!auth()->user()->isAdmin()) {
            abort(403);
        }

        if ($application->resume_path) {
            Storage::disk('public')->delete($application->resume_path);
        }
        
        $application->delete();

        return redirect()->route('applications.index')->with('success', 'Lamaran berhasil dihapus');
    }
}