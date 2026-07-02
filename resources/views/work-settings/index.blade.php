@extends('layouts.app')

@section('header')
    Pengaturan Lokasi & Jam Kerja
@endsection

@section('content')
<div class="bg-white shadow sm:rounded-lg overflow-hidden max-w-4xl mx-auto">
    <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
        <h3 class="text-lg font-medium text-gray-900">Form Pengaturan</h3>
        <p class="mt-1 max-w-2xl text-sm text-gray-500">Atur koordinat kantor, batas radius absensi, dan jam kerja.</p>
    </div>

    <div class="px-4 py-5 sm:p-6">
        @if ($errors->any())
            <div class="mb-4 rounded-md bg-red-50 p-4 border border-red-200">
                <ul class="list-disc ml-5 text-sm text-red-700">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('work-settings.update') }}" method="POST">
            @csrf
            <div class="grid grid-cols-1 gap-y-6 sm:grid-cols-2 sm:gap-x-4">
                
                {{-- Lokasi Kantor --}}
                <div class="sm:col-span-2">
                    <h4 class="text-md font-semibold text-gray-800 border-b pb-2 mb-4">Lokasi Absensi Kantor</h4>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Latitude Kantor</label>
                    <input type="text" name="office_latitude" value="{{ old('office_latitude', $setting->office_latitude) }}" required placeholder="-6.200000" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Longitude Kantor</label>
                    <input type="text" name="office_longitude" value="{{ old('office_longitude', $setting->office_longitude) }}" required placeholder="106.816666" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium text-gray-700">Maksimal Radius (Meter)</label>
                    <input type="number" name="max_radius_meters" value="{{ old('max_radius_meters', $setting->max_radius_meters) }}" required placeholder="50" min="1" max="5000" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                    <p class="mt-1 text-xs text-gray-500">Jarak maksimal karyawan bisa melakukan absen (Clock In/Out) dari titik koordinat kantor.</p>
                </div>

                {{-- Jam Kerja --}}
                <div class="sm:col-span-2 mt-4">
                    <h4 class="text-md font-semibold text-gray-800 border-b pb-2 mb-4">Waktu Jam Kerja</h4>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Jam Masuk Kerja (Clock In)</label>
                    <input type="time" name="work_start_time" value="{{ old('work_start_time', $setting->work_start_time ? \Carbon\Carbon::parse($setting->work_start_time)->format('H:i') : '') }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Jam Pulang Kerja (Clock Out)</label>
                    <input type="time" name="work_end_time" value="{{ old('work_end_time', $setting->work_end_time ? \Carbon\Carbon::parse($setting->work_end_time)->format('H:i') : '') }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                </div>

                {{-- Lembur & Cuti --}}
                <div class="sm:col-span-2 mt-4">
                    <h4 class="text-md font-semibold text-gray-800 border-b pb-2 mb-4">Pengaturan Lembur & Cuti</h4>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Tarif Lembur per Jam (Rp)</label>
                    <input type="number" name="overtime_rate_per_hour" value="{{ old('overtime_rate_per_hour', $setting->overtime_rate_per_hour) }}" placeholder="0" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                    <p class="mt-1 text-xs text-gray-500">Tarif lembur per jam yang akan digunakan sebagai dasar perhitungan lembur karyawan.</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Kuota Cuti Tahunan (Hari)</label>
                    <input type="number" name="default_leave_quota" value="{{ old('default_leave_quota', $setting->default_leave_quota ?? 12) }}" required placeholder="12" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                    <p class="mt-1 text-xs text-gray-500">Jatah cuti default untuk semua karyawan dalam satu tahun.</p>
                </div>

                <div class="sm:col-span-2 mt-6">
                    <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent bg-indigo-600 py-2.5 px-4 text-sm font-bold text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                        Simpan Pengaturan
                    </button>
                </div>

            </div>
        </form>
    </div>
</div>
@endsection
