@extends('layouts.app')

@section('header')
Rekap Absensi
@endsection

@push('styles')
<style>
    @media print {
        .no-print { display: none !important; }
        body { background: white !important; }
        .print-full { max-width: 100% !important; padding: 0 !important; }
        table { font-size: 11px; }
    }
</style>
@endpush

@section('content')
<div class="space-y-6">

    {{-- ─── HEADER ─── --}}
    <div class="bg-white shadow sm:rounded-lg no-print">
        <div class="border-b border-gray-200 px-4 py-4 sm:px-6">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h3 class="text-base font-semibold leading-6 text-gray-900">Rekap Absensi Karyawan</h3>
                    <p class="mt-1 text-sm text-gray-500">
                        Periode:
                        <strong>
                            {{ \Carbon\Carbon::create($year, $month, 1)->translatedFormat('F Y') }}
                        </strong>
                        &mdash; Hari Kerja Efektif: <strong>{{ $workDays }} hari</strong>
                    </p>
                </div>
                <div class="flex gap-2 flex-wrap">
                    <a href="{{ route('attendances.index') }}"
                       class="inline-flex items-center gap-1.5 rounded-md border border-gray-300 bg-white px-3 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50">
                        <svg class="h-4 w-4 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                        </svg>
                        Kembali
                    </a>
                    <button onclick="window.print()"
                        class="inline-flex items-center gap-1.5 rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                        </svg>
                        Cetak
                    </button>
                    <a href="{{ route('attendances.export-recap-pdf', ['month' => $month, 'year' => $year, 'department' => $department]) }}"
                       class="inline-flex items-center gap-1.5 rounded-md bg-red-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-500">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                        </svg>
                        Download PDF
                    </a>
                    <a href="{{ route('attendances.export-recap-excel', ['month' => $month, 'year' => $year, 'department' => $department]) }}"
                       class="inline-flex items-center gap-1.5 rounded-md bg-green-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-green-500">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        Download Excel
                    </a>
                </div>
            </div>
        </div>

        {{-- ─── FILTER FORM ─── --}}
        <div class="bg-gray-50 px-4 py-4 sm:px-6">
            <form method="GET" action="{{ route('attendances.recap') }}" class="flex flex-wrap items-end gap-3">
                {{-- Bulan --}}
                <div>
                    <label for="month" class="block text-xs font-medium text-gray-600 mb-1">Bulan</label>
                    <select id="month" name="month"
                        class="rounded-md border-0 py-1.5 text-sm text-gray-900 ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-indigo-600">
                        @foreach(range(1, 12) as $m)
                            <option value="{{ $m }}" @selected($m == $month)>
                                {{ \Carbon\Carbon::create(null, $m)->translatedFormat('F') }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Tahun --}}
                <div>
                    <label for="year" class="block text-xs font-medium text-gray-600 mb-1">Tahun</label>
                    <select id="year" name="year"
                        class="rounded-md border-0 py-1.5 text-sm text-gray-900 ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-indigo-600">
                        @foreach(range(now()->year - 3, now()->year + 1) as $y)
                            <option value="{{ $y }}" @selected($y == $year)>{{ $y }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Divisi --}}
                <div>
                    <label for="department" class="block text-xs font-medium text-gray-600 mb-1">Divisi</label>
                    <select id="department" name="department"
                        class="rounded-md border-0 py-1.5 text-sm text-gray-900 ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-indigo-600">
                        <option value="">Semua Divisi</option>
                        @foreach($departments as $dept)
                            <option value="{{ $dept }}" @selected($dept == $department)>{{ $dept }}</option>
                        @endforeach
                    </select>
                </div>

                <button type="submit"
                    class="inline-flex items-center gap-1.5 rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 4a1 1 0 011-1h16a1 1 0 010 2H4a1 1 0 01-1-1zm3 4a1 1 0 011-1h10a1 1 0 010 2H7a1 1 0 01-1-1zm4 4a1 1 0 011-1h4a1 1 0 010 2h-4a1 1 0 01-1-1z"/>
                    </svg>
                    Tampilkan
                </button>
            </form>
        </div>
    </div>

    {{-- ─── SUMMARY CARDS ─── --}}
    <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 xl:grid-cols-6">
        <div class="rounded-lg bg-white p-4 shadow-sm border border-green-100">
            <div class="flex items-center justify-between">
                <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">Hadir</p>
                <span class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-green-100">
                    <svg class="h-4 w-4 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                </span>
            </div>
            <p class="mt-3 text-2xl font-bold text-green-700">{{ $summary['total_present'] }}</p>
        </div>

        <div class="rounded-lg bg-white p-4 shadow-sm border border-yellow-100">
            <div class="flex items-center justify-between">
                <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">Terlambat</p>
                <span class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-yellow-100">
                    <svg class="h-4 w-4 text-yellow-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </span>
            </div>
            <p class="mt-3 text-2xl font-bold text-yellow-700">{{ $summary['total_late'] }}</p>
        </div>

        <div class="rounded-lg bg-white p-4 shadow-sm border border-red-100">
            <div class="flex items-center justify-between">
                <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">Absen</p>
                <span class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-red-100">
                    <svg class="h-4 w-4 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </span>
            </div>
            <p class="mt-3 text-2xl font-bold text-red-700">{{ $summary['total_absent'] }}</p>
        </div>

        <div class="rounded-lg bg-white p-4 shadow-sm border border-blue-100">
            <div class="flex items-center justify-between">
                <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">Cuti</p>
                <span class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-blue-100">
                    <svg class="h-4 w-4 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                </span>
            </div>
            <p class="mt-3 text-2xl font-bold text-blue-700">{{ $summary['total_leave'] }}</p>
        </div>

        <div class="rounded-lg bg-white p-4 shadow-sm border border-purple-100">
            <div class="flex items-center justify-between">
                <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">Sakit</p>
                <span class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-purple-100">
                    <svg class="h-4 w-4 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                    </svg>
                </span>
            </div>
            <p class="mt-3 text-2xl font-bold text-purple-700">{{ $summary['total_sick'] }}</p>
        </div>

        <div class="rounded-lg bg-white p-4 shadow-sm border border-indigo-100">
            <div class="flex items-center justify-between">
                <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">Total Jam</p>
                <span class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-indigo-100">
                    <svg class="h-4 w-4 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </span>
            </div>
            <p class="mt-3 text-2xl font-bold text-indigo-700">{{ number_format($summary['total_hours'], 1) }}<span class="text-sm font-normal text-gray-500 ml-1">jam</span></p>
        </div>
    </div>

    {{-- ─── TABEL REKAP ─── --}}
    <div class="bg-white shadow sm:rounded-lg overflow-hidden">
        {{-- Print header (only shows when printing) --}}
        <div class="hidden print:block px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-bold text-gray-900">Rekap Absensi Karyawan</h2>
            <p class="text-sm text-gray-600">
                Periode: {{ \Carbon\Carbon::create($year, $month, 1)->translatedFormat('F Y') }}
                @if($department) &mdash; Divisi: {{ $department }} @endif
                &mdash; Hari Kerja: {{ $workDays }} hari
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="py-3 px-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">No</th>
                        <th class="py-3 px-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Karyawan</th>
                        <th class="py-3 px-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Divisi</th>
                        <th class="py-3 px-4 text-center text-xs font-semibold text-green-700 uppercase tracking-wide">Hadir</th>
                        <th class="py-3 px-4 text-center text-xs font-semibold text-yellow-700 uppercase tracking-wide">Terlambat</th>
                        <th class="py-3 px-4 text-center text-xs font-semibold text-red-700 uppercase tracking-wide">Absen</th>
                        <th class="py-3 px-4 text-center text-xs font-semibold text-blue-700 uppercase tracking-wide">Cuti</th>
                        <th class="py-3 px-4 text-center text-xs font-semibold text-purple-700 uppercase tracking-wide">Sakit</th>
                        <th class="py-3 px-4 text-center text-xs font-semibold text-gray-500 uppercase tracking-wide">Total Hari</th>
                        <th class="py-3 px-4 text-center text-xs font-semibold text-indigo-700 uppercase tracking-wide">Jam Kerja</th>
                        <th class="py-3 px-4 text-center text-xs font-semibold text-gray-500 uppercase tracking-wide no-print">Kehadiran</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 bg-white">
                    @forelse($recapData as $i => $row)
                    @php
                        $attendanceRate = $workDays > 0
                            ? round((($row['present'] + $row['late']) / $workDays) * 100)
                            : 0;
                        $rateColor = $attendanceRate >= 90 ? 'bg-green-500' : ($attendanceRate >= 75 ? 'bg-yellow-400' : 'bg-red-500');
                    @endphp
                    <tr class="hover:bg-gray-50 transition-colors duration-100">
                        {{-- No --}}
                        <td class="py-3 px-4 text-sm text-gray-400 w-10">{{ $loop->iteration }}</td>

                        {{-- Karyawan --}}
                        <td class="py-3 px-4">
                            <div class="flex items-center gap-2.5">
                                <span class="inline-flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-full bg-indigo-100 text-sm font-semibold text-indigo-700">
                                    {{ mb_substr($row['employee']->name, 0, 1) }}
                                </span>
                                <div>
                                    <div class="text-sm font-medium text-gray-900">{{ $row['employee']->name }}</div>
                                    <div class="text-xs text-gray-400">{{ $row['employee']->employee_id }}</div>
                                </div>
                            </div>
                        </td>

                        {{-- Divisi --}}
                        <td class="py-3 px-4 text-sm text-gray-500">{{ $row['employee']->department ?? '-' }}</td>

                        {{-- Hadir --}}
                        <td class="py-3 px-4 text-center">
                            <span class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-green-100 text-sm font-semibold text-green-800">
                                {{ $row['present'] }}
                            </span>
                        </td>

                        {{-- Terlambat --}}
                        <td class="py-3 px-4 text-center">
                            <span class="inline-flex h-7 w-7 items-center justify-center rounded-full {{ $row['late'] > 0 ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-100 text-gray-400' }} text-sm font-semibold">
                                {{ $row['late'] }}
                            </span>
                        </td>

                        {{-- Absen --}}
                        <td class="py-3 px-4 text-center">
                            <span class="inline-flex h-7 w-7 items-center justify-center rounded-full {{ $row['absent'] > 0 ? 'bg-red-100 text-red-800' : 'bg-gray-100 text-gray-400' }} text-sm font-semibold">
                                {{ $row['absent'] }}
                            </span>
                        </td>

                        {{-- Cuti --}}
                        <td class="py-3 px-4 text-center">
                            <span class="inline-flex h-7 w-7 items-center justify-center rounded-full {{ $row['leave'] > 0 ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-400' }} text-sm font-semibold">
                                {{ $row['leave'] }}
                            </span>
                        </td>

                        {{-- Sakit --}}
                        <td class="py-3 px-4 text-center">
                            <span class="inline-flex h-7 w-7 items-center justify-center rounded-full {{ $row['sick'] > 0 ? 'bg-purple-100 text-purple-800' : 'bg-gray-100 text-gray-400' }} text-sm font-semibold">
                                {{ $row['sick'] }}
                            </span>
                        </td>

                        {{-- Total Hari --}}
                        <td class="py-3 px-4 text-center text-sm font-semibold text-gray-700">
                            {{ $row['total_days'] }} <span class="text-xs font-normal text-gray-400">hari</span>
                        </td>

                        {{-- Jam Kerja --}}
                        <td class="py-3 px-4 text-center text-sm font-semibold text-indigo-700">
                            {{ number_format($row['total_hours'], 1) }} <span class="text-xs font-normal text-gray-400">jam</span>
                        </td>

                        {{-- Progress Kehadiran (no print) --}}
                        <td class="py-3 px-4 no-print">
                            <div class="flex items-center gap-2">
                                <div class="flex-1 rounded-full bg-gray-200 h-2 overflow-hidden w-24">
                                    <div class="{{ $rateColor }} h-2 rounded-full transition-all duration-300"
                                         style="width: {{ $attendanceRate }}%"></div>
                                </div>
                                <span class="text-xs font-semibold {{ $attendanceRate >= 90 ? 'text-green-700' : ($attendanceRate >= 75 ? 'text-yellow-700' : 'text-red-700') }}">
                                    {{ $attendanceRate }}%
                                </span>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="11" class="py-10 text-center text-sm text-gray-400">
                            <svg class="mx-auto mb-2 h-10 w-10 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            Tidak ada data karyawan untuk periode ini
                        </td>
                    </tr>
                    @endforelse
                </tbody>

                {{-- TOTAL ROW --}}
                @if($recapData->isNotEmpty())
                <tfoot class="bg-gray-50 border-t-2 border-gray-300">
                    <tr>
                        <td colspan="3" class="py-3 px-4 text-sm font-bold text-gray-700">
                            Total ({{ $recapData->count() }} karyawan)
                        </td>
                        <td class="py-3 px-4 text-center text-sm font-bold text-green-800">{{ $summary['total_present'] }}</td>
                        <td class="py-3 px-4 text-center text-sm font-bold text-yellow-800">{{ $summary['total_late'] }}</td>
                        <td class="py-3 px-4 text-center text-sm font-bold text-red-800">{{ $summary['total_absent'] }}</td>
                        <td class="py-3 px-4 text-center text-sm font-bold text-blue-800">{{ $summary['total_leave'] }}</td>
                        <td class="py-3 px-4 text-center text-sm font-bold text-purple-800">{{ $summary['total_sick'] }}</td>
                        <td class="py-3 px-4 text-center text-sm font-bold text-gray-700">{{ $recapData->sum('total_days') }}</td>
                        <td class="py-3 px-4 text-center text-sm font-bold text-indigo-800">{{ number_format($summary['total_hours'], 1) }}</td>
                        <td class="no-print"></td>
                    </tr>
                </tfoot>
                @endif
            </table>
        </div>
    </div>

</div>
@endsection
