<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'SIMSDM Dthree') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Alpine.js CDN -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased" x-data="{ mobileMenuOpen: false }">
    <div class="min-h-screen bg-gray-50">
        
        <!-- Mobile menu backdrop -->
        <div x-show="mobileMenuOpen" 
             class="fixed inset-0 z-40 bg-gray-600 bg-opacity-75 lg:hidden" 
             x-transition:enter="transition-opacity ease-linear duration-300" 
             x-transition:enter-start="opacity-0" 
             x-transition:enter-end="opacity-100" 
             x-transition:leave="transition-opacity ease-linear duration-300" 
             x-transition:leave-start="opacity-100" 
             x-transition:leave-end="opacity-0" 
             @click="mobileMenuOpen = false" style="display: none;"></div>

        <!-- Sidebar -->
        <aside :class="mobileMenuOpen ? 'translate-x-0' : '-translate-x-full'" class="fixed inset-y-0 left-0 z-50 bg-white shadow-lg h-screen w-64 transform transition-transform duration-300 ease-in-out lg:translate-x-0">
            <div class="flex flex-col h-full">
                <!-- Close button for mobile -->
                <div class="absolute top-0 right-0 -mr-12 pt-4 lg:hidden" x-show="mobileMenuOpen" style="display: none;">
                    <button type="button" @click="mobileMenuOpen = false" class="ml-1 flex h-10 w-10 items-center justify-center rounded-full focus:outline-none focus:ring-2 focus:ring-inset focus:ring-white">
                        <span class="sr-only">Tutup sidebar</span>
                        <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                <div class="h-16 flex items-center justify-center border-b border-gray-100">
                    <h1 class="text-2xl font-bold text-indigo-600">SIMSDM Dthree</h1>
                </div>

                <nav class="flex-1 overflow-y-auto py-4">
                    <div class="px-4 space-y-1">
                        
                        <a href="{{ route('dashboard') }}" class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('dashboard') ? 'bg-indigo-50 text-indigo-600' : 'text-gray-700 hover:bg-gray-50' }}">
                            <svg class="mr-3 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                            </svg>
                            Dashboard
                        </a>

                        {{-- AREA SUPER ADMIN (Hanya Super Admin) --}}
                        @if(auth()->user()->role === 'super_admin')
                        <div class="pt-4 pb-2">
                            <p class="px-2 text-xs font-semibold text-gray-400 uppercase tracking-wider">Super Admin Area</p>
                            <a href="{{ route('users.index') }}" class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('users.*') ? 'bg-indigo-50 text-indigo-600' : 'text-gray-700 hover:bg-gray-50' }}">
                                <svg class="mr-3 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                Manajemen Pengguna
                            </a>
                            <a href="{{ route('work-settings.index') }}" class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('work-settings.*') ? 'bg-indigo-50 text-indigo-600' : 'text-gray-700 hover:bg-gray-50' }}">
                                <svg class="mr-3 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                Pengaturan Lokasi/Jam
                            </a>
                        </div>
                        @endif

                        {{-- AREA MANAJEMEN HRD (Admin & Super Admin Bisa Lihat) --}}
                        @if(auth()->user()->role === 'admin' || auth()->user()->role === 'super_admin')
                        <div class="pt-4 pb-2 border-t border-gray-100">
                            <p class="px-2 text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Manajemen HRD</p>
                            
                            {{-- Data Karyawan (Direct Link) --}}
                            <a href="{{ route('employees.index') }}" class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('employees.*') ? 'bg-indigo-50 text-indigo-600' : 'text-gray-700 hover:bg-gray-50' }}">
                                <svg class="mr-3 h-5 w-5 {{ request()->routeIs('employees.*') ? 'text-indigo-600' : 'text-gray-400 group-hover:text-gray-500' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                </svg>
                                Data Karyawan
                            </a>

                            {{-- Absensi Dropdown --}}
                            <div class="mt-1" x-data="{ open: {{ request()->routeIs('attendances.*') ? 'true' : 'false' }} }">
                                <button @click="open = !open" type="button" class="w-full group flex items-center justify-between px-2 py-2 text-sm font-medium rounded-md transition-colors {{ request()->routeIs('attendances.*') ? 'bg-indigo-50/50 text-indigo-600' : 'text-gray-700 hover:bg-gray-50' }}">
                                    <div class="flex items-center">
                                        <svg class="mr-3 h-5 w-5 {{ request()->routeIs('attendances.*') ? 'text-indigo-600' : 'text-gray-400 group-hover:text-gray-500' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                                        </svg>
                                        <span>Absensi</span>
                                    </div>
                                    <svg class="h-4 w-4 transform transition-transform duration-200" :class="open ? 'rotate-180 text-indigo-600' : 'text-gray-400'" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </button>
                                <div x-show="open" 
                                     x-transition:enter="transition ease-out duration-100" 
                                     x-transition:enter-start="transform opacity-0 scale-95" 
                                     x-transition:enter-end="transform opacity-100 scale-100" 
                                     x-transition:leave="transition ease-in duration-75" 
                                     x-transition:leave-start="transform opacity-100 scale-100" 
                                     x-transition:leave-end="transform opacity-0 scale-95" 
                                     class="pl-4 pr-2 mt-1 space-y-1 border-l-2 border-indigo-100 ml-4" 
                                     style="display: none;">
                                    <a href="{{ route('attendances.index') }}" class="group flex items-center py-2 px-3 text-xs font-medium rounded-md transition-all duration-200 {{ request()->routeIs('attendances.index', 'attendances.create', 'attendances.show', 'attendances.edit') ? 'text-indigo-600 bg-indigo-50/50 font-semibold' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50' }}">
                                        Daftar Absensi
                                    </a>
                                    <a href="{{ route('attendances.recap') }}" class="group flex items-center py-2 px-3 text-xs font-medium rounded-md transition-all duration-200 {{ request()->routeIs('attendances.recap') ? 'text-indigo-600 bg-indigo-50/50 font-semibold' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50' }}">
                                        Rekap Absensi
                                    </a>
                                </div>
                            </div>

                            {{-- Persetujuan Dropdown --}}
                            <div class="mt-1" x-data="{ open: {{ request()->routeIs('leaves.*', 'overtimes.*') ? 'true' : 'false' }} }">
                                <button @click="open = !open" type="button" class="w-full group flex items-center justify-between px-2 py-2 text-sm font-medium rounded-md transition-colors {{ request()->routeIs('leaves.*', 'overtimes.*') ? 'bg-indigo-50/50 text-indigo-600' : 'text-gray-700 hover:bg-gray-50' }}">
                                    <div class="flex items-center">
                                        <svg class="mr-3 h-5 w-5 {{ request()->routeIs('leaves.*', 'overtimes.*') ? 'text-indigo-600' : 'text-gray-400 group-hover:text-gray-500' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        <span>Persetujuan</span>
                                    </div>
                                    <svg class="h-4 w-4 transform transition-transform duration-200" :class="open ? 'rotate-180 text-indigo-600' : 'text-gray-400'" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </button>
                                <div x-show="open" 
                                     x-transition:enter="transition ease-out duration-100" 
                                     x-transition:enter-start="transform opacity-0 scale-95" 
                                     x-transition:enter-end="transform opacity-100 scale-100" 
                                     x-transition:leave="transition ease-in duration-75" 
                                     x-transition:leave-start="transform opacity-100 scale-100" 
                                     x-transition:leave-end="transform opacity-0 scale-95" 
                                     class="pl-4 pr-2 mt-1 space-y-1 border-l-2 border-indigo-100 ml-4" 
                                     style="display: none;">
                                    <a href="{{ route('leaves.index') }}" class="group flex items-center py-2 px-3 text-xs font-medium rounded-md transition-all duration-200 {{ request()->routeIs('leaves.index', 'leaves.show') ? 'text-indigo-600 bg-indigo-50/50 font-semibold' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50' }}">
                                        Persetujuan Cuti
                                    </a>
                                    <a href="{{ route('overtimes.index') }}" class="group flex items-center py-2 px-3 text-xs font-medium rounded-md transition-all duration-200 {{ request()->routeIs('overtimes.*') ? 'text-indigo-600 bg-indigo-50/50 font-semibold' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50' }}">
                                        Persetujuan Lembur
                                    </a>
                                </div>
                            </div>

                            {{-- Lowongan Kerja Dropdown --}}
                            <div class="mt-1" x-data="{ open: {{ request()->routeIs('jobs.*', 'applications.*') ? 'true' : 'false' }} }">
                                <button @click="open = !open" type="button" class="w-full group flex items-center justify-between px-2 py-2 text-sm font-medium rounded-md transition-colors {{ request()->routeIs('jobs.*', 'applications.*') ? 'bg-indigo-50/50 text-indigo-600' : 'text-gray-700 hover:bg-gray-50' }}">
                                    <div class="flex items-center">
                                        <svg class="mr-3 h-5 w-5 {{ request()->routeIs('jobs.*', 'applications.*') ? 'text-indigo-600' : 'text-gray-400 group-hover:text-gray-500' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                        </svg>
                                        <span>Lowongan Kerja</span>
                                    </div>
                                    <svg class="h-4 w-4 transform transition-transform duration-200" :class="open ? 'rotate-180 text-indigo-600' : 'text-gray-400'" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </button>
                                <div x-show="open" 
                                     x-transition:enter="transition ease-out duration-100" 
                                     x-transition:enter-start="transform opacity-0 scale-95" 
                                     x-transition:enter-end="transform opacity-100 scale-100" 
                                     x-transition:leave="transition ease-in duration-75" 
                                     x-transition:leave-start="transform opacity-100 scale-100" 
                                     x-transition:leave-end="transform opacity-0 scale-95" 
                                     class="pl-4 pr-2 mt-1 space-y-1 border-l-2 border-indigo-100 ml-4" 
                                     style="display: none;">
                                    <a href="{{ route('jobs.index') }}" class="group flex items-center py-2 px-3 text-xs font-medium rounded-md transition-all duration-200 {{ request()->routeIs('jobs.*') ? 'text-indigo-600 bg-indigo-50/50 font-semibold' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50' }}">
                                        Daftar Lowongan
                                    </a>
                                    <a href="{{ route('applications.index') }}" class="group flex items-center py-2 px-3 text-xs font-medium rounded-md transition-all duration-200 {{ request()->routeIs('applications.*') ? 'text-indigo-600 bg-indigo-50/50 font-semibold' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50' }}">
                                        Pelamar Kerja
                                    </a>
                                </div>
                            </div>

                        </div>
                        @endif

                        {{-- AREA KARYAWAN (Hanya tampil jika user sudah di-link ke data karyawan) --}}
                        @if(auth()->user()->employee)
                        <div class="pt-4 pb-2 border-t border-gray-100">
                            <p class="px-2 text-xs font-semibold text-gray-400 uppercase tracking-wider">Karyawan Area</p>
                            
                            <a href="{{ route('employees.mine') }}" class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('employees.mine') ? 'bg-indigo-50 text-indigo-600' : 'text-gray-700 hover:bg-gray-50' }}">
                                <svg class="mr-3 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                                Profil Saya
                            </a>

                            <a href="{{ route('attendances.mine') }}" class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('attendances.mine') ? 'bg-indigo-50 text-indigo-600' : 'text-gray-700 hover:bg-gray-50' }}">
                                <svg class="mr-3 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                Absensi & Riwayat
                            </a>

                            <a href="{{ route('leaves.mine') }}" class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('leaves.mine') ? 'bg-indigo-50 text-indigo-600' : 'text-gray-700 hover:bg-gray-50' }}">
                                <svg class="mr-3 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                Ajukan Cuti
                            </a>
                            <a href="{{ route('overtimes.mine') }}" class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('overtimes.*') ? 'bg-indigo-50 text-indigo-600' : 'text-gray-700 hover:bg-gray-50' }}">
                                <svg class="mr-3 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                Ajukan Lembur
                            </a>
                        </div>
                        @endif
                    </div>
                </nav>

                <div class="border-t border-gray-200 p-4 bg-gray-50">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <span class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-indigo-500 text-white font-bold">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                </span>
                            </div>
                            <div class="ml-3">
                                <p class="text-xs font-bold text-gray-900">{{ auth()->user()->name }}</p>
                                <p class="text-[10px] text-gray-500 capitalize">{{ str_replace('_', ' ', auth()->user()->role) }}</p>
                            </div>
                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="text-gray-400 hover:text-red-600 p-1.5 rounded-md hover:bg-red-50 focus:outline-none transition-colors" title="Keluar Aplikasi">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </aside>

        <div class="lg:pl-64 flex flex-col flex-1">
            <header class="bg-white shadow-sm h-16 flex items-center justify-between px-4 sm:px-6 lg:px-8">
                <div class="flex items-center flex-1 min-w-0">
                    <button @click="mobileMenuOpen = true" type="button" class="mr-4 lg:hidden text-gray-500 hover:text-gray-700 focus:outline-none">
                        <span class="sr-only">Buka sidebar</span>
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                    <h1 class="text-xl font-semibold text-gray-800 truncate">
                        @yield('header')
                    </h1>
                </div>
                <div class="text-sm text-gray-500 italic hidden sm:block ml-4 flex-shrink-0">
                    {{ now()->translatedFormat('l, d F Y') }}
                </div>
            </header>

            <main class="py-6">
                <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    @if (session('success'))
                    <div class="mb-4 rounded-md bg-green-50 p-4 border border-green-200">
                        <div class="flex text-green-800 text-sm">
                            {{ session('success') }}
                        </div>
                    </div>
                    @endif

                    @if (session('error'))
                    <div class="mb-4 rounded-md bg-red-50 p-4 border border-red-200">
                        <div class="flex text-red-800 text-sm">
                            {{ session('error') }}
                        </div>
                    </div>
                    @endif

                    @yield('content')
                </div>
            </main>
        </div>
    </div>
    
    @stack('scripts')
</body>
</html>