@extends('layouts.app')

@section('header')
Detail Lamaran
@endsection

@section('content')
<div class="bg-white shadow sm:rounded-lg">
    <div class="px-4 py-5 sm:p-6">
        <div class="sm:flex sm:items-center sm:justify-between">
            <div>
                <h3 class="text-2xl font-bold text-gray-900">{{ $application->name }}</h3>
                {{-- PERBAIKAN UTAMA: Pakai jobVacancy bukan job --}}
                <p class="mt-1 text-sm text-gray-500">{{ $application->jobVacancy->title ?? 'Posisi Tidak Ditemukan' }}</p>
            </div>
            @if(auth()->user()->isAdmin())
            <div class="mt-4 flex sm:mt-0">
                <a href="{{ route('applications.edit', $application) }}" class="inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50">
                    Ubah
                </a>
                <form action="{{ route('applications.destroy', $application) }}" method="POST" class="ml-3">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('Yakin hapus?')" class="inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-red-700 shadow-sm hover:bg-gray-50">
                        Hapus
                    </button>
                </form>
            </div>
            @endif
        </div>

        <div class="mt-6">
            {{-- Pakai status_badge dari Model --}}
            <span class="inline-flex items-center rounded-full px-3 py-0.5 text-sm font-medium {{ $application->status_badge }}">
                {{ ucfirst($application->status) }}
            </span>
        </div>

        <div class="mt-8 border-t border-gray-200 pt-8">
            <h3 class="text-lg font-medium text-gray-900">Informasi Dasar</h3>
            <dl class="mt-4 grid grid-cols-1 gap-x-4 gap-y-6 sm:grid-cols-2">
                <div>
                    <dt class="text-sm font-medium text-gray-500">Email</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $application->email }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Nomor Telepon</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $application->phone }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Ekspektasi Gaji</dt>
                    <dd class="mt-1 text-sm text-gray-900">Rp {{ $application->formatted_expected_salary }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Tanggal Lamaran</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $application->created_at->format('d F Y') }}</dd>
                </div>
            </dl>
        </div>

        <div class="mt-8 border-t border-gray-200 pt-8">
            <h3 class="text-lg font-medium text-gray-900">Cover Letter</h3>
            <div class="mt-4 whitespace-pre-wrap text-sm text-gray-500">{{ $application->cover_letter }}</div>
        </div>

        <div class="mt-8 border-t border-gray-200 pt-8">
            <h3 class="text-lg font-medium text-gray-900">Dokumen</h3>
            <div class="mt-4">
                <dt class="text-sm font-medium text-gray-500">Resume</dt>
                <dd class="mt-1">
                    @if($application->resume_path)
                    <a href="{{ Storage::url($application->resume_path) }}" target="_blank" class="text-sm font-medium text-indigo-600 hover:text-indigo-500">
                        Download Resume
                    </a>
                    @else
                    <span class="text-sm text-gray-500">Tidak ada resume</span>
                    @endif
                </dd>
            </div>
        </div>

        @if(auth()->user()->isAdmin())
        <div class="mt-8 border-t border-gray-200 pt-8">
            <h3 class="text-lg font-medium text-gray-900">Informasi Interview</h3>
            <dl class="mt-4 grid grid-cols-1 gap-x-4 gap-y-6 sm:grid-cols-2">
                <div>
                    <dt class="text-sm font-medium text-gray-500">Tanggal Interview</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $application->interview_date ? $application->interview_date->format('d F Y H:i') : 'Belum dijadwalkan' }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Interviewer</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $application->interviewer ?: 'Belum ditentukan' }}</dd>
                </div>
            </dl>
        </div>
        @endif
    </div>

    <div class="bg-gray-50 px-4 py-4 sm:px-6">
        <a href="{{ route('applications.index') }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-500">
            &larr; Kembali ke daftar lamaran
        </a>
    </div>
</div>
@endsection