<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'SIMSDM Dthree') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Styles / Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="antialiased">
    <!-- Navbar -->
    <nav class="bg-white shadow">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex">
                    <div class="flex-shrink-0 flex items-center">
                        <h1 class="text-2xl font-bold text-indigo-600">SIMSDM Dthree</h1>
                    </div>
                </div>
                <div class="flex items-center">
                    @if (Route::has('login'))
                    <div class="space-x-4">
                        @auth
                        <a href="{{ url('/dashboard') }}" class="text-sm font-medium text-gray-700 hover:text-gray-900">Dashboard</a>
                        @else
                        <a href="{{ route('login') }}" class="text-sm font-medium text-gray-700 hover:text-gray-900">Masuk</a>
                        @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700">Daftar</a>
                        @endif
                        @endauth
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="relative bg-gradient-to-tr from-indigo-50/70 via-white to-purple-50/50 overflow-hidden py-16 lg:py-24 border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <!-- Left Column (Text & CTA) -->
                <div class="z-10">
                    <div class="inline-flex items-center space-x-2 bg-indigo-50 border border-indigo-100 rounded-full px-3 py-1 text-xs font-semibold text-indigo-700 mb-6">
                        <span class="flex h-2 w-2 rounded-full bg-indigo-600 animate-pulse"></span>
                        <span>SIMSDM v2.0 Active</span>
                    </div>
                    <h1 class="text-4xl tracking-tight font-extrabold text-gray-900 sm:text-5xl md:text-6xl leading-tight">
                        <span class="block">Sistem Manajemen</span>
                        <span class="block text-indigo-600 bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">Sumber Daya Manusia</span>
                    </h1>
                    <p class="mt-4 text-base text-gray-500 sm:text-lg sm:max-w-xl md:text-xl">
                        Kelola karyawan, absensi geolokasi, pengajuan cuti & lembur, dan rekrutmen perusahaan secara digital dan efisien dalam satu sistem terintegrasi.
                    </p>
                    <div class="mt-8 sm:flex sm:justify-start space-y-3 sm:space-y-0 sm:space-x-4">
                        <div class="rounded-md shadow">
                            <a href="{{ route('login') }}" class="w-full flex items-center justify-center px-8 py-4 border border-transparent text-base font-medium rounded-xl text-white bg-indigo-600 hover:bg-indigo-700 transition-colors shadow-lg shadow-indigo-600/20">
                                Mulai Sekarang
                            </a>
                        </div>
                        <div>
                            <a href="#features" class="w-full flex items-center justify-center px-8 py-4 border border-gray-200 text-base font-medium rounded-xl text-indigo-700 bg-white hover:bg-gray-50 transition-colors border-indigo-100 hover:shadow-md">
                                Pelajari Lebih Lanjut
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Right Column (Stunning Dashboard Preview & Floating Glassmorphism Cards) -->
                <div class="relative flex justify-center lg:justify-end pt-8 lg:pt-0">
                    <!-- Decorative Radial Gradient Background -->
                    <div class="absolute -inset-4 bg-gradient-to-tr from-indigo-500 to-purple-500 rounded-3xl opacity-20 blur-2xl -z-10 animate-pulse"></div>

                    <!-- Main SaaS Mockup Card -->
                    <div class="w-full max-w-xl bg-white/90 backdrop-blur-xl border border-white/60 rounded-2xl shadow-2xl p-6 relative overflow-hidden">
                        <!-- Card Header Mockup -->
                        <div class="flex items-center justify-between border-b border-gray-100 pb-4 mb-6">
                            <div class="flex items-center space-x-2">
                                <div class="w-3 h-3 bg-red-400 rounded-full"></div>
                                <div class="w-3 h-3 bg-yellow-400 rounded-full"></div>
                                <div class="w-3 h-3 bg-green-400 rounded-full"></div>
                                <span class="text-xs font-mono text-gray-400 ml-4">admin.simsdm.dthree</span>
                            </div>
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-medium bg-green-50 text-green-700 border border-green-200">System Online</span>
                        </div>

                        <!-- Grid Stats Mockup -->
                        <div class="grid grid-cols-2 gap-4 mb-6">
                            <div class="bg-gradient-to-br from-indigo-50 to-indigo-100/50 p-4 rounded-xl border border-indigo-100/30">
                                <span class="text-xs font-medium text-indigo-600/80 uppercase tracking-wider block">Karyawan Aktif</span>
                                <span class="text-2xl font-bold text-gray-800 mt-1 block">154 Orang</span>
                                <span class="text-[10px] text-green-600 mt-1 block">&uarr; 12 bulan ini</span>
                            </div>
                            <div class="bg-gradient-to-br from-emerald-50 to-emerald-100/50 p-4 rounded-xl border border-emerald-100/30">
                                <span class="text-xs font-medium text-emerald-600/80 uppercase tracking-wider block">Hadir Hari Ini</span>
                                <span class="text-2xl font-bold text-gray-800 mt-1 block">94.2%</span>
                                <span class="text-[10px] text-gray-500 mt-1 block">145 Tepat Waktu</span>
                            </div>
                        </div>

                        <!-- Floating Live Feed Mockup -->
                        <div class="space-y-3">
                            <div class="flex items-center justify-between bg-white border border-gray-100 p-3.5 rounded-xl shadow-sm hover:translate-x-1 transition-transform">
                                <div class="flex items-center">
                                    <div class="w-8 h-8 rounded-full bg-indigo-500 text-white flex items-center justify-center font-bold text-xs">
                                        AM
                                    </div>
                                    <div class="ml-3">
                                        <p class="text-xs font-bold text-gray-800">Amarullah</p>
                                        <p class="text-[10px] text-gray-500">Marketing &bull; Clock In 07:54</p>
                                    </div>
                                </div>
                                <span class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-semibold bg-green-100 text-green-700">Tepat Waktu</span>
                            </div>
                            <div class="flex items-center justify-between bg-white border border-gray-100 p-3.5 rounded-xl shadow-sm hover:translate-x-1 transition-transform">
                                <div class="flex items-center">
                                    <div class="w-8 h-8 rounded-full bg-purple-500 text-white flex items-center justify-center font-bold text-xs">
                                        SF
                                    </div>
                                    <div class="ml-3">
                                        <p class="text-xs font-bold text-gray-800">Siti Fatimah</p>
                                        <p class="text-[10px] text-gray-500">Pengajuan Cuti Tahunan &bull; 3 Hari</p>
                                    </div>
                                </div>
                                <span class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-semibold bg-yellow-100 text-yellow-700">Menunggu</span>
                            </div>
                        </div>
                    </div>

                    <!-- Stunning Floating Accent Cards (Pure Modern SaaS Design) -->
                    <!-- Active Recruitment Card -->
                    <div class="absolute -bottom-6 -left-6 bg-white border border-gray-100 p-4 rounded-xl shadow-xl max-w-[180px] hidden sm:block animate-bounce" style="animation-duration: 6s;">
                        <div class="flex items-center space-x-2">
                            <span class="p-1.5 bg-purple-100 text-purple-600 rounded-lg">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            </span>
                            <span class="text-xs font-bold text-gray-800">Lowongan Kerja</span>
                        </div>
                        <p class="text-[10px] text-gray-500 mt-2">5 Posisi Sedang Aktif Menerima Pelamar</p>
                    </div>

                    <!-- Geolocated Verification Card -->
                    <div class="absolute -top-6 -right-6 bg-white border border-gray-100 p-4 rounded-xl shadow-xl max-w-[190px] hidden sm:block animate-bounce" style="animation-duration: 8s;">
                        <div class="flex items-center space-x-2">
                            <span class="p-1.5 bg-green-100 text-green-600 rounded-lg">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
                            </span>
                            <span class="text-xs font-bold text-gray-800">Geolokasi Terverifikasi</span>
                        </div>
                        <p class="text-[10px] text-gray-500 mt-2">Batas radius kehadiran tervalidasi instan.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Features Section -->
    <div id="features" class="py-12 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h2 class="text-3xl font-extrabold text-gray-900 sm:text-4xl">
                    Fitur Lengkap untuk Kebutuhan HR
                </h2>
                <p class="mt-4 max-w-2xl text-xl text-gray-500 mx-auto">
                    Semua yang Anda butuhkan untuk mengelola sumber daya manusia dalam satu platform.
                </p>
            </div>

            <div class="mt-16 grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-3">
                <!-- Employee Management -->
                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="w-12 h-12 bg-indigo-100 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                </svg>
                            </div>
                            <h3 class="ml-4 text-lg font-medium text-gray-900">Manajemen Karyawan</h3>
                        </div>
                        <p class="mt-4 text-base text-gray-500">
                            Kelola data karyawan dengan mudah, termasuk informasi pribadi, kontrak, dan dokumen penting.
                        </p>
                    </div>
                </div>

                <!-- Absensi -->
                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <h3 class="ml-4 text-lg font-medium text-gray-900">Absensi Digital</h3>
                        </div>
                        <p class="mt-4 text-base text-gray-500">
                            Sistem absensi modern dengan fitur lokasi dan laporan real-time untuk monitoring kehadiran.
                        </p>
                    </div>
                </div>

                <!-- Lembur Management -->
                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <h3 class="ml-4 text-lg font-medium text-gray-900">Manajemen Lembur</h3>
                        </div>
                        <p class="mt-4 text-base text-gray-500">
                            Fasilitas pengajuan lembur yang terintegrasi dengan perhitungan upah otomatis dan fitur persetujuan bertingkat.
                        </p>
                    </div>
                </div>

                <!-- Cuti Management -->
                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <h3 class="ml-4 text-lg font-medium text-gray-900">Manajemen Cuti</h3>
                        </div>
                        <p class="mt-4 text-base text-gray-500">
                            Kelola pengajuan dan persetujuan cuti dengan sistem yang terstruktur.
                        </p>
                    </div>
                </div>

                <!-- Rekrutmen -->
                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <h3 class="ml-4 text-lg font-medium text-gray-900">Rekrutmen</h3>
                        </div>
                        <p class="mt-4 text-base text-gray-500">
                            Portal lowongan kerja dan manajemen pelamar yang terintegrasi.
                        </p>
                    </div>
                </div>

                <!-- Reports -->
                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                            </div>
                            <h3 class="ml-4 text-lg font-medium text-gray-900">Laporan & Analitik</h3>
                        </div>
                        <p class="mt-4 text-base text-gray-500">
                            Dapatkan insight dengan laporan dan analitik yang komprehensif.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ============================
         SECTION LOWONGAN KERJA
    ============================= -->
    <div id="lowongan" class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-extrabold text-gray-900 sm:text-4xl">
                    Lowongan Kerja Tersedia
                </h2>
                <p class="mt-4 max-w-2xl text-xl text-gray-500 mx-auto">
                    Bergabunglah bersama tim PT Dthree Sukses Mulia dan kembangkan karir Anda bersama kami.
                </p>
            </div>

            @if(isset($vacancies) && $vacancies->count() > 0)
                <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach($vacancies as $vacancy)
                    <div class="bg-white border border-gray-200 rounded-xl shadow-sm hover:shadow-md transition-shadow duration-200 overflow-hidden flex flex-col">
                        <div class="bg-indigo-50 px-6 py-4 border-b border-indigo-100">
                            <div class="flex items-start justify-between">
                                <div>
                                    <h3 class="text-lg font-bold text-indigo-700">{{ $vacancy->title }}</h3>
                                    <p class="text-sm text-gray-500 mt-1">{{ $vacancy->department }}</p>
                                </div>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">Buka</span>
                            </div>
                        </div>
                        <div class="px-6 py-4 flex-1 space-y-3">
                            <div class="flex items-center text-sm text-gray-600">
                                <svg class="w-4 h-4 mr-2 text-indigo-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                {{ $vacancy->position }} &bull; {{ ucfirst(str_replace('_', ' ', $vacancy->employment_type)) }}
                            </div>
                            @if($vacancy->salary_min && $vacancy->salary_max)
                            <div class="flex items-center text-sm text-gray-600">
                                <svg class="w-4 h-4 mr-2 text-green-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                Rp {{ number_format($vacancy->salary_min, 0, ',', '.') }} – Rp {{ number_format($vacancy->salary_max, 0, ',', '.') }}
                            </div>
                            @endif
                            <div class="flex items-center text-sm text-gray-600">
                                <svg class="w-4 h-4 mr-2 text-blue-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                {{ $vacancy->quota }} posisi tersedia
                            </div>
                            <div class="flex items-center text-sm text-gray-600">
                                <svg class="w-4 h-4 mr-2 text-red-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                Tutup: {{ $vacancy->end_date->format('d M Y') }}
                            </div>
                            @if($vacancy->description)
                            <p class="text-sm text-gray-500">{{ Str::limit($vacancy->description, 100) }}</p>
                            @endif
                        </div>
                        <div class="px-6 py-4 bg-gray-50 border-t border-gray-100">
                            <a href="{{ route('public.apply', $vacancy) }}"
                               class="w-full inline-flex items-center justify-center px-4 py-2 border border-transparent text-sm font-medium rounded-lg text-white bg-indigo-600 hover:bg-indigo-700 transition-colors duration-150">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                Lamar Sekarang
                            </a>
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-16 bg-gray-50 rounded-2xl">
                    <svg class="mx-auto h-16 w-16 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    <h3 class="mt-4 text-lg font-semibold text-gray-700">Belum ada lowongan tersedia</h3>
                    <p class="mt-2 text-gray-400">Pantau terus halaman ini untuk informasi lowongan terbaru.</p>
                </div>
            @endif
        </div>
    </div>

    <!-- CTA Section -->
    <div class="bg-indigo-700">
        <div class="max-w-2xl mx-auto text-center py-16 px-4 sm:py-20 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-extrabold text-white sm:text-4xl">
                <span class="block">Akses Portal Karyawan</span>
                <span class="block">PT Dthree Sukses Mulia</span>
            </h2>
            <p class="mt-4 text-lg leading-6 text-indigo-200">
                Kelola data kehadiran, pengajuan cuti, dan administrasi kepegawaian Anda melalui sistem terintegrasi ini.
            </p>
            <a href="{{ route('login') }}" class="mt-8 w-full inline-flex items-center justify-center px-5 py-3 border border-transparent text-base font-medium rounded-md text-indigo-600 bg-white hover:bg-indigo-50 sm:w-auto">
                Masuk Sekarang
            </a>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-gray-50">
        <div class="max-w-5xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Company Info -->
                <div class="space-y-8">
                    <h3 class="text-2xl font-bold text-indigo-600">SIMSDM Dthree</h3>
                    <p class="text-gray-500 text-base">
                        Sistem manajemen sumber daya manusia PT Dthree Sukses Mulia
                    </p>
                    <div class="flex space-x-6">
                        <a href="#" class="text-gray-400 hover:text-gray-500">
                            <span class="sr-only">Facebook</span>
                            <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path fill-rule="evenodd" d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z" clip-rule="evenodd" />
                            </svg>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-gray-500">
                            <span class="sr-only">Instagram</span>
                            <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path fill-rule="evenodd" d="M12.315 2c2.43 0 2.784.013 3.808.06 1.064.049 1.791.218 2.427.465a4.902 4.902 0 011.772 1.153 4.902 4.902 0 011.153 1.772c.247.636.416 1.363.465 2.427.048 1.067.06 1.407.06 4.123v.08c0 2.643-.012 2.987-.06 4.043-.049 1.064-.218 1.791-.465 2.427a4.902 4.902 0 01-1.153 1.772 4.902 4.902 0 01-1.772 1.153c-.636.247-1.363.416-2.427.465-1.067.048-1.407.06-4.123.06h-.08c-2.643 0-2.987-.012-4.043-.06-1.064-.049-1.791-.218-2.427-.465a4.902 4.902 0 01-1.772-1.153 4.902 4.902 0 01-1.153-1.772c-.247-.636-.416-1.363-.465-2.427-.047-1.024-.06-1.379-.06-3.808v-.63c0-2.43.013-2.784.06-3.808.049-1.064.218-1.791.465-2.427a4.902 4.902 0 011.153-1.772A4.902 4.902 0 015.45 2.525c.636-.247 1.363-.416 2.427-.465C8.901 2.013 9.256 2 11.685 2h.63zm-.081 1.802h-.468c-2.456 0-2.784.011-3.807.058-.975.045-1.504.207-1.857.344-.467.182-.8.398-1.15.748-.35.35-.566.683-.748 1.15-.137.353-.3.882-.344 1.857-.047 1.023-.058 1.351-.058 3.807v.468c0 2.456.011 2.784.058 3.807.045.975.207 1.504.344 1.857.182.466.399.8.748 1.15.35.35.683.566 1.15.748.353.137.882.3 1.857.344 1.054.048 1.37.058 4.041.058h.08c2.597 0 2.917-.01 3.96-.058.976-.045 1.505-.207 1.858-.344.466-.182.8-.398 1.15-.748.35-.35.566-.683.748-1.15.137-.353.3-.882.344-1.857.048-1.055.058-1.37.058-4.041v-.08c0-2.597-.01-2.917-.058-3.96-.045-.976-.207-1.505-.344-1.858a3.097 3.097 0 00-.748-1.15 3.098 3.098 0 00-1.15-.748c-.353-.137-.882-.3-1.857-.344-1.023-.047-1.351-.058-3.807-.058zM12 6.865a5.135 5.135 0 110 10.27 5.135 5.135 0 010-10.27zm0 1.802a3.333 3.333 0 100 6.666 3.333 3.333 0 000-6.666zm5.338-3.205a1.2 1.2 0 110 2.4 1.2 1.2 0 010-2.4z" clip-rule="evenodd" />
                            </svg>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-gray-500">
                            <span class="sr-only">Twitter</span>
                            <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M8.29 20.251c7.547 0 11.675-6.253 11.675-11.675 0-.178 0-.355-.012-.53A8.348 8.348 0 0022 5.92a8.19 8.19 0 01-2.357.646 4.118 4.118 0 001.804-2.27 8.224 8.224 0 01-2.605.996 4.107 4.107 0 00-6.993 3.743 11.65 11.65 0 01-8.457-4.287 4.106 4.106 0 001.27 5.477A4.072 4.072 0 012.8 9.713v.052a4.105 4.105 0 003.292 4.022 4.095 4.095 0 01-1.853.07 4.108 4.108 0 003.834 2.85A8.233 8.233 0 012 18.407a11.616 11.616 0 006.29 1.84" />
                            </svg>
                        </a>
                    </div>
                </div>

                <!-- Links Grid -->
                <div class="mt-12 md:mt-0">
                    <h3 class="text-sm font-semibold text-gray-400 tracking-wider uppercase">Bantuan</h3>
                    <ul role="list" class="mt-4 space-y-4">
                        <li>
                            <a href="#" class="text-base text-gray-500 hover:text-gray-900">
                                Dokumentasi
                            </a>
                        </li>
                        <li>
                            <a href="#" class="text-base text-gray-500 hover:text-gray-900">
                                Panduan
                            </a>
                        </li>
                        <li>
                            <a href="#" class="text-base text-gray-500 hover:text-gray-900">
                                FAQ
                            </a>
                        </li>
                        <li>
                            <a href="#" class="text-base text-gray-500 hover:text-gray-900">
                                Kontak
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="mt-12 border-t border-gray-200 pt-8">
                <div class="flex flex-col md:flex-row justify-between items-center">
                    <p class="text-base text-gray-400">&copy; {{ date('Y') }} PT Dthree Sukses mulia</p>
                    <div class="mt-4 md:mt-0 flex space-x-6">
                        <a href="#" class="text-gray-400 hover:text-gray-500">Kebijakan Privasi</a>
                        <a href="#" class="text-gray-400 hover:text-gray-500">Syarat Layanan</a>
                    </div>
                </div>
            </div>
        </div>
    </footer>
</body>

</html>