@extends('layouts.app')

@section('header')
{{ isset($employee) ? 'Ubah Karyawan' : 'Tambah Karyawan Baru' }}
@endsection

@section('content')
<div class="bg-white shadow sm:rounded-lg">
    <form action="{{ isset($employee) ? route('employees.update', $employee) : route('employees.store') }}" method="POST" class="space-y-8 divide-y divide-gray-200" enctype="multipart/form-data">
        @csrf
        @if(isset($employee))
        @method('PUT')
        @endif

        <!-- Form Sections (Vertical Layout) -->

            <!-- Tab Panels -->
        <div class="px-6 py-6">
            
            <!-- Global Errors (if any unmapped errors exist) -->
            @if ($errors->any())
            <div class="mb-6 rounded-md bg-red-50 p-4 border border-red-200">
                <div class="flex">
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-red-800">Terdapat {{ $errors->count() }} kesalahan saat menyimpan:</h3>
                        <div class="mt-2 text-sm text-red-700">
                            <ul class="list-disc pl-5 space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            <!-- Personal Information -->
            <div class="mb-10">
                <h3 class="text-lg font-bold border-b pb-2 mb-6 text-gray-800">1. Data Pribadi</h3>
                <div class="grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-6">
                    
                    <div class="sm:col-span-3">
                        <label for="employee_id" class="block text-sm font-medium text-gray-700">ID Karyawan</label>
                        <div class="mt-1">
                            <input type="text" name="employee_id" id="employee_id" value="{{ old('employee_id', $employee->employee_id ?? '') }}" class="block w-full rounded-md shadow-sm sm:text-sm {{ $errors->has('employee_id') ? 'border-red-300 text-red-900 placeholder-red-300 focus:border-red-500 focus:ring-red-500' : 'border-gray-300 focus:border-indigo-500 focus:ring-indigo-500' }}">
                        </div>
                        @error('employee_id')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="sm:col-span-3">
                        <label for="name" class="block text-sm font-medium text-gray-700">Nama Lengkap</label>
                        <div class="mt-1">
                            <input type="text" name="name" id="name" value="{{ old('name', $employee->name ?? '') }}" class="block w-full rounded-md shadow-sm sm:text-sm {{ $errors->has('name') ? 'border-red-300 text-red-900 placeholder-red-300 focus:border-red-500 focus:ring-red-500' : 'border-gray-300 focus:border-indigo-500 focus:ring-indigo-500' }}">
                        </div>
                        @error('name')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="sm:col-span-3">
                        <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                        <div class="mt-1">
                            <input type="email" name="email" id="email" value="{{ old('email', $employee->email ?? '') }}" class="block w-full rounded-md shadow-sm sm:text-sm {{ $errors->has('email') ? 'border-red-300 text-red-900 placeholder-red-300 focus:border-red-500 focus:ring-red-500' : 'border-gray-300 focus:border-indigo-500 focus:ring-indigo-500' }}">
                        </div>
                        @error('email')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="sm:col-span-3">
                        <label for="phone" class="block text-sm font-medium text-gray-700">Nomor Telepon</label>
                        <div class="mt-1">
                            <input type="text" name="phone" id="phone" value="{{ old('phone', $employee->phone ?? '') }}" class="block w-full rounded-md shadow-sm sm:text-sm {{ $errors->has('phone') ? 'border-red-300 text-red-900 placeholder-red-300 focus:border-red-500 focus:ring-red-500' : 'border-gray-300 focus:border-indigo-500 focus:ring-indigo-500' }}">
                        </div>
                        @error('phone')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="sm:col-span-6">
                        <label for="address" class="block text-sm font-medium text-gray-700">Alamat</label>
                        <div class="mt-1">
                            <textarea name="address" id="address" rows="3" class="block w-full rounded-md shadow-sm sm:text-sm {{ $errors->has('address') ? 'border-red-300 text-red-900 placeholder-red-300 focus:border-red-500 focus:ring-red-500' : 'border-gray-300 focus:border-indigo-500 focus:ring-indigo-500' }}">{{ old('address', $employee->address ?? '') }}</textarea>
                        </div>
                        @error('address')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="sm:col-span-3">
                        <label for="birth_date" class="block text-sm font-medium text-gray-700">Tanggal Lahir</label>
                        <div class="mt-1">
                            <input type="date" name="birth_date" id="birth_date" value="{{ old('birth_date', isset($employee) ? $employee->birth_date->format('Y-m-d') : '') }}" class="block w-full rounded-md shadow-sm sm:text-sm {{ $errors->has('birth_date') ? 'border-red-300 text-red-900 placeholder-red-300 focus:border-red-500 focus:ring-red-500' : 'border-gray-300 focus:border-indigo-500 focus:ring-indigo-500' }}">
                        </div>
                        @error('birth_date')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="sm:col-span-3">
                        <label for="gender" class="block text-sm font-medium text-gray-700">Jenis Kelamin</label>
                        <div class="mt-1">
                            <select name="gender" id="gender" class="block w-full rounded-md shadow-sm sm:text-sm {{ $errors->has('gender') ? 'border-red-300 text-red-900 placeholder-red-300 focus:border-red-500 focus:ring-red-500' : 'border-gray-300 focus:border-indigo-500 focus:ring-indigo-500' }}">
                                <option value="">Pilih Jenis Kelamin</option>
                                <option value="male" {{ old('gender', $employee->gender ?? '') == 'male' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="female" {{ old('gender', $employee->gender ?? '') == 'female' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                        </div>
                        @error('gender')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="sm:col-span-3">
                        <label for="blood_type" class="block text-sm font-medium text-gray-700">Golongan Darah</label>
                        <div class="mt-1">
                            <select name="blood_type" id="blood_type" class="block w-full rounded-md shadow-sm sm:text-sm border-gray-300 focus:border-indigo-500">
                                <option value="">Pilih Gol. Darah</option>
                                <option value="A" {{ old('blood_type', $employee->blood_type ?? '') == 'A' ? 'selected' : '' }}>A</option>
                                <option value="B" {{ old('blood_type', $employee->blood_type ?? '') == 'B' ? 'selected' : '' }}>B</option>
                                <option value="AB" {{ old('blood_type', $employee->blood_type ?? '') == 'AB' ? 'selected' : '' }}>AB</option>
                                <option value="O" {{ old('blood_type', $employee->blood_type ?? '') == 'O' ? 'selected' : '' }}>O</option>
                            </select>
                        </div>
                    </div>

                    <div class="sm:col-span-3">
                        <label for="marital_status" class="block text-sm font-medium text-gray-700">Status Pernikahan</label>
                        <div class="mt-1">
                            <select name="marital_status" id="marital_status" class="block w-full rounded-md shadow-sm sm:text-sm border-gray-300 focus:border-indigo-500">
                                <option value="">Pilih Status</option>
                                <option value="lajang" {{ old('marital_status', $employee->marital_status ?? '') == 'lajang' ? 'selected' : '' }}>Lajang</option>
                                <option value="menikah" {{ old('marital_status', $employee->marital_status ?? '') == 'menikah' ? 'selected' : '' }}>Menikah</option>
                                <option value="cerai" {{ old('marital_status', $employee->marital_status ?? '') == 'cerai' ? 'selected' : '' }}>Cerai</option>
                            </select>
                        </div>
                    </div>

                    <div class="sm:col-span-3">
                        <label for="parents_name" class="block text-sm font-medium text-gray-700">Nama Orang Tua</label>
                        <div class="mt-1">
                            <input type="text" name="parents_name" id="parents_name" value="{{ old('parents_name', $employee->parents_name ?? '') }}" class="block w-full rounded-md shadow-sm sm:text-sm border-gray-300 focus:border-indigo-500">
                        </div>
                    </div>

                    <div class="sm:col-span-3">
                        <label for="role" class="block text-sm font-medium text-gray-700">Hak Akses (Role)</label>
                        <div class="mt-1">
                            <select name="role" id="role" class="block w-full rounded-md shadow-sm sm:text-sm {{ $errors->has('role') ? 'border-red-300 text-red-900 focus:border-red-500' : 'border-gray-300 focus:border-indigo-500' }}">
                                <option value="employee" {{ old('role', isset($employee) && $employee->user ? $employee->user->role : '') == 'employee' ? 'selected' : '' }}>Pegawai Biasa (Karyawan)</option>
                                <option value="admin" {{ old('role', isset($employee) && $employee->user ? $employee->user->role : '') == 'admin' ? 'selected' : '' }}>Admin HR</option>
                            </select>
                        </div>
                        <p class="mt-1 text-xs text-gray-500">Pilih 'Admin HR' jika karyawan ini bertugas mengelola sistem.</p>
                        @error('role')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="sm:col-span-3">
                        <label for="password" class="block text-sm font-medium text-gray-700">Kata Sandi</label>
                        <div class="mt-1">
                            <input type="password" name="password" id="password" class="block w-full rounded-md shadow-sm sm:text-sm {{ $errors->has('password') ? 'border-red-300 text-red-900 placeholder-red-300 focus:border-red-500 focus:ring-red-500' : 'border-gray-300 focus:border-indigo-500 focus:ring-indigo-500' }}">
                        </div>
                        @error('password')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="sm:col-span-3">
                        <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Konfirmasi Kata Sandi</label>
                        <div class="mt-1">
                            <input type="password" name="password_confirmation" id="password_confirmation" class="block w-full rounded-md shadow-sm sm:text-sm border-gray-300 focus:border-indigo-500">
                        </div>
                    </div>

                </div>
            </div>

            <!-- Employment Information -->
            <div class="mb-10">
                <h3 class="text-lg font-bold border-b pb-2 mb-6 mt-12 text-gray-800">2. Data Kepegawaian</h3>
                <div class="grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-6">
                    <div class="sm:col-span-3">
                        <label for="department" class="block text-sm font-medium text-gray-700">Departemen</label>
                        <div class="mt-1">
                            <select name="department" id="department" class="block w-full rounded-md shadow-sm sm:text-sm {{ $errors->has('department') ? 'border-red-300 text-red-900 placeholder-red-300 focus:border-red-500 focus:ring-red-500' : 'border-gray-300 focus:border-indigo-500 focus:ring-indigo-500' }}">
                                <option value="">Pilih Departemen</option>
                                <option value="IT" {{ old('department', $employee->department ?? '') == 'IT' ? 'selected' : '' }}>IT</option>
                                <option value="HR" {{ old('department', $employee->department ?? '') == 'HR' ? 'selected' : '' }}>HR</option>
                                <option value="Finance" {{ old('department', $employee->department ?? '') == 'Finance' ? 'selected' : '' }}>Finance</option>
                                <option value="Marketing" {{ old('department', $employee->department ?? '') == 'Marketing' ? 'selected' : '' }}>Marketing</option>
                                <option value="Operations" {{ old('department', $employee->department ?? '') == 'Operations' ? 'selected' : '' }}>Operations</option>
                            </select>
                        </div>
                        @error('department')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="sm:col-span-3">
                        <label for="position" class="block text-sm font-medium text-gray-700">Jabatan</label>
                        <div class="mt-1">
                            <input type="text" name="position" id="position" value="{{ old('position', $employee->position ?? '') }}" class="block w-full rounded-md shadow-sm sm:text-sm {{ $errors->has('position') ? 'border-red-300 text-red-900 placeholder-red-300 focus:border-red-500 focus:ring-red-500' : 'border-gray-300 focus:border-indigo-500 focus:ring-indigo-500' }}">
                        </div>
                        @error('position')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="sm:col-span-3">
                        <label for="join_date" class="block text-sm font-medium text-gray-700">Tanggal Bergabung</label>
                        <div class="mt-1">
                            <input type="date" name="join_date" id="join_date" value="{{ old('join_date', isset($employee) ? $employee->join_date->format('Y-m-d') : '') }}" class="block w-full rounded-md shadow-sm sm:text-sm {{ $errors->has('join_date') ? 'border-red-300 text-red-900 placeholder-red-300 focus:border-red-500 focus:ring-red-500' : 'border-gray-300 focus:border-indigo-500 focus:ring-indigo-500' }}">
                        </div>
                        @error('join_date')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="sm:col-span-3">
                        <label for="status" class="block text-sm font-medium text-gray-700">Status</label>
                        <div class="mt-1">
                            <select name="status" id="status" class="block w-full rounded-md shadow-sm sm:text-sm {{ $errors->has('status') ? 'border-red-300 text-red-900 placeholder-red-300 focus:border-red-500 focus:ring-red-500' : 'border-gray-300 focus:border-indigo-500 focus:ring-indigo-500' }}">
                                <option value="">Pilih Status</option>
                                <option value="aktif" {{ old('status', $employee->status ?? '') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                                <option value="masa_percobaan" {{ old('status', $employee->status ?? '') == 'masa_percobaan' ? 'selected' : '' }}>Masa Percobaan</option>
                                <option value="dihentikan" {{ old('status', $employee->status ?? '') == 'dihentikan' ? 'selected' : '' }}>Dihentikan</option>
                            </select>
                        </div>
                        @error('status')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="sm:col-span-3">
                        <label for="employment_status" class="block text-sm font-medium text-gray-700">Status Kontrak</label>
                        <div class="mt-1">
                            <select name="employment_status" id="employment_status" class="block w-full rounded-md shadow-sm sm:text-sm {{ $errors->has('employment_status') ? 'border-red-300 text-red-900 focus:border-red-500' : 'border-gray-300 focus:border-indigo-500' }}">
                                <option value="">Pilih Status Pekerjaan</option>
                                <option value="pkwt" {{ old('employment_status', $employee->employment_status ?? '') == 'pkwt' ? 'selected' : '' }}>PKWT (Kontrak)</option>
                                <option value="pkwtt" {{ old('employment_status', $employee->employment_status ?? '') == 'pkwtt' ? 'selected' : '' }}>PKWTT (Tetap)</option>
                                <option value="magang" {{ old('employment_status', $employee->employment_status ?? '') == 'magang' ? 'selected' : '' }}>Magang</option>
                                <option value="freelance" {{ old('employment_status', $employee->employment_status ?? '') == 'freelance' ? 'selected' : '' }}>Freelance</option>
                            </select>
                        </div>
                    </div>

                    <div class="sm:col-span-3">
                        <label for="contract_end_date" class="block text-sm font-medium text-gray-700">Tgl Berakhir Kontrak</label>
                        <div class="mt-1">
                            <input type="date" name="contract_end_date" id="contract_end_date" value="{{ old('contract_end_date', isset($employee) && $employee->contract_end_date ? $employee->contract_end_date->format('Y-m-d') : '') }}" class="block w-full rounded-md shadow-sm sm:text-sm border-gray-300 focus:border-indigo-500">
                        </div>
                        <p class="mt-1 text-xs text-gray-500">Hanya diisi jika status PKWT atau Magang.</p>
                    </div>

                    <div class="sm:col-span-3">
                        <label for="leave_quota" class="block text-sm font-medium text-gray-700">Kuota Cuti Spesifik (Opsional)</label>
                        <div class="mt-1">
                            <input type="number" name="leave_quota" id="leave_quota" value="{{ old('leave_quota', $employee->leave_quota ?? '') }}" placeholder="Misal: 15" min="0" class="block w-full rounded-md shadow-sm sm:text-sm {{ $errors->has('leave_quota') ? 'border-red-300 text-red-900 focus:border-red-500' : 'border-gray-300 focus:border-indigo-500' }}">
                        </div>
                        <p class="mt-1 text-xs text-gray-500">Kosongkan untuk mengikuti kuota default dari perusahaan.</p>
                        @error('leave_quota')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Financial Information -->
            <div class="mb-10">
                <h3 class="text-lg font-bold border-b pb-2 mb-6 mt-12 text-gray-800">3. Data Keuangan</h3>
                <div class="grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-6">
                    <div class="sm:col-span-3">
                        <label for="base_salary" class="block text-sm font-medium text-gray-700">Gaji Pokok</label>
                        <div class="mt-1">
                            <input type="number" name="base_salary" id="base_salary" value="{{ old('base_salary', $employee->base_salary ?? '') }}" class="block w-full rounded-md shadow-sm sm:text-sm {{ $errors->has('base_salary') ? 'border-red-300 text-red-900 placeholder-red-300 focus:border-red-500 focus:ring-red-500' : 'border-gray-300 focus:border-indigo-500 focus:ring-indigo-500' }}">
                        </div>
                        @error('base_salary')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="sm:col-span-3">
                        <label for="bank_name" class="block text-sm font-medium text-gray-700">Nama Bank</label>
                        <div class="mt-1">
                            <select name="bank_name" id="bank_name" class="block w-full rounded-md shadow-sm sm:text-sm {{ $errors->has('bank_name') ? 'border-red-300 text-red-900 placeholder-red-300 focus:border-red-500 focus:ring-red-500' : 'border-gray-300 focus:border-indigo-500 focus:ring-indigo-500' }}">
                                <option value="">Pilih Bank</option>
                                <option value="BCA" {{ old('bank_name', $employee->bank_name ?? '') == 'BCA' ? 'selected' : '' }}>BCA</option>
                                <option value="Mandiri" {{ old('bank_name', $employee->bank_name ?? '') == 'Mandiri' ? 'selected' : '' }}>Mandiri</option>
                                <option value="BNI" {{ old('bank_name', $employee->bank_name ?? '') == 'BNI' ? 'selected' : '' }}>BNI</option>
                                <option value="BRI" {{ old('bank_name', $employee->bank_name ?? '') == 'BRI' ? 'selected' : '' }}>BRI</option>
                            </select>
                        </div>
                        @error('bank_name')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="sm:col-span-3">
                        <label for="bank_account" class="block text-sm font-medium text-gray-700">Nomor Rekening</label>
                        <div class="mt-1">
                            <input type="text" name="bank_account" id="bank_account" value="{{ old('bank_account', $employee->bank_account ?? '') }}" class="block w-full rounded-md shadow-sm sm:text-sm {{ $errors->has('bank_account') ? 'border-red-300 text-red-900 placeholder-red-300 focus:border-red-500 focus:ring-red-500' : 'border-gray-300 focus:border-indigo-500 focus:ring-indigo-500' }}">
                        </div>
                        @error('bank_account')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="sm:col-span-3">
                        <label for="npwp" class="block text-sm font-medium text-gray-700">NPWP</label>
                        <div class="mt-1">
                            <input type="text" name="npwp" id="npwp" value="{{ old('npwp', $employee->npwp ?? '') }}" class="block w-full rounded-md shadow-sm sm:text-sm {{ $errors->has('npwp') ? 'border-red-300 text-red-900 placeholder-red-300 focus:border-red-500 focus:ring-red-500' : 'border-gray-300 focus:border-indigo-500 focus:ring-indigo-500' }}">
                        </div>
                        @error('npwp')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="sm:col-span-3">
                        <label for="bpjs_tk" class="block text-sm font-medium text-gray-700">BPJS Ketenagakerjaan</label>
                        <div class="mt-1">
                            <input type="text" name="bpjs_tk" id="bpjs_tk" value="{{ old('bpjs_tk', $employee->bpjs_tk ?? '') }}" class="block w-full rounded-md shadow-sm sm:text-sm {{ $errors->has('bpjs_tk') ? 'border-red-300 text-red-900 placeholder-red-300 focus:border-red-500 focus:ring-red-500' : 'border-gray-300 focus:border-indigo-500 focus:ring-indigo-500' }}">
                        </div>
                        @error('bpjs_tk')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="sm:col-span-3">
                        <label for="bpjs_kes" class="block text-sm font-medium text-gray-700">BPJS Kesehatan</label>
                        <div class="mt-1">
                            <input type="text" name="bpjs_kes" id="bpjs_kes" value="{{ old('bpjs_kes', $employee->bpjs_kes ?? '') }}" class="block w-full rounded-md shadow-sm sm:text-sm {{ $errors->has('bpjs_kes') ? 'border-red-300 text-red-900 placeholder-red-300 focus:border-red-500 focus:ring-red-500' : 'border-gray-300 focus:border-indigo-500 focus:ring-indigo-500' }}">
                        </div>
                        @error('bpjs_kes')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Documents Information -->
            <div class="mb-10">
                <h3 class="text-lg font-bold border-b pb-2 mb-6 mt-12 text-gray-800">4. Dokumen Digital</h3>
                <div class="grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-6">
                    <div class="sm:col-span-3">
                        <label class="block text-sm font-medium text-gray-700">KTP Karyawan</label>
                        <div class="mt-1">
                            <input type="file" name="ktp_document" accept=".jpg,.jpeg,.png,.pdf" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                        </div>
                        <p class="mt-2 text-xs text-gray-500">Format: JPG, PNG, PDF (Maks. 2MB).</p>
                        @if(isset($employee) && $employee->hasMedia('ktp'))
                            <p class="mt-2 text-sm text-green-600 flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                Dokumen KTP sudah terunggah. (Upload file baru untuk mengganti)
                            </p>
                        @endif
                    </div>

                    <div class="sm:col-span-3">
                        <label class="block text-sm font-medium text-gray-700">Ijazah Terakhir</label>
                        <div class="mt-1">
                            <input type="file" name="ijazah_document" accept=".jpg,.jpeg,.png,.pdf" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                        </div>
                        <p class="mt-2 text-xs text-gray-500">Format: JPG, PNG, PDF (Maks. 2MB).</p>
                        @if(isset($employee) && $employee->hasMedia('ijazah'))
                            <p class="mt-2 text-sm text-green-600 flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                Dokumen Ijazah sudah terunggah. (Upload file baru untuk mengganti)
                            </p>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="px-6 py-4 bg-gray-50 flex items-center justify-end space-x-3">
            <a href="{{ route('employees.index') }}" class="rounded-md border border-gray-300 bg-white py-2 px-4 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">Batal</a>
            <button type="submit" class="inline-flex justify-center rounded-md border border-transparent bg-indigo-600 py-2 px-4 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                {{ isset($employee) ? 'Update' : 'Simpan' }}
            </button>
        </div>
    </form>
</div>

@push('scripts')
<!-- Alpine.js form scripts removed for vertical layout -->
@endpush
@endsection