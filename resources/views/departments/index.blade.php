@extends('layouts.app')

@section('header')
Struktur Organisasi - Divisi
@endsection

@section('content')
<div class="bg-white shadow sm:rounded-lg p-6">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-lg font-semibold text-gray-900">Daftar Divisi</h2>
            <p class="mt-1 text-sm text-gray-600">Pengelompokan otomatis berdasarkan data departemen dari seluruh karyawan.</p>
        </div>
    </div>

    {{-- Kartu Ringkasan --}}
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4 mb-6">
        @foreach($departments as $dept)
        <a href="{{ route('departments.show', urlencode($dept->department)) }}" class="bg-indigo-50 hover:bg-indigo-100 rounded-xl p-4 text-center transition-colors duration-150 border border-indigo-100">
            <div class="text-3xl font-bold text-indigo-600">{{ $dept->active_employees }}</div>
            <div class="text-sm font-medium text-gray-700 mt-1">{{ $dept->department }}</div>
            <div class="text-xs text-gray-400 mt-0.5">karyawan aktif</div>
        </a>
        @endforeach
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-3 py-3 text-left text-xs font-medium uppercase tracking-wide text-gray-500">Nama Divisi</th>
                    <th class="px-3 py-3 text-center text-xs font-medium uppercase tracking-wide text-gray-500">Total Karyawan</th>
                    <th class="px-3 py-3 text-center text-xs font-medium uppercase tracking-wide text-gray-500">Karyawan Aktif</th>
                    <th class="px-3 py-3 text-right text-xs font-medium uppercase tracking-wide text-gray-500">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 bg-white">
                @forelse($departments as $dept)
                <tr class="hover:bg-gray-50">
                    <td class="px-3 py-4 text-sm font-medium text-gray-900">{{ $dept->department }}</td>
                    <td class="px-3 py-4 text-center text-sm text-gray-500">{{ $dept->total_employees }}</td>
                    <td class="px-3 py-4 text-center">
                        <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-indigo-100 text-indigo-700 text-sm font-bold">
                            {{ $dept->active_employees }}
                        </span>
                    </td>
                    <td class="px-3 py-4 text-right text-sm font-medium space-x-3">
                        <a href="{{ route('departments.show', urlencode($dept->department)) }}" class="text-indigo-600 hover:text-indigo-900 font-medium">Lihat Anggota</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-3 py-8 text-center text-sm text-gray-400">Belum ada data divisi karyawan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $departments->links() }}
    </div>
</div>
@endsection
