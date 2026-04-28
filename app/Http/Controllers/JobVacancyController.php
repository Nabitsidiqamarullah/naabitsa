<?php

namespace App\Http\Controllers;

use App\Models\JobVacancy;
use Illuminate\Http\Request;

class JobVacancyController extends Controller
{
    /**
     * Tampilkan daftar lowongan.
     */
    public function index()
    {
        $vacancies = JobVacancy::query()
            ->when(request('search'), function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhere('department', 'like', "%{$search}%")
                        ->orWhere('position', 'like', "%{$search}%");
                });
            })
            ->when(request('department'), function ($query, $department) {
                $query->where('department', $department);
            })
            ->when(request('employment_type'), function ($query, $type) {
                $query->where('employment_type', $type);
            })
            ->when(request('status'), function ($query, $status) {
                // Mapping pencarian jika filter menggunakan format database
                $searchStatus = $status;
                if($status == 'aktif') $searchStatus = 'active';
                if($status == 'tidak_aktif') $searchStatus = 'inactive';
                
                $query->where('status', $searchStatus);
            })
            ->latest()
            ->paginate(10);

        return view('jobs.index', compact('vacancies'));
    }

    /**
     * Form tambah lowongan.
     */
    public function create()
    {
        return view('jobs.form');
    }

    /**
     * Simpan lowongan baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'department' => 'required|string|max:100',
            'position' => 'required|string|max:100',
            'description' => 'required|string',
            'requirements' => 'required|string',
            'quota' => 'required|integer|min:1',
            'salary_min' => 'required|numeric|min:0',
            'salary_max' => 'required|numeric|gt:salary_min',
            'employment_type' => 'required|in:full_time,part_time,contract,internship',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'status' => 'required|in:aktif,tidak_aktif',
        ]);

        // LOGIKA PENERJEMAH: Mengubah input Blade ke format Database (Enum)
        $validated['status'] = ($validated['status'] == 'aktif') ? 'active' : 'inactive';

        JobVacancy::create($validated);

        return redirect()
            ->route('jobs.index')
            ->with('success', 'Lowongan pekerjaan berhasil ditambahkan');
    }

    /**
     * Detail lowongan.
     */
    public function show(JobVacancy $job)
    {
        $job->load('applications');
        return view('jobs.show', compact('job'));
    }

    /**
     * Form edit lowongan.
     */
    public function edit(JobVacancy $job)
    {
        return view('jobs.form', compact('job'));
    }

    /**
     * Update data lowongan.
     */
    public function update(Request $request, JobVacancy $job)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'department' => 'required|string|max:100',
            'position' => 'required|string|max:100',
            'description' => 'required|string',
            'requirements' => 'required|string',
            'quota' => 'required|integer|min:1',
            'salary_min' => 'required|numeric|min:0',
            'salary_max' => 'required|numeric|gt:salary_min',
            'employment_type' => 'required|in:full_time,part_time,contract,internship',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'status' => 'required|in:aktif,tidak_aktif',
        ]);

        // LOGIKA PENERJEMAH: Mengubah input Blade ke format Database (Enum)
        $validated['status'] = ($validated['status'] == 'aktif') ? 'active' : 'inactive';

        $job->update($validated);

        return redirect()
            ->route('jobs.index')
            ->with('success', 'Lowongan pekerjaan berhasil diperbarui');
    }

    /**
     * Hapus lowongan.
     */
    public function destroy(JobVacancy $job)
    {
        $job->delete();

        return redirect()
            ->route('jobs.index')
            ->with('success', 'Lowongan pekerjaan berhasil dihapus');
    }
}