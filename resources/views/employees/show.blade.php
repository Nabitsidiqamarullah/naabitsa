@extends('layouts.app')

@section('header')
Detail Karyawan
@endsection

@section('content')
<div class="bg-white shadow sm:rounded-lg" x-data="{ activeTab: 'personal' }">
    <!-- Header -->
    <div class="px-4 py-5 sm:px-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-center">
                <div class="h-16 w-16 flex-shrink-0">
                    <span class="inline-flex h-16 w-16 items-center justify-center rounded-full bg-gray-500">
                        <span class="text-xl font-medium leading-none text-white">{{ substr($employee->name, 0, 1) }}</span>
                    </span>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-medium leading-6 text-gray-900">{{ $employee->name }}</h3>
                    <p class="mt-1 max-w-2xl text-sm text-gray-500">{{ $employee->position }} - {{ $employee->department }}</p>
                </div>
            </div>
            @if(auth()->user()->role === 'admin' || auth()->user()->role === 'super_admin')
            <div class="flex space-x-3">
                <a href="{{ route('employees.edit', $employee) }}" class="inline-flex items-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">
                    <svg class="-ml-0.5 mr-1.5 h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                    Ubah
                </a>
                <form action="{{ route('employees.destroy', $employee) }}" method="POST" class="inline-block">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="inline-flex items-center rounded-md bg-red-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-600" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                        <svg class="-ml-0.5 mr-1.5 h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                        Hapus
                    </button>
                </form>
            </div>
            @endif
        </div>
    </div>

    <!-- Tabs -->
    <div class="border-b border-gray-200 overflow-x-auto">
        <nav class="-mb-px flex space-x-8 px-4 sm:px-6 min-w-max" aria-label="Tabs">
            <button type="button" class="border-indigo-500 text-indigo-600 whitespace-nowrap border-b-2 py-4 px-1 text-sm font-medium" x-on:click="activeTab = 'personal'" x-bind:class="{ 'border-indigo-500 text-indigo-600': activeTab === 'personal', 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700': activeTab !== 'personal' }">Data Pribadi</button>
            <button type="button" class="border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 whitespace-nowrap border-b-2 py-4 px-1 text-sm font-medium" x-on:click="activeTab = 'employment'" x-bind:class="{ 'border-indigo-500 text-indigo-600': activeTab === 'employment', 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700': activeTab !== 'employment' }">Data Kepegawaian</button>

            <button type="button" class="border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 whitespace-nowrap border-b-2 py-4 px-1 text-sm font-medium" x-on:click="activeTab = 'documents'" x-bind:class="{ 'border-indigo-500 text-indigo-600': activeTab === 'documents', 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700': activeTab !== 'documents' }">Dokumen Digital</button>
            <button type="button" class="border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 whitespace-nowrap border-b-2 py-4 px-1 text-sm font-medium" x-on:click="activeTab = 'history'" x-bind:class="{ 'border-indigo-500 text-indigo-600': activeTab === 'history', 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700': activeTab !== 'history' }">Riwayat</button>
        </nav>
    </div>

    <!-- Tab Panels -->
    <div class="px-6 py-6">
        <!-- Personal Information -->
        <div x-show="activeTab === 'personal'">
            <dl class="grid grid-cols-1 gap-x-4 gap-y-8 sm:grid-cols-2">
                <div class="sm:col-span-1">
                    <dt class="text-sm font-medium text-gray-500">ID Karyawan</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $employee->employee_id }}</dd>
                </div>
                <div class="sm:col-span-1">
                    <dt class="text-sm font-medium text-gray-500">Nama Lengkap</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $employee->name }}</dd>
                </div>
                <div class="sm:col-span-1">
                    <dt class="text-sm font-medium text-gray-500">Email</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $employee->email }}</dd>
                </div>
                <div class="sm:col-span-1">
                    <dt class="text-sm font-medium text-gray-500">Nomor Telepon</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $employee->phone }}</dd>
                </div>
                <div class="sm:col-span-2">
                    <dt class="text-sm font-medium text-gray-500">Alamat</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $employee->address }}</dd>
                </div>
                <div class="sm:col-span-1">
                    <dt class="text-sm font-medium text-gray-500">Tanggal Lahir</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $employee->birth_date->format('d F Y') }}</dd>
                </div>
                <div class="sm:col-span-1">
                    <dt class="text-sm font-medium text-gray-500">Umur</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $employee->age }} Tahun</dd>
                </div>
                <div class="sm:col-span-1">
                    <dt class="text-sm font-medium text-gray-500">Jenis Kelamin</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $employee->gender === 'male' ? 'Laki-laki' : 'Perempuan' }}</dd>
                </div>
                <div class="sm:col-span-1">
                    <dt class="text-sm font-medium text-gray-500">Golongan Darah</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $employee->blood_type ?? '-' }}</dd>
                </div>
                <div class="sm:col-span-1">
                    <dt class="text-sm font-medium text-gray-500">Status Pernikahan</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $employee->marital_status ? ucfirst($employee->marital_status) : '-' }}</dd>
                </div>
                <div class="sm:col-span-1">
                    <dt class="text-sm font-medium text-gray-500">Nama Orang Tua</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $employee->parents_name ?? '-' }}</dd>
                </div>
            </dl>
        </div>

        <!-- Employment Information -->
        <div x-show="activeTab === 'employment'" x-cloak>
            <dl class="grid grid-cols-1 gap-x-4 gap-y-8 sm:grid-cols-2">
                <div class="sm:col-span-1">
                    <dt class="text-sm font-medium text-gray-500">Departemen</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $employee->department }}</dd>
                </div>
                <div class="sm:col-span-1">
                    <dt class="text-sm font-medium text-gray-500">Jabatan</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $employee->position }}</dd>
                </div>
                <div class="sm:col-span-1">
                    <dt class="text-sm font-medium text-gray-500">Tanggal Bergabung</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $employee->join_date->format('d F Y') }}</dd>
                </div>
                <div class="sm:col-span-1">
                    <dt class="text-sm font-medium text-gray-500">Status</dt>
                    <dd class="mt-1 text-sm text-gray-900">
                        <span class="inline-flex rounded-full px-2 text-xs font-semibold leading-5 {{ $employee->status === 'aktif' ? 'bg-green-100 text-green-800' : ($employee->status === 'masa_percobaan' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                            {{ ucfirst($employee->status) }}
                        </span>
                    </dd>
                </div>
                <div class="sm:col-span-1">
                    <dt class="text-sm font-medium text-gray-500">Status Pekerjaan</dt>
                    <dd class="mt-1 text-sm text-gray-900">
                        {{ $employee->employment_status ? strtoupper($employee->employment_status) : '-' }}
                    </dd>
                </div>
                <div class="sm:col-span-1">
                    <dt class="text-sm font-medium text-gray-500">Kuota Cuti Tahunan</dt>
                    <dd class="mt-1 text-sm text-gray-900">
                        {{ $employee->available_leave_quota }} Hari
                        @if(is_null($employee->leave_quota))
                            <span class="text-xs text-gray-400 ml-1">(Default Perusahaan)</span>
                        @else
                            <span class="text-xs text-blue-500 ml-1">(Khusus)</span>
                        @endif
                    </dd>
                </div>
                <div class="sm:col-span-1">
                    <dt class="text-sm font-medium text-gray-500">Tanggal Berakhir Kontrak</dt>
                    <dd class="mt-1 text-sm text-gray-900">
                        @if($employee->contract_end_date)
                            {{ $employee->contract_end_date->format('d F Y') }}
                            @php
                                $daysRemaining = now()->startOfDay()->diffInDays($employee->contract_end_date, false);
                            @endphp
                            @if($daysRemaining > 0 && $daysRemaining <= 30)
                                <span class="ml-2 inline-flex items-center rounded-full bg-yellow-100 px-2.5 py-0.5 text-xs font-medium text-yellow-800">
                                    Sisa {{ $daysRemaining }} hari
                                </span>
                            @elseif($daysRemaining <= 0)
                                <span class="ml-2 inline-flex items-center rounded-full bg-red-100 px-2.5 py-0.5 text-xs font-medium text-red-800">
                                    Berakhir
                                </span>
                            @endif
                        @else
                            -
                        @endif
                    </dd>
                </div>
            </dl>
        </div>



        <!-- Documents -->
        <div x-show="activeTab === 'documents'" x-cloak>
            <div class="space-y-6">
                <div>
                    <h4 class="text-base font-medium text-gray-900">Dokumen Karyawan</h4>
                    <p class="mt-1 text-sm text-gray-500">Kumpulan berkas digital KTP dan Ijazah.</p>
                </div>
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <!-- KTP -->
                    <div class="relative flex items-center space-x-3 rounded-lg border border-gray-300 bg-white px-6 py-5 shadow-sm focus-within:ring-2 focus-within:ring-indigo-500 focus-within:ring-offset-2 hover:border-gray-400">
                        <div class="flex-shrink-0">
                            <svg class="h-10 w-10 text-gray-400" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M4 4a2 2 0 00-2 2v12a2 2 0 002 2h16a2 2 0 002-2V6a2 2 0 00-2-2H4zm2 4h12v8H6V8z"></path>
                            </svg>
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-medium text-gray-900">KTP Karyawan</p>
                            <p class="truncate text-sm text-gray-500">
                                @if($employee->hasMedia('ktp'))
                                    <a href="{{ $employee->getFirstMediaUrl('ktp') }}" target="_blank" class="text-indigo-600 hover:text-indigo-900">Lihat/Unduh Dokumen</a>
                                @else
                                    <span class="text-red-500">Belum diunggah</span>
                                @endif
                            </p>
                        </div>
                    </div>

                    <!-- Ijazah -->
                    <div class="relative flex items-center space-x-3 rounded-lg border border-gray-300 bg-white px-6 py-5 shadow-sm focus-within:ring-2 focus-within:ring-indigo-500 focus-within:ring-offset-2 hover:border-gray-400">
                        <div class="flex-shrink-0">
                            <svg class="h-10 w-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                            </svg>
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-medium text-gray-900">Ijazah Terakhir</p>
                            <p class="truncate text-sm text-gray-500">
                                @if($employee->hasMedia('ijazah'))
                                    <a href="{{ $employee->getFirstMediaUrl('ijazah') }}" target="_blank" class="text-indigo-600 hover:text-indigo-900">Lihat/Unduh Dokumen</a>
                                @else
                                    <span class="text-red-500">Belum diunggah</span>
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>



        <!-- History -->
        <div x-show="activeTab === 'history'" x-cloak>
            <div class="space-y-6">
                <!-- Absensi History -->
                <div>
                    <h4 class="text-base font-medium text-gray-900">Riwayat Kehadiran</h4>
                    <div class="mt-4 flow-root">
                        <div class="-mx-4 -my-2 overflow-x-auto sm:-mx-6 lg:-mx-8">
                            <div class="inline-block min-w-full py-2 align-middle sm:px-6 lg:px-8">
                                <table class="min-w-full divide-y divide-gray-300">
                                    <thead>
                                        <tr>
                                            <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-0">Tanggal</th>
                                            <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Status</th>
                                            <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Clock In</th>
                                            <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Clock Out</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-200">
                                        @foreach($employee->attendances()->latest()->take(5)->get() as $attendance)
                                        <tr>
                                            <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm text-gray-900 sm:pl-0">{{ $attendance->date->format('d F Y') }}</td>
                                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                                <span class="inline-flex rounded-full px-2 text-xs font-semibold leading-5 {{ $attendance->status === 'present' ? 'bg-green-100 text-green-800' : ($attendance->status === 'late' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                                    {{ ucfirst($attendance->status) }}
                                                </span>
                                            </td>
                                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">{{ $attendance->clock_in->format('H:i') }}</td>
                                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">{{ $attendance->clock_out ? $attendance->clock_out->format('H:i') : '-' }}</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>



                <!-- Cuti History -->
                <div>
                    <h4 class="text-base font-medium text-gray-900">Riwayat Cuti</h4>
                    <div class="mt-4 flow-root">
                        <div class="-mx-4 -my-2 overflow-x-auto sm:-mx-6 lg:-mx-8">
                            <div class="inline-block min-w-full py-2 align-middle sm:px-6 lg:px-8">
                                <table class="min-w-full divide-y divide-gray-300">
                                    <thead>
                                        <tr>
                                            <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-0">Tanggal</th>
                                            <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Tipe</th>
                                            <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Durasi</th>
                                            <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-200">
                                        @foreach($employee->leaves()->latest()->take(5)->get() as $leave)
                                        <tr>
                                            <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm text-gray-900 sm:pl-0">{{ $leave->start_date->format('d F Y') }}</td>
                                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">{{ ucfirst($leave->type) }}</td>
                                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">{{ $leave->duration }} hari</td>
                                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                                <span class="inline-flex rounded-full px-2 text-xs font-semibold leading-5 {{ $leave->status === 'disetujui' ? 'bg-green-100 text-green-800' : ($leave->status === 'tertunda' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                                    {{ ucfirst($leave->status) }}
                                                </span>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('employeeShow', () => ({
            activeTab: 'personal'
        }))
    })
</script>
@endpush
@endsection