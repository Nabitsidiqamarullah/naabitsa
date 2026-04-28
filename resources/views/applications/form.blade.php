@extends('layouts.app')

@section('header')
    {{ isset($application) ? 'Ubah Lamaran' : 'Tambah Lamaran Baru' }}
@endsection

@section('content')
<div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
    <div class="bg-white shadow overflow-hidden sm:rounded-lg">
        <form action="{{ isset($application) ? route('applications.update', $application) : route('applications.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @if(isset($application))
                @method('PUT')
            @endif

            <div class="px-4 py-5 sm:p-6">
                <div class="border-b border-gray-200 pb-6">
                    <h3 class="text-lg font-medium text-gray-900">Detail Lowongan</h3>
                    <p class="text-sm text-gray-500">Pilih posisi yang ingin dilamar.</p>
                    <div class="mt-4">
                        <select id="job_vacancy_id" name="job_vacancy_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" {{ isset($application) && !auth()->user()->isAdmin() ? 'disabled' : '' }}>
                            <option value="">-- Pilih Lowongan Tersedia --</option>
                            @foreach($jobs as $job)
                            <option value="{{ $job->id }}" {{ old('job_vacancy_id', $application->job_vacancy_id ?? request('job')) == $job->id ? 'selected' : '' }}>
                                {{ $job->title }} - {{ $job->department }}
                            </option>
                            @endforeach
                        </select>
                        @error('job_vacancy_id')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="mt-6 border-b border-gray-200 pb-6">
                    <h3 class="text-lg font-medium text-gray-900">Informasi Pelamar</h3>
                    <div class="mt-4 grid grid-cols-1 gap-y-6 sm:grid-cols-2 sm:gap-x-4">
                        <div class="sm:col-span-2">
                            <label for="name" class="block text-sm font-medium text-gray-700">Nama Lengkap</label>
                            <input type="text" name="name" id="name" 
                                value="{{ old('name', $application->name ?? auth()->user()->name) }}" 
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                            @error('name') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700">Email Aktif</label>
                            <input type="email" name="email" id="email" 
                                value="{{ old('email', $application->email ?? auth()->user()->email) }}" 
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                            @error('email') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="phone" class="block text-sm font-medium text-gray-700">Nomor WhatsApp/Telepon</label>
                            <input type="tel" name="phone" id="phone" placeholder="Contoh: 08123456789"
                                value="{{ old('phone', $application->phone ?? '') }}" 
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                            @error('phone') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div class="sm:col-span-2">
                            <label for="cover_letter" class="block text-sm font-medium text-gray-700">Mengapa kami harus merekrut Anda? (Cover Letter)</label>
                            <textarea id="cover_letter" name="cover_letter" rows="4" 
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">{{ old('cover_letter', $application->cover_letter ?? '') }}</textarea>
                            @error('cover_letter') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="expected_salary" class="block text-sm font-medium text-gray-700">Ekspektasi Gaji Bulanan</label>
                            <div class="mt-1 relative rounded-md shadow-sm">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <span class="text-gray-500 sm:text-sm">Rp</span>
                                </div>
                                <input type="number" name="expected_salary" id="expected_salary" 
                                    value="{{ old('expected_salary', $application->expected_salary ?? '') }}" 
                                    class="block w-full pl-10 rounded-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" placeholder="0">
                            </div>
                            @error('expected_salary') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>

                <div class="mt-6 {{ auth()->user()->isAdmin() ? 'border-b border-gray-200 pb-6' : '' }}">
                    <h3 class="text-lg font-medium text-gray-900">Dokumen Pendukung</h3>
                    <div class="mt-4 grid grid-cols-1 gap-y-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">CV / Resume (PDF, Max 2MB)</label>
                            <input type="file" name="resume" id="resume" accept=".pdf" 
                                class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                            @if(isset($application) && $application->resume_path)
                                <p class="mt-1 text-xs text-indigo-600">Terunggah: <a href="{{ Storage::url($application->resume_path) }}" target="_blank" class="underline italic">Lihat Resume</a></p>
                            @endif
                            @error('resume') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Sertifikat/Portofolio Lainnya (Opsional)</label>
                            <input type="file" name="additional_documents[]" id="additional_documents" multiple accept=".pdf,.jpg,.png" 
                                class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                            @error('additional_documents.*') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>

                @if(auth()->user()->isAdmin() || auth()->user()->isSuperAdmin())
                <div class="mt-6 bg-yellow-50 p-4 rounded-md border border-yellow-200">
                    <h3 class="text-lg font-medium text-yellow-800">Panel Review HRD</h3>
                    <div class="mt-4 grid grid-cols-1 gap-y-6 sm:grid-cols-2 sm:gap-x-4">
                        <div>
                            <label for="status" class="block text-sm font-medium text-gray-700">Status Seleksi</label>
                            <select id="status" name="status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                @foreach(['pending' => 'Tertunda', 'applied' => 'Melamar', 'screening' => 'Screening', 'shortlisted' => 'Shortlisted', 'interviewed' => 'Interview', 'accepted' => 'Diterima', 'rejected' => 'Ditolak'] as $value => $label)
                                    <option value="{{ $value }}" {{ old('status', $application->status ?? 'pending') == $value ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="interview_date" class="block text-sm font-medium text-gray-700">Jadwal Interview</label>
                            <input type="datetime-local" name="interview_date" id="interview_date" 
                                value="{{ old('interview_date', (isset($application) && $application->interview_date) ? $application->interview_date->format('Y-m-d\TH:i') : '') }}" 
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                        </div>

                        <div class="sm:col-span-2">
                            <label for="notes" class="block text-sm font-medium text-gray-700">Catatan Internal (Tidak terlihat oleh pelamar)</label>
                            <textarea id="notes" name="notes" rows="3" 
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" 
                                placeholder="Tuliskan feedback interview atau alasan penolakan/penerimaan...">{{ old('notes', $application->notes ?? '') }}</textarea>
                        </div>
                    </div>
                </div>
                @endif
            </div>

            <div class="bg-gray-50 px-4 py-3 text-right sm:px-6 flex justify-end gap-3">
                <a href="{{ route('applications.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                    Batal
                </a>
                <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700">
                    {{ isset($application) ? 'Perbarui Lamaran' : 'Kirim Lamaran Sekarang' }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection