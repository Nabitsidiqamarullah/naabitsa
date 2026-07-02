@extends('layouts.app')

@section('header')
    {{ auth()->user()->isAdmin() ? 'Manajemen Semua Lamaran' : 'Riwayat Lamaran Saya' }}
@endsection

@section('content')
<div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
    <div class="bg-white shadow overflow-hidden sm:rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <div class="sm:flex sm:items-center border-b border-gray-200 pb-5">
                <div class="sm:flex-auto">
                    <h1 class="text-xl font-semibold text-gray-900">Lamaran Kerja</h1>
                    <p class="mt-2 text-sm text-gray-700">
                        @if(auth()->user()->isAdmin())
                            Daftar semua pelamar yang masuk ke sistem perusahaan.
                        @else
                            Pantau status lamaran kerja yang telah Anda ajukan.
                        @endif
                    </p>
                </div>
                @if(!auth()->user()->isAdmin())
                <div class="mt-4 sm:mt-0 sm:ml-16 sm:flex-none">
                    <a href="{{ route('applications.create') }}" class="inline-flex items-center justify-center rounded-md border border-transparent bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 focus:outline-none">
                        Kirim Lamaran Baru
                    </a>
                </div>
                @endif
            </div>

            @if(auth()->user()->isAdmin())
            <form action="{{ route('applications.index') }}" method="GET" class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-3">
                <div>
                    <label for="search" class="block text-sm font-medium text-gray-700">Cari Pelamar</label>
                    <input type="text" name="search" id="search" value="{{ request('search') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" placeholder="Nama atau Email...">
                </div>
                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700">Status</label>
                    <select name="status" onchange="this.form.submit()" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                        <option value="">Semua Status</option>
                        @foreach(['pending' => 'Tertunda', 'applied' => 'Melamar', 'screening' => 'Screening', 'shortlisted' => 'Shortlisted', 'interviewed' => 'Interview', 'accepted' => 'Diterima', 'rejected' => 'Ditolak'] as $val => $label)
                            <option value="{{ $val }}" {{ request('status') == $val ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex items-end">
                    <button type="submit" class="w-full bg-gray-100 py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-200">
                        Filter Data
                    </button>
                </div>
            </form>
            @endif

            <div class="mt-8 flex flex-col">
                <div class="-my-2 -mx-4 overflow-x-auto sm:-mx-6 lg:-mx-8">
                    <div class="inline-block min-w-full py-2 align-middle md:px-6 lg:px-8">
                        <div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 md:rounded-lg">
                            <table class="min-w-full divide-y divide-gray-300">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6">Pelamar</th>
                                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Posisi</th>
                                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Tgl Daftar</th>
                                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Status</th>
                                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Interview</th>
                                        <th scope="col" class="relative py-3.5 pl-3 pr-4 sm:pr-6">
                                            <span class="sr-only">Aksi</span>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200 bg-white">
                                    @forelse($applications as $application)
                                    <tr>
                                        <td class="whitespace-nowrap py-4 pl-4 pr-3 sm:pl-6">
                                            <div class="flex items-center">
                                                <div class="ml-4">
                                                    <div class="font-medium text-gray-900">{{ $application->name }}</div>
                                                    <div class="text-gray-500 text-xs">{{ $application->email }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-3 py-4 text-sm text-gray-500 max-w-[220px] break-words">
                                            <span class="font-medium text-gray-900 block">{{ $application->jobVacancy->title }}</span>
                                            <div class="text-xs text-gray-400 mt-0.5">{{ $application->jobVacancy->department }}</div>
                                        </td>
                                        <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                            {{ $application->created_at->translatedFormat('d M Y') }}
                                        </td>
                                        <td class="whitespace-nowrap px-3 py-4 text-sm">
                                            @php
                                                $statusClasses = [
                                                    'pending' => 'bg-yellow-100 text-yellow-800',
                                                    'shortlisted' => 'bg-blue-100 text-blue-800',
                                                    'interviewed' => 'bg-purple-100 text-purple-800',
                                                    'accepted' => 'bg-green-100 text-green-800',
                                                    'rejected' => 'bg-red-100 text-red-800',
                                                ];
                                                $statusLabels = [
                                                    'pending' => 'Tertunda',
                                                    'shortlisted' => 'Shortlisted',
                                                    'interviewed' => 'Interview',
                                                    'accepted' => 'Diterima',
                                                    'rejected' => 'Ditolak',
                                                ];
                                            @endphp
                                            <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium {{ $statusClasses[$application->status] ?? 'bg-gray-100 text-gray-800' }}">
                                                {{ $statusLabels[$application->status] ?? $application->status }}
                                            </span>
                                        </td>
                                        <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500 font-medium">
                                            {{ $application->interview_date ? $application->interview_date->format('d/m/Y H:i') : '-' }}
                                        </td>
                                        <td class="relative whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6">
                                            <div class="flex justify-end gap-3">
                                                <a href="{{ route('applications.show', $application) }}" class="text-indigo-600 hover:text-indigo-900">Detail</a>
                                                
                                                {{-- Tombol Edit/Hapus hanya untuk Admin atau User yang lamarannya masih pending --}}
                                                @if(auth()->user()->isAdmin() || (auth()->id() == $application->user_id && $application->status == 'pending'))
                                                    <a href="{{ route('applications.edit', $application) }}" class="text-yellow-600 hover:text-yellow-900">Ubah</a>
                                                    
                                                    @if(auth()->user()->isAdmin())
                                                    <form action="{{ route('applications.destroy', $application) }}" method="POST" class="inline">
                                                        @csrf @method('DELETE')
                                                        <button type="submit" onclick="return confirm('Hapus lamaran ini?')" class="text-red-600 hover:text-red-900">Hapus</button>
                                                    </form>
                                                    @endif
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="6" class="px-3 py-10 text-sm text-gray-500 text-center">
                                            <div class="flex flex-col items-center">
                                                <svg class="h-10 w-10 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                                </svg>
                                                <span class="mt-2">Belum ada data lamaran kerja.</span>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-4">
                {{ $applications->links() }}
            </div>
        </div>
    </div>
</div>
@endsection