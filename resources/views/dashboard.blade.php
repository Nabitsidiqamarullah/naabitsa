@extends('layouts.app')

@section('header')
<!-- Empty header, we will define our own title inside content -->
@endsection

@section('content')
<div class="mb-6">
    <h2 class="text-2xl font-bold text-gray-800">Dashboard</h2>
</div>

<!-- 4 Cards -->
<div class="grid grid-cols-2 gap-4 sm:gap-6 lg:grid-cols-4">
    @if($isAdmin)
        <!-- Total Karyawan -->
        <a href="{{ route('employees.index') }}" class="block overflow-hidden rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 shadow-lg text-white hover:shadow-xl hover:scale-[1.02] transition-all duration-200 cursor-pointer">
            <div class="p-4 sm:p-5 flex items-start sm:items-center justify-between relative">
                <div class="z-10">
                    <p class="text-xs sm:text-sm font-medium text-indigo-100 truncate">Total Karyawan</p>
                    <div class="text-2xl sm:text-3xl font-bold mt-1">{{ $totalKaryawan }}</div>
                    <p class="text-[10px] sm:text-xs text-indigo-100 mt-2">Karyawan aktif</p>
                </div>
                <div class="p-2 sm:p-3 bg-white/20 rounded-full absolute right-3 top-4 sm:relative sm:top-0 sm:right-0">
                    <svg class="w-6 h-6 sm:w-8 sm:h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                </div>
            </div>
        </a>
        <!-- Hadir Hari Ini -->
        <a href="{{ route('attendances.index') }}" class="block overflow-hidden rounded-xl bg-gradient-to-br from-green-400 to-emerald-600 shadow-lg text-white hover:shadow-xl hover:scale-[1.02] transition-all duration-200 cursor-pointer">
            <div class="p-4 sm:p-5 flex items-start sm:items-center justify-between relative">
                <div class="z-10">
                    <p class="text-xs sm:text-sm font-medium text-green-100 truncate">Hadir Hari Ini</p>
                    <div class="text-2xl sm:text-3xl font-bold mt-1">{{ $hadirHariIni }}</div>
                    <p class="text-[10px] sm:text-xs text-green-100 mt-2">Telah absen masuk</p>
                </div>
                <div class="p-2 sm:p-3 bg-white/20 rounded-full absolute right-3 top-4 sm:relative sm:top-0 sm:right-0">
                    <svg class="w-6 h-6 sm:w-8 sm:h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
            </div>
        </a>
        <!-- Cuti Hari Ini -->
        <a href="{{ route('leaves.index') }}" class="block overflow-hidden rounded-xl bg-gradient-to-br from-yellow-400 to-orange-500 shadow-lg text-white hover:shadow-xl hover:scale-[1.02] transition-all duration-200 cursor-pointer">
            <div class="p-4 sm:p-5 flex items-start sm:items-center justify-between relative">
                <div class="z-10">
                    <p class="text-xs sm:text-sm font-medium text-yellow-100 truncate">Sedang Cuti</p>
                    <div class="text-2xl sm:text-3xl font-bold mt-1">{{ $cutiHariIni }}</div>
                    <p class="text-[10px] sm:text-xs text-yellow-100 mt-2">Hari ini</p>
                </div>
                <div class="p-2 sm:p-3 bg-white/20 rounded-full absolute right-3 top-4 sm:relative sm:top-0 sm:right-0">
                    <svg class="w-6 h-6 sm:w-8 sm:h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
            </div>
        </a>
        <!-- Pelamar Masuk -->
        <a href="{{ route('applications.index') }}" class="block overflow-hidden rounded-xl bg-gradient-to-br from-blue-400 to-cyan-600 shadow-lg text-white hover:shadow-xl hover:scale-[1.02] transition-all duration-200 cursor-pointer">
            <div class="p-4 sm:p-5 flex items-start sm:items-center justify-between relative">
                <div class="z-10">
                    <p class="text-xs sm:text-sm font-medium text-blue-100 truncate">Pelamar Baru</p>
                    <div class="text-2xl sm:text-3xl font-bold mt-1">{{ $pelamarMasuk }}</div>
                    <p class="text-[10px] sm:text-xs text-blue-100 mt-2">Menunggu review</p>
                </div>
                <div class="p-2 sm:p-3 bg-white/20 rounded-full absolute right-3 top-4 sm:relative sm:top-0 sm:right-0">
                    <svg class="w-6 h-6 sm:w-8 sm:h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                </div>
            </div>
        </a>
    @else
        <!-- Sisa Cuti -->
        <div class="overflow-hidden rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 shadow-lg text-white">
            <div class="p-4 sm:p-5 flex items-start sm:items-center justify-between relative">
                <div class="z-10">
                    <p class="text-xs sm:text-sm font-medium text-indigo-100 truncate">Sisa Cuti</p>
                    <div class="text-2xl sm:text-3xl font-bold mt-1">{{ $sisaCuti }}</div>
                    <p class="text-[10px] sm:text-xs text-indigo-100 mt-2">Hari tersedia</p>
                </div>
                <div class="p-2 sm:p-3 bg-white/20 rounded-full absolute right-3 top-4 sm:relative sm:top-0 sm:right-0">
                    <svg class="w-6 h-6 sm:w-8 sm:h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                </div>
            </div>
        </div>
        <!-- Menunggu Karyawan -->
        <a href="{{ route('leaves.mine', ['status' => 'pending']) }}" class="block overflow-hidden rounded-xl bg-gradient-to-br from-orange-400 to-red-500 shadow-lg text-white hover:shadow-xl hover:scale-[1.02] transition-all duration-200 cursor-pointer">
            <div class="p-4 sm:p-5 flex items-start sm:items-center justify-between relative">
                <div class="z-10">
                    <p class="text-xs sm:text-sm font-medium text-orange-100 truncate">Menunggu</p>
                    <div class="text-2xl sm:text-3xl font-bold mt-1">{{ $menunggu }}</div>
                    <p class="text-[10px] sm:text-xs text-orange-100 mt-2">Pengajuan diproses</p>
                </div>
                <div class="p-2 sm:p-3 bg-white/20 rounded-full absolute right-3 top-4 sm:relative sm:top-0 sm:right-0">
                    <svg class="w-6 h-6 sm:w-8 sm:h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
            </div>
        </a>
        <!-- Disetujui (Karyawan) -->
        <a href="{{ route('leaves.mine', ['status' => 'approved']) }}" class="block overflow-hidden rounded-xl bg-gradient-to-br from-teal-400 to-cyan-500 shadow-lg text-white hover:shadow-xl hover:scale-[1.02] transition-all duration-200 cursor-pointer">
            <div class="p-4 sm:p-5 flex items-start sm:items-center justify-between relative">
                <div class="z-10">
                    <p class="text-xs sm:text-sm font-medium text-teal-100 truncate">Disetujui</p>
                    <div class="text-2xl sm:text-3xl font-bold mt-1">{{ $disetujui }}</div>
                    <p class="text-[10px] sm:text-xs text-teal-100 mt-2">Riwayat disetujui</p>
                </div>
                <div class="p-2 sm:p-3 bg-white/20 rounded-full absolute right-3 top-4 sm:relative sm:top-0 sm:right-0">
                    <svg class="w-6 h-6 sm:w-8 sm:h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                </div>
            </div>
        </a>
        <!-- Ditolak (Karyawan) -->
        <a href="{{ route('leaves.mine', ['status' => 'rejected']) }}" class="block overflow-hidden rounded-xl bg-gradient-to-br from-pink-400 to-rose-500 shadow-lg text-white hover:shadow-xl hover:scale-[1.02] transition-all duration-200 cursor-pointer">
            <div class="p-4 sm:p-5 flex items-start sm:items-center justify-between relative">
                <div class="z-10">
                    <p class="text-xs sm:text-sm font-medium text-pink-100 truncate">Ditolak</p>
                    <div class="text-2xl sm:text-3xl font-bold mt-1">{{ $ditolak }}</div>
                    <p class="text-[10px] sm:text-xs text-pink-100 mt-2">Riwayat ditolak</p>
                </div>
                <div class="p-2 sm:p-3 bg-white/20 rounded-full absolute right-3 top-4 sm:relative sm:top-0 sm:right-0">
                    <svg class="w-6 h-6 sm:w-8 sm:h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </div>
            </div>
        </a>
    @endif
</div>

<!-- Lower Section -->
@if($isAdmin)
    <div class="mt-8 grid grid-cols-1 gap-6 lg:grid-cols-2">
        <!-- Kolom Kiri: Karyawan Terbaru -->
        <div class="overflow-hidden rounded-xl bg-white shadow-sm border border-gray-100">
            <div class="p-6 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
                <div class="flex items-center">
                    <svg class="w-5 h-5 text-indigo-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    <h3 class="text-lg font-bold text-gray-800">Karyawan Terbaru</h3>
                </div>
                <a href="{{ route('employees.index') }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-800 hover:underline">Lihat Semua &rarr;</a>
            </div>
            <div class="p-0 overflow-x-auto">
                <table class="w-full text-sm text-left whitespace-nowrap sm:whitespace-normal">
                    <thead class="bg-gray-50 text-gray-500 uppercase text-xs">
                        <tr>
                            <th class="px-6 py-3 font-semibold">Nama</th>
                            <th class="px-6 py-3 font-semibold">Departemen</th>
                            <th class="px-6 py-3 font-semibold">Posisi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($karyawanTerbaru as $emp)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4 font-medium text-gray-900">{{ $emp->name }}</td>
                            <td class="px-6 py-4 text-gray-600">{{ $emp->department }}</td>
                            <td class="px-6 py-4 text-gray-600">
                                <span class="inline-flex rounded-full bg-indigo-50 px-2.5 py-0.5 text-xs font-medium text-indigo-700">{{ $emp->position }}</span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="px-6 py-8 text-center text-gray-500 italic">Belum ada data karyawan.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Kolom Kanan: Kehadiran Hari Ini -->
        <div class="overflow-hidden rounded-xl bg-white shadow-sm border border-gray-100">
            <div class="p-6 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
                <div class="flex items-center">
                    <svg class="w-5 h-5 text-green-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <h3 class="text-lg font-bold text-gray-800">Kehadiran Hari Ini</h3>
                </div>
                <a href="{{ route('attendances.index') }}" class="text-sm font-medium text-green-600 hover:text-green-800 hover:underline">Lihat Detail &rarr;</a>
            </div>
            <div class="p-0 overflow-x-auto">
                <table class="w-full text-sm text-left whitespace-nowrap sm:whitespace-normal">
                    <thead class="bg-gray-50 text-gray-500 uppercase text-xs">
                        <tr>
                            <th class="px-6 py-3 font-semibold">Nama</th>
                            <th class="px-6 py-3 font-semibold">Jam Masuk</th>
                            <th class="px-6 py-3 font-semibold">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($absenHariIni as $absen)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4 font-medium text-gray-900">{{ $absen->employee->name ?? 'Unknown' }}</td>
                            <td class="px-6 py-4 text-gray-600 font-mono">{{ \Carbon\Carbon::parse($absen->clock_in)->format('H:i') }}</td>
                            <td class="px-6 py-4">
                                <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-medium 
                                    {{ $absen->status === 'present' ? 'bg-green-100 text-green-800' : '' }}
                                    {{ $absen->status === 'late' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                    {{ $absen->status === 'absent' ? 'bg-red-100 text-red-800' : '' }}
                                ">{{ $absen->status === 'present' ? 'Hadir' : ($absen->status === 'late' ? 'Terlambat' : 'Tidak Hadir') }}</span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="px-6 py-8 text-center text-gray-500 italic">Belum ada karyawan yang absen hari ini.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@else
    <div class="mt-8 grid grid-cols-1 gap-6 lg:grid-cols-3">
        <!-- Chart (Hanya Karyawan) -->
        <div class="lg:col-span-2 overflow-hidden rounded-xl bg-white shadow-lg border border-gray-100">
            <div class="p-6">
                <div class="flex items-center mb-6">
                    <svg class="w-5 h-5 text-indigo-600 mr-2" fill="currentColor" viewBox="0 0 20 20"><path d="M2 10a8 8 0 018-8v8h8a8 8 0 11-16 0z"></path><path d="M12 2.252A8.014 8.014 0 0117.748 8H12V2.252z"></path></svg>
                    <h3 class="text-lg font-bold text-gray-800">Statistik Pengajuan Cuti</h3>
                </div>
                <div class="relative h-64 flex items-center justify-center">
                    <canvas id="leaveChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Profile Card (Hanya Karyawan) -->
        <div class="overflow-hidden rounded-xl bg-white shadow-lg border border-gray-100">
            <div class="p-6 text-center">
                @php
                    $initials = 'A';
                    if($employee) {
                        $initials = strtoupper(substr($employee->name, 0, 1));
                    } elseif(auth()->user()) {
                        $initials = strtoupper(substr(auth()->user()->name, 0, 1));
                    }
                @endphp
                <div class="w-24 h-24 mx-auto rounded-full bg-gradient-to-r from-indigo-500 to-purple-600 flex items-center justify-center text-4xl font-bold text-white mb-4 shadow-md">
                    {{ $initials }}
                </div>
                
                <h3 class="text-xl font-bold text-gray-900">{{ $employee ? $employee->name : auth()->user()->name }}</h3>
                <p class="text-sm text-gray-500 mb-6">{{ $employee ? $employee->position : 'Karyawan' }}</p>
                
                <div class="space-y-3">
                    <a href="{{ route('leaves.create') }}" class="w-full flex items-center justify-center px-4 py-2 border border-transparent rounded-full shadow-sm text-sm font-medium text-white bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                        Ajukan Cuti Baru
                    </a>
                    <a href="{{ route('overtimes.create') }}" class="w-full flex items-center justify-center px-4 py-2 border border-transparent rounded-full shadow-sm text-sm font-medium text-white bg-gradient-to-r from-teal-400 to-cyan-500 hover:from-teal-500 hover:to-cyan-600">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Ajukan Lembur Baru
                    </a>
                    <div class="grid grid-cols-2 gap-3 pt-2">
                        <a href="{{ route('leaves.mine') }}" class="w-full flex items-center justify-center px-2 py-2 border border-gray-300 rounded-lg shadow-sm text-xs font-medium text-gray-700 bg-white hover:bg-gray-50">
                            <svg class="w-3.5 h-3.5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            Riwayat Cuti
                        </a>
                        <a href="{{ route('overtimes.mine') }}" class="w-full flex items-center justify-center px-2 py-2 border border-gray-300 rounded-lg shadow-sm text-xs font-medium text-gray-700 bg-white hover:bg-gray-50">
                            <svg class="w-3.5 h-3.5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            Riwayat Lembur
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endif

@push('scripts')
@if(!$isAdmin)
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var ctx = document.getElementById('leaveChart').getContext('2d');
        var chartData = @json($chartData);
        
        var total = chartData.data.reduce((a, b) => a + b, 0);
        var bgColors = [];
        
        if (total === 0) {
            chartData.labels = ['Belum ada pengajuan'];
            chartData.data = [1];
            bgColors = ['#e5e7eb']; // gray-200
        } else {
            bgColors = [
                '#14b8a6', // teal-500 for Disetujui
                '#f59e0b', // amber-500 for Menunggu
                '#ef4444'  // red-500 for Ditolak
            ];
        }
        
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: chartData.labels,
                datasets: [{
                    data: chartData.data,
                    backgroundColor: bgColors,
                    borderWidth: 0,
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '70%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 20,
                            usePointStyle: true,
                            pointStyle: 'circle',
                            font: {
                                size: 12,
                                family: "'Inter', sans-serif"
                            }
                        }
                    }
                }
            }
        });
    });
</script>
@endif
@endpush
@endsection