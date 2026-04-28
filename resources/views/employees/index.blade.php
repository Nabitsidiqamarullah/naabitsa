@extends('layouts.app')

@section('header')
Daftar Karyawan
@endsection

@section('content')
<div class="sm:flex sm:items-center sm:justify-between">
    <div class="sm:flex-auto">
        <h1 class="text-base font-semibold leading-6 text-gray-900">Karyawan</h1>
        <p class="mt-2 text-sm text-gray-700">Daftar semua karyawan dengan informasi detail mereka.</p>
    </div>
    <div class="mt-4 sm:ml-16 sm:mt-0 sm:flex-none">
        <a href="{{ route('employees.create') }}" class="block rounded-md bg-indigo-600 px-3 py-2 text-center text-sm font-semibold text-white shadow-sm hover:bg-indigo-500">
            Tambah Karyawan
        </a>
    </div>
</div>

@if(isset($departmentStats) && count($departmentStats) > 0)
<div class="mt-6 mb-2">
    <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-3">Ringkasan Divisi</h3>
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
        @foreach($departmentStats as $stat)
        <a href="{{ route('employees.index', ['department' => $stat->department]) }}" 
           class="bg-white hover:bg-indigo-50 border {{ request('department') == $stat->department ? 'border-indigo-500 ring-1 ring-indigo-500' : 'border-gray-200' }} rounded-xl p-4 text-center transition-all duration-150 shadow-sm">
            <div class="text-2xl font-bold {{ request('department') == $stat->department ? 'text-indigo-700' : 'text-indigo-600' }}">{{ $stat->active_employees }}</div>
            <div class="text-sm font-medium text-gray-900 mt-1 truncate" title="{{ $stat->department }}">{{ $stat->department }}</div>
            <div class="text-xs text-gray-400 mt-0.5">{{ $stat->total_employees }} Total Karyawan</div>
        </a>
        @endforeach
    </div>
</div>
@endif
@if(isset($expiredContractsCount) && $expiredContractsCount > 0)
<div class="mt-4 rounded-md bg-red-50 p-4 border border-red-200">
    <div class="flex">
        <div class="flex-shrink-0">
            <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
            </svg>
        </div>
        <div class="ml-3">
            <h3 class="text-sm font-medium text-red-800">Kontrak Telah Berakhir</h3>
            <div class="mt-2 text-sm text-red-700">
                <p>Terdapat {{ $expiredContractsCount }} karyawan aktif yang masa kontraknya sudah kedaluwarsa.</p>
            </div>
        </div>
    </div>
</div>
@endif

@if(isset($expiringContractsCount) && $expiringContractsCount > 0)
<div class="mt-4 rounded-md bg-yellow-50 p-4 border border-yellow-200">
    <div class="flex">
        <div class="flex-shrink-0">
            <svg class="h-5 w-5 text-yellow-400" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
            </svg>
        </div>
        <div class="ml-3">
            <h3 class="text-sm font-medium text-yellow-800">Peringatan Masa Kontrak</h3>
            <div class="mt-2 text-sm text-yellow-700">
                <p>Terdapat {{ $expiringContractsCount }} karyawan yang masa kontraknya akan habis dalam 30 hari ke depan.</p>
            </div>
        </div>
    </div>
</div>
@endif

<div class="mt-6 bg-white p-6 shadow rounded-lg">
    <form action="{{ route('employees.index') }}" method="GET" class="flex flex-col sm:flex-row gap-4">
        <div class="sm:w-64">
            <div class="relative rounded-md shadow-sm">
                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                    <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
                <input type="text" name="search" value="{{ request('search') }}" class="block w-full rounded-md border-0 py-1.5 pl-10 text-gray-900 ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-indigo-600 sm:text-sm" placeholder="Cari karyawan...">
            </div>
        </div>

        <div class="sm:w-48">
            <select name="department" class="block w-full rounded-md border-0 py-1.5 text-gray-900 ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-indigo-600 sm:text-sm">
                <option value="">Semua Departemen</option>
                @foreach($departments as $dept)
                    <option value="{{ $dept }}" {{ request('department') == $dept ? 'selected' : '' }}>{{ $dept }}</option>
                @endforeach
            </select>
        </div>

        <div class="sm:w-48">
            <select name="status" class="block w-full rounded-md border-0 py-1.5 text-gray-900 ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-indigo-600 sm:text-sm">
                <option value="">Semua Status</option>
                <option value="aktif" {{ request('status') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                <option value="masa_percobaan" {{ request('status') == 'masa_percobaan' ? 'selected' : '' }}>Masa Percobaan</option>
                <option value="dihentikan" {{ request('status') == 'dihentikan' ? 'selected' : '' }}>Dihentikan</option>
            </select>
        </div>

        <div class="flex gap-2">
            <button type="submit" class="inline-flex items-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500">
                Filter
            </button>
            <a href="{{ route('employees.index') }}" class="inline-flex items-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">
                Reset
            </a>
        </div>
    </form>
</div>

<div class="mt-8 flow-root">
    <div class="inline-block min-w-full py-2 align-middle">
        <div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 sm:rounded-lg">
            <table class="min-w-full divide-y divide-gray-300">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900">ID</th>
                        <th class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Nama</th>
                        <th class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Departemen</th>
                        <th class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Jabatan</th>
                        <th class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Status</th>
                        <th class="relative py-3.5 pl-3 pr-4 text-right text-sm font-medium">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 bg-white">
                    @forelse($employees as $employee)
                    <tr>
                        <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-gray-900">{{ $employee->employee_id }}</td>
                        <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                            <div class="flex items-center">
                                <div class="h-10 w-10 flex-shrink-0">
                                    {{-- AVATAR INISIAL (FOTO PINGGIR NAMA) --}}
                                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-gray-500">
                                        <span class="font-medium leading-none text-white">{{ strtoupper(substr($employee->name, 0, 1)) }}</span>
                                    </span>
                                </div>
                                <div class="ml-4">
                                    <div class="font-medium text-gray-900">{{ $employee->name }}</div>
                                    <div class="text-gray-500 text-xs">{{ $employee->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">{{ $employee->department }}</td>
                        <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">{{ $employee->position }}</td>
                        <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                            <span class="inline-flex rounded-full px-2 text-xs font-semibold leading-5 {{ $employee->status === 'aktif' ? 'bg-green-100 text-green-800' : ($employee->status === 'masa_percobaan' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                {{ ucfirst(str_replace('_', ' ', $employee->status)) }}
                            </span>
                        </td>
                        <td class="relative whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('employees.show', $employee) }}" class="text-indigo-600 hover:text-indigo-900">Detail</a>
                                <a href="{{ route('employees.edit', $employee) }}" class="text-indigo-600 hover:text-indigo-900">Edit</a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-3 py-10 text-sm text-gray-500 text-center">Data tidak ditemukan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="mt-6">
    {{ $employees->appends(request()->query())->links() }}
</div>
@endsection