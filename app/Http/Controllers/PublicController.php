<?php

namespace App\Http\Controllers;

use App\Models\JobVacancy;
use App\Models\JobApplication;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    /**
     * Halaman utama dengan daftar lowongan aktif
     */
    public function home()
    {
        $vacancies = JobVacancy::where('status', 'active')
            ->where('end_date', '>=', now())
            ->latest()
            ->take(6)
            ->get();

        return view('welcome', compact('vacancies'));
    }

    /**
     * Form lamaran publik — tidak perlu login
     */
    public function applyForm(JobVacancy $vacancy)
    {
        if ($vacancy->status !== 'active' || $vacancy->end_date < now()) {
            abort(404, 'Lowongan ini sudah tidak tersedia.');
        }

        return view('public.apply', compact('vacancy'));
    }

    /**
     * Simpan lamaran dari publik — tidak perlu login
     */
    public function applyStore(Request $request, JobVacancy $vacancy)
    {
        $validated = $request->validate([
            'name'            => 'required|string|max:255',
            'email'           => 'required|email|max:255',
            'phone'           => 'required|string|max:20',
            'cover_letter'    => 'required|string|min:50',
            'resume'          => 'required|file|mimes:pdf|max:2048',
            'expected_salary' => 'required|numeric|min:0',
        ], [
            'name.required'            => 'Nama lengkap wajib diisi.',
            'email.required'           => 'Alamat email wajib diisi.',
            'email.email'              => 'Format email tidak valid.',
            'phone.required'           => 'Nomor HP wajib diisi.',
            'cover_letter.required'    => 'Surat lamaran wajib diisi.',
            'cover_letter.min'         => 'Surat lamaran terlalu singkat, minimal 50 karakter.',
            'resume.required'          => 'File CV/Resume wajib diunggah.',
            'resume.mimes'             => 'File CV harus berformat PDF.',
            'resume.max'               => 'Ukuran file CV maksimal 2MB.',
            'expected_salary.required' => 'Gaji yang diharapkan wajib diisi.',
        ]);

        // Cek apakah email ini sudah pernah melamar posisi yang sama
        $alreadyApplied = JobApplication::where('job_vacancy_id', $vacancy->id)
            ->where('email', $validated['email'])
            ->exists();

        if ($alreadyApplied) {
            return back()
                ->withInput()
                ->withErrors(['email' => 'Email ini sudah pernah melamar untuk posisi ini.']);
        }

        // Simpan file CV
        $resumePath = $request->file('resume')->store('resumes', 'public');

        // Simpan lamaran — user_id null karena pelamar eksternal
        JobApplication::create([
            'user_id'         => null,
            'job_vacancy_id'  => $vacancy->id,
            'name'            => $validated['name'],
            'email'           => $validated['email'],
            'phone'           => $validated['phone'],
            'cover_letter'    => $validated['cover_letter'],
            'resume_path'     => $resumePath,
            'expected_salary' => $validated['expected_salary'],
            'status'          => 'pending',
        ]);

        return redirect()
            ->route('public.apply', $vacancy)
            ->with('success', 'Lamaran Anda berhasil dikirim! Tim HR kami akan menghubungi Anda segera.');
    }
}
