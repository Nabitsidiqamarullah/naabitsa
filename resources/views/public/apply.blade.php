<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lamar: {{ $vacancy->title }} — PT Dthree Sukses Mulia</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet"/>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 antialiased">

    <!-- Navbar -->
    <nav class="bg-white shadow-sm sticky top-0 z-50">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <a href="{{ url('/') }}" class="flex items-center space-x-2">
                    <div class="w-8 h-8 bg-indigo-600 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                    <span class="text-lg font-bold text-indigo-600">PT Dthree Sukses Mulia</span>
                </a>
                <a href="{{ url('/') }}#lowongan" class="text-sm text-gray-500 hover:text-indigo-600 transition-colors">
                    ← Lihat Lowongan Lainnya
                </a>
            </div>
        </div>
    </nav>

    <div class="max-w-3xl mx-auto px-4 py-10 sm:px-6 lg:px-8">

        <!-- Notifikasi Sukses -->
        @if(session('success'))
        <div class="mb-6 bg-green-50 border border-green-200 rounded-xl p-4 space-y-2">
            <div class="flex items-start space-x-3">
                <svg class="w-6 h-6 text-green-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <div class="flex-1">
                    <p class="text-green-800 font-semibold">Lamaran Berhasil Dikirim!</p>
                    <p class="text-green-700 text-sm mt-1">{{ session('success') }}</p>
                </div>
            </div>

            {{-- Info aplikasi berdasarkan email --}}
            @if(session('application_email'))
            <div class="mt-3 pt-3 border-t border-green-200 text-sm">
                <p class="text-green-700">
                    <strong>📧 Email Aplikasi:</strong> <code class="bg-green-100 px-2 py-1 rounded">{{ session('application_email') }}</code>
                </p>
                <p class="text-green-600 text-xs mt-2">Simpan email ini untuk referensi. Gunakan email yang sama jika ingin mengecek status aplikasi Anda.</p>
            </div>
            @endif

            {{-- Notifikasi jika ada aplikasi sebelumnya --}}
            @if(session('has_previous_applications'))
            <div class="mt-3 pt-3 border-t border-green-200">
                <p class="text-blue-700 text-sm">
                    <strong>ℹ️ Catatan:</strong> Email Anda juga terdaftar melamar untuk posisi lain yang masih terbuka. Anda dapat melacak semua aplikasi melalui email ini.
                </p>
            </div>
            @endif
        </div>
        @endif

        <!-- Info Lowongan -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 mb-6">
            <div class="flex items-start justify-between flex-wrap gap-4">
                <div>
                    <p class="text-sm text-indigo-600 font-semibold uppercase tracking-wide">{{ $vacancy->department }}</p>
                    <h1 class="text-2xl font-bold text-gray-900 mt-1">{{ $vacancy->title }}</h1>
                    <div class="flex flex-wrap gap-3 mt-3">
                        <span class="inline-flex items-center text-sm text-gray-600 bg-gray-100 px-3 py-1 rounded-full">
                            {{ $vacancy->position }}
                        </span>
                        <span class="inline-flex items-center text-sm text-gray-600 bg-gray-100 px-3 py-1 rounded-full">
                            {{ ucfirst(str_replace('_', ' ', $vacancy->employment_type)) }}
                        </span>
                        <span class="inline-flex items-center text-sm text-gray-600 bg-gray-100 px-3 py-1 rounded-full">
                            {{ $vacancy->quota }} posisi
                        </span>
                        @if($vacancy->salary_min && $vacancy->salary_max)
                        <span class="inline-flex items-center text-sm text-green-700 bg-green-50 px-3 py-1 rounded-full font-medium">
                            Rp {{ number_format($vacancy->salary_min, 0, ',', '.') }} – Rp {{ number_format($vacancy->salary_max, 0, ',', '.') }}
                        </span>
                        @endif
                    </div>
                </div>
                <div class="text-right text-sm text-gray-500">
                    <p>Batas Lamaran</p>
                    <p class="font-semibold text-red-600">{{ $vacancy->end_date->format('d M Y') }}</p>
                </div>
            </div>

            @if($vacancy->description)
            <div class="mt-4 pt-4 border-t border-gray-100">
                <p class="text-sm font-semibold text-gray-700 mb-1">Deskripsi Pekerjaan</p>
                <p class="text-sm text-gray-600 leading-relaxed">{{ $vacancy->description }}</p>
            </div>
            @endif

            @if($vacancy->requirements)
            <div class="mt-3">
                <p class="text-sm font-semibold text-gray-700 mb-1">Persyaratan</p>
                <p class="text-sm text-gray-600 leading-relaxed">{{ $vacancy->requirements }}</p>
            </div>
            @endif
        </div>

        <!-- Form Lamaran -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
            <h2 class="text-xl font-bold text-gray-900 mb-1">Form Lamaran Kerja</h2>
            <p class="text-sm text-gray-500 mb-6">Isi data dengan lengkap dan benar. Semua field bertanda <span class="text-red-500">*</span> wajib diisi.</p>

            {{-- Notifikasi Error Email Duplikat --}}
            @if($errors->has('email') && strpos($errors->first('email'), 'sudah') !== false)
            <div class="mb-6 bg-red-50 border border-red-300 rounded-xl p-4 flex items-start space-x-3">
                <svg class="w-6 h-6 text-red-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4v2m0 0v-2m0 2h-2m2 0h2M9 7a3 3 0 100 6 3 3 0 000-6zm0 0h6m0 0a9 9 0 0118 0"/>
                </svg>
                <div>
                    <p class="text-red-800 font-semibold">Email Sudah Terdaftar</p>
                    <p class="text-red-700 text-sm mt-1">{{ $errors->first('email') }}</p>
                    <p class="text-red-600 text-xs mt-2">
                        💡 <strong>Tip:</strong> Jika Anda ingin melamar posisi berbeda, silakan gunakan email lain atau hubungi HR kami untuk bantuan.
                    </p>
                </div>
            </div>
            @endif

            {{-- Notifikasi Error Validasi Lainnya --}}
            @if($errors->any() && !$errors->has('email'))
            <div class="mb-6 bg-red-50 border border-red-200 rounded-xl p-4">
                <p class="text-red-700 font-semibold text-sm mb-2">Terdapat kesalahan pada form:</p>
                <ul class="list-disc list-inside text-sm text-red-600 space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @elseif($errors->any())
            {{-- Tampilkan error email dengan list error lainnya --}}
            <div class="mb-6 bg-red-50 border border-red-200 rounded-xl p-4">
                <p class="text-red-700 font-semibold text-sm mb-2">Terdapat kesalahan pada form:</p>
                <ul class="list-disc list-inside text-sm text-red-600 space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <form method="POST" action="{{ route('public.apply.store', $vacancy) }}" enctype="multipart/form-data" class="space-y-5">
                @csrf

                <!-- Nama -->
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">
                        Nama Lengkap <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required
                        placeholder="Masukkan nama lengkap Anda"
                        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('name') border-red-400 @enderror">
                </div>

                <!-- Email & No HP -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">
                            Alamat Email <span class="text-red-500">*</span>
                        </label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required
                            placeholder="contoh@email.com"
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('email') border-red-400 @enderror">
                    </div>
                    <div>
                        <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">
                            Nomor HP <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="phone" name="phone" value="{{ old('phone') }}" required
                            placeholder="08xxxxxxxxxx"
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('phone') border-red-400 @enderror">
                    </div>
                </div>

                <!-- Gaji yang Diharapkan -->
                <div>
                    <label for="expected_salary" class="block text-sm font-medium text-gray-700 mb-1">
                        Gaji yang Diharapkan (Rp) <span class="text-red-500">*</span>
                    </label>
                    <input type="number" id="expected_salary" name="expected_salary" value="{{ old('expected_salary') }}" required
                        placeholder="Contoh: 4000000"
                        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('expected_salary') border-red-400 @enderror">
                </div>

                <!-- Surat Lamaran -->
                <div>
                    <label for="cover_letter" class="block text-sm font-medium text-gray-700 mb-1">
                        Surat Lamaran <span class="text-red-500">*</span>
                    </label>
                    <textarea id="cover_letter" name="cover_letter" rows="6" required
                        placeholder="Tuliskan surat lamaran Anda di sini. Ceritakan tentang diri Anda, pengalaman, dan alasan melamar posisi ini..."
                        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent resize-none @error('cover_letter') border-red-400 @enderror">{{ old('cover_letter') }}</textarea>
                    <p class="text-xs text-gray-400 mt-1">Minimal 50 karakter</p>
                </div>

                <!-- Upload CV -->
                <div>
                    <label for="resume" class="block text-sm font-medium text-gray-700 mb-1">
                        Upload CV / Resume <span class="text-red-500">*</span>
                    </label>
                    <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-lg hover:border-indigo-400 transition-colors @error('resume') border-red-400 @enderror">
                        <div class="space-y-1 text-center">
                            <svg class="mx-auto h-10 w-10 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <div class="text-sm text-gray-600">
                                <label for="resume" class="cursor-pointer font-medium text-indigo-600 hover:text-indigo-500">
                                    Klik untuk pilih file
                                </label>
                                <input id="resume" name="resume" type="file" accept=".pdf" class="sr-only">
                                <p class="text-gray-400">atau drag & drop di sini</p>
                            </div>
                            <p class="text-xs text-gray-400">PDF saja, maksimal 2MB</p>
                        </div>
                    </div>
                    <p id="file-name" class="text-sm text-indigo-600 mt-2 hidden"></p>
                </div>

                <button type="submit"
                    class="w-full flex items-center justify-center px-6 py-3 border border-transparent text-base font-semibold rounded-xl text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors duration-150">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                    </svg>
                    Kirim Lamaran
                </button>
            </form>
        </div>

        <p class="text-center text-xs text-gray-400 mt-6">
            Data lamaran Anda akan diproses secara rahasia oleh tim HR PT Dthree Sukses Mulia.
        </p>
    </div>

    <script>
        // Tampilkan nama file saat dipilih
        document.getElementById('resume').addEventListener('change', function(e) {
            const fileName = e.target.files[0]?.name;
            const label = document.getElementById('file-name');
            if (fileName) {
                label.textContent = '✓ File dipilih: ' + fileName;
                label.classList.remove('hidden');
            }
        });
    </script>
</body>
</html>
