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
                    <div class="flex justify-between items-center border-b border-yellow-200 pb-3 mb-4">
                        <h3 class="text-lg font-medium text-yellow-800">Panel Review HRD</h3>
                        <button type="button" onclick="openWhatsApp()" class="inline-flex items-center px-3 py-1.5 border border-transparent text-xs font-medium rounded-full shadow-sm text-white bg-green-500 hover:bg-green-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                            <svg class="mr-1.5 h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86s.274.072.376-.043c.101-.116.433-.506.549-.68.116-.173.231-.145.39-.087s1.011.477 1.184.564.289.13.332.202c.045.072.045.419-.1.824zm-3.423-14.416c-6.627 0-12 5.373-12 12s5.373 12 12 12 12-5.373 12-12-5.373-12-12-12zm.029 18.88c-1.161 0-2.305-.292-3.318-.844l-3.677.964.984-3.595c-.607-1.052-.927-2.246-.926-3.468.001-5.824 4.74-10.563 10.573-10.563 2.823.001 5.474 1.1 7.466 3.092 1.993 1.992 3.093 4.643 3.092 7.466-.001 5.823-4.74 10.563-10.573 10.563z"/></svg>
                            Hubungi via WhatsApp
                        </button>
                    </div>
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

                        <div class="sm:col-span-2">
                            <label for="wa_message_preview" class="block text-sm font-medium text-gray-700 flex justify-between">
                                <span>Preview Pesan WhatsApp (Bisa diedit sebelum kirim)</span>
                                <span class="text-xs text-indigo-600 font-normal">Otomatis berubah sesuai Status & Jadwal</span>
                            </label>
                            <textarea id="wa_message_preview" rows="8" 
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm bg-gray-50"></textarea>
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

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Generate initial message on load
    generateWaMessage();

    // Listen to changes to update the preview automatically
    document.getElementById('status').addEventListener('change', generateWaMessage);
    document.getElementById('interview_date').addEventListener('change', generateWaMessage);
    document.getElementById('name').addEventListener('input', generateWaMessage);
});

function generateWaMessage() {
    let name = document.getElementById('name').value || '[Nama Pelamar]';
    let statusDropdown = document.getElementById('status');
    let statusText = statusDropdown.options[statusDropdown.selectedIndex].text;
    let interviewDate = document.getElementById('interview_date').value;
    
    let companyName = "{{ config('app.name', 'Perusahaan Kami') }}";
    let message = "";

    if (statusDropdown.value === 'rejected') {
        message = `Halo Kak ${name},\n\nTerima kasih telah mengikuti proses rekrutmen di ${companyName}.\n\nSetelah melalui proses seleksi, saat ini kami belum dapat melanjutkan Kakak ke tahap berikutnya.\nKami sangat mengapresiasi waktu dan ketertarikan Kakak untuk bergabung bersama kami.\n\nSemoga sukses untuk perjalanan karier Kakak ke depannya 🙏`;
    } else {
        message = `Halo Kak ${name},\n\nTerima kasih telah mengikuti proses rekrutmen di ${companyName}.\n\nKami ingin menginformasikan bahwa Kakak telah lolos ke tahap selanjutnya, yaitu ${statusText.toLowerCase()}`;
        
        if (interviewDate) {
            let dateObj = new Date(interviewDate);
            const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
            const months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
            
            let dayName = days[dateObj.getDay()];
            let dateNum = dateObj.getDate();
            let monthName = months[dateObj.getMonth()];
            let year = dateObj.getFullYear();
            let hours = String(dateObj.getHours()).padStart(2, '0');
            let minutes = String(dateObj.getMinutes()).padStart(2, '0');
            
            message += `\n\n📅 Hari/Tanggal: ${dayName}, ${dateNum} ${monthName} ${year}`;
            message += `\n🕒 Waktu: ${hours}:${minutes} WIB`;
            message += `\n📍 Lokasi: Jl Tundagan No. 87A Linggajaya, Kec. Mangkubumi, Kab. Tasikmalaya, Jawa Barat, 46181`;
        }
        
        message += `\n\nMohon konfirmasi kehadiran Kakak.\n\nTerima kasih 🙏`;
    }

    document.getElementById('wa_message_preview').value = message;
}

function openWhatsApp() {
    let phone = document.getElementById('phone').value;
    
    if (!phone) {
        alert("Nomor WhatsApp/Telepon pelamar belum diisi!");
        return;
    }

    // Format phone to start with 62
    phone = phone.replace(/\D/g, '');
    if (phone.startsWith('0')) {
        phone = '62' + phone.substring(1);
    }

    // Get the message directly from the textarea (so edits are preserved)
    let message = document.getElementById('wa_message_preview').value;

    let waUrl = `https://wa.me/${phone}?text=${encodeURIComponent(message)}`;
    window.open(waUrl, '_blank');
}
</script>
@endsection