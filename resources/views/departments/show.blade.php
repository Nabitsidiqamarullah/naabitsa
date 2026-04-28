@extends('layouts.app')

@section('header')
    Divisi: {{ $department }}
@endsection

@section('content')
<div class="space-y-6">

    {{-- Breadcrumb --}}
    <nav class="flex items-center space-x-2 text-sm text-gray-500">
        <a href="{{ route('departments.index') }}" class="hover:text-indigo-600">Divisi</a>
        <span>/</span>
        <span class="text-gray-900 font-medium">{{ $department }}</span>
    </nav>

    {{-- Header Info Divisi --}}
    <div class="bg-white shadow sm:rounded-xl p-6">
        <div class="flex items-center justify-between flex-wrap gap-4">
            <div class="flex items-center space-x-4">
                <div class="w-14 h-14 bg-indigo-100 rounded-xl flex items-center justify-center flex-shrink-0">
                    <svg class="w-7 h-7 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                </div>
                <div>
                    <h2 class="text-2xl font-bold text-gray-900">{{ $department }}</h2>
                    <p class="text-sm text-gray-500 mt-0.5">Daftar karyawan yang tergabung di divisi {{ $department }}</p>
                </div>
            </div>
            <div class="flex items-center space-x-3">
                <div class="text-center bg-indigo-50 rounded-xl px-6 py-3">
                    <div class="text-3xl font-bold text-indigo-600">{{ $employees->count() }}</div>
                    <div class="text-xs text-gray-500">Total Karyawan</div>
                </div>
                <div class="text-center bg-green-50 rounded-xl px-6 py-3">
                    <div class="text-3xl font-bold text-green-600">{{ $employees->where('status', 'aktif')->count() }}</div>
                    <div class="text-xs text-gray-500">Karyawan Aktif</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Daftar Karyawan --}}
    <div class="bg-white shadow sm:rounded-xl p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-base font-semibold text-gray-900">Anggota Divisi {{ $department }}</h3>
            <a href="{{ route('employees.index', ['department' => $department]) }}"
               class="text-sm text-indigo-600 hover:text-indigo-800 font-medium">
                Lihat di Halaman Karyawan →
            </a>
        </div>

        @if($employees->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($employees as $employee)
            <a href="{{ route('employees.show', $employee) }}"
               class="flex items-center space-x-3 p-4 rounded-xl border border-gray-100 hover:border-indigo-200 hover:bg-indigo-50 transition-all duration-150 group">
                {{-- Avatar Inisial --}}
                <div class="w-11 h-11 rounded-full bg-indigo-100 flex items-center justify-center flex-shrink-0">
                    <span class="text-indigo-700 font-bold text-sm">
                        {{ strtoupper(substr($employee->name, 0, 2)) }}
                    </span>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-semibold text-gray-900 truncate group-hover:text-indigo-700">
                        {{ $employee->name }}
                    </p>
                    <p class="text-xs text-gray-500 truncate">{{ $employee->position }}</p>
                    <div class="mt-1">
                        @if($employee->status === 'aktif')
                            <span class="inline-flex items-center px-1.5 py-0.5 rounded text-xs font-medium bg-green-100 text-green-700">Aktif</span>
                        @elseif($employee->status === 'masa_percobaan')
                            <span class="inline-flex items-center px-1.5 py-0.5 rounded text-xs font-medium bg-yellow-100 text-yellow-700">Percobaan</span>
                        @else
                            <span class="inline-flex items-center px-1.5 py-0.5 rounded text-xs font-medium bg-red-100 text-red-700">Dihentikan</span>
                        @endif
                    </div>
                </div>
            </a>
            @endforeach
        </div>
        @else
        <div class="text-center py-12">
            <svg class="mx-auto h-12 w-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
            <h3 class="mt-3 text-sm font-medium text-gray-700">Belum ada karyawan di divisi ini</h3>
            <p class="mt-1 text-sm text-gray-400">Tambahkan karyawan dan ketik divisi <strong>{{ $department }}</strong>.</p>
            <a href="{{ route('employees.create') }}"
               class="mt-4 inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-indigo-600 rounded-lg hover:bg-indigo-700">
                + Tambah Karyawan
            </a>
        </div>
        @endif
    </div>

    {{-- Tombol Kembali --}}
    <div>
        <a href="{{ route('departments.index') }}" class="inline-flex items-center text-sm text-gray-500 hover:text-indigo-600">
            ← Kembali ke Daftar Divisi
        </a>
    </div>

</div>
@endsection
