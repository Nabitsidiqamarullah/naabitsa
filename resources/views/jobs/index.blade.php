@extends('layouts.app')

@section('header')
Daftar Lowongan Kerja
@endsection

@section('content')
<div class="bg-white shadow sm:rounded-lg">
    <div class="px-4 py-5 sm:p-6">
        <div class="sm:flex sm:items-center">
            <div class="sm:flex-auto">
                <p class="mt-2 text-sm text-gray-700">
                    Kelola lowongan pekerjaan yang tersedia.
                </p>
            </div>
            <div class="mt-4 sm:mt-0 sm:ml-16 sm:flex-none">
                <a href="{{ route('jobs.create') }}" class="inline-flex items-center justify-center rounded-md border border-transparent bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 sm:w-auto">
                    <svg class="-ml-1 mr-2 h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" />
                    </svg>
                    Tambah Lowongan
                </a>
            </div>
        </div>

        <form action="{{ route('jobs.index') }}" method="GET" class="mt-8 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <div>
                <label for="search" class="block text-sm font-medium text-gray-700">Cari</label>
                <div class="mt-1 flex rounded-md shadow-sm">
                    <input type="text" name="search" id="search" value="{{ request('search') }}" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" placeholder="Cari berdasarkan judul atau departemen...">
                </div>
            </div>

            <div>
                <label for="department" class="block text-sm font-medium text-gray-700">Departemen</label>
                <select id="department" name="department" onchange="this.form.submit()" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                    <option value="">Semua Departemen</option>
                    @foreach(['IT', 'HR', 'Finance', 'Marketing', 'Operations'] as $dept)
                        <option value="{{ $dept }}" {{ request('department') == $dept ? 'selected' : '' }}>{{ $dept }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="employment_type" class="block text-sm font-medium text-gray-700">Tipe Pekerjaan</label>
                <select id="employment_type" name="employment_type" onchange="this.form.submit()" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                    <option value="">Semua Tipe</option>
                    @foreach(['full_time' => 'Full Time', 'part_time' => 'Part Time', 'contract' => 'Contract', 'internship' => 'Internship'] as $v => $l)
                        <option value="{{ $v }}" {{ request('employment_type') == $v ? 'selected' : '' }}>{{ $l }}</option>
                    @endforeach
                </select>
            </div>
        </form>

        <div class="mt-8 flex flex-col">
            <div class="-my-2 -mx-4 overflow-x-auto sm:-mx-6 lg:-mx-8">
                <div class="inline-block min-w-full py-2 align-middle md:px-6 lg:px-8">
                    <div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 md:rounded-lg">
                        <table class="min-w-full divide-y divide-gray-300">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6">Posisi</th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Departemen</th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Tipe</th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Kuota</th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Deadline</th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Status</th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Pelamar</th>
                                    <th scope="col" class="relative py-3.5 pl-3 pr-4 sm:pr-6">
                                        <span class="sr-only">Aksi</span>
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 bg-white">
                                @forelse($vacancies as $job)
                                <tr>
                                    <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm sm:pl-6">
                                        <div class="font-medium text-gray-900">{{ $job->title }}</div>
                                        <div class="text-gray-500">{{ $job->position }}</div>
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">{{ $job->department }}</td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                        @php
                                        $typeLabels = [
                                            'full_time' => 'Full Time',
                                            'part_time' => 'Part Time',
                                            'contract' => 'Contract',
                                            'internship' => 'Internship'
                                        ];
                                        @endphp
                                        {{ $typeLabels[$job->employment_type] ?? $job->employment_type }}
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">{{ $job->quota }} orang</td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">{{ optional($job->end_date)->format('d F Y') ?? '-' }}</td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm">
                                        @php
                                        // SOLUSI: Gabungkan format Database (active) dan format Form (aktif)
                                        $statusClasses = [
                                            'active'      => 'bg-green-100 text-green-800',
                                            'aktif'       => 'bg-green-100 text-green-800',
                                            'inactive'    => 'bg-red-100 text-red-800',
                                            'tidak_aktif' => 'bg-red-100 text-red-800'
                                        ];
                                        $statusLabels = [
                                            'active'      => 'Aktif',
                                            'aktif'       => 'Aktif',
                                            'inactive'    => 'Tidak Aktif',
                                            'tidak_aktif' => 'Tidak Aktif'
                                        ];
                                        @endphp
                                        <span class="inline-flex rounded-full px-2 text-xs font-semibold leading-5 {{ $statusClasses[$job->status] ?? 'bg-gray-100 text-gray-800' }}">
                                            {{ $statusLabels[$job->status] ?? $job->status }}
                                        </span>
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                        {{ $job->applications_count ?? 0 }} pelamar
                                    </td>
                                    <td class="relative whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6">
                                        <a href="{{ route('jobs.show', $job) }}" class="text-indigo-600 hover:text-indigo-900">Detail</a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="px-3 py-4 text-sm text-gray-500 text-center">Tidak ada lowongan kerja</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        @if($vacancies->hasPages())
        <div class="mt-6">
            {{ $vacancies->links() }}
        </div>
        @endif
    </div>
</div>
@endsection