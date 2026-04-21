@extends('layouts.app')

@section('header')
Laporan & Rekap Data
@endsection

@section('content')
<div class="space-y-6">
    <div class="grid gap-6 xl:grid-cols-3">
        <div class="rounded-lg bg-white p-6 shadow-sm">
            <h3 class="text-sm font-semibold text-gray-500">Total Karyawan</h3>
            <p class="mt-4 text-3xl font-semibold text-gray-900">{{ $summary['total_employees'] }}</p>
        </div>
        <div class="rounded-lg bg-white p-6 shadow-sm">
            <h3 class="text-sm font-semibold text-gray-500">Total Pengguna</h3>
            <p class="mt-4 text-3xl font-semibold text-gray-900">{{ $summary['total_users'] }}</p>
        </div>
        <div class="rounded-lg bg-white p-6 shadow-sm">
            <h3 class="text-sm font-semibold text-gray-500">Total Admin</h3>
            <p class="mt-4 text-3xl font-semibold text-gray-900">{{ $summary['total_admins'] }}</p>
        </div>
    </div>

    <div class="grid gap-6 xl:grid-cols-3">
        <div class="rounded-lg bg-white p-6 shadow-sm">
            <h3 class="text-sm font-semibold text-gray-500">Divisi</h3>
            <p class="mt-4 text-3xl font-semibold text-gray-900">{{ $summary['total_departments'] }}</p>
        </div>
        <div class="rounded-lg bg-white p-6 shadow-sm">
            <h3 class="text-sm font-semibold text-gray-500">Jabatan</h3>
            <p class="mt-4 text-3xl font-semibold text-gray-900">{{ $summary['total_positions'] }}</p>
        </div>
        <div class="rounded-lg bg-white p-6 shadow-sm">
            <h3 class="text-sm font-semibold text-gray-500">Lowongan Aktif</h3>
            <p class="mt-4 text-3xl font-semibold text-gray-900">{{ $summary['active_vacancies'] }}</p>
        </div>
    </div>

    <div class="grid gap-6 xl:grid-cols-3">
        <div class="rounded-lg bg-white p-6 shadow-sm">
            <h3 class="text-sm font-semibold text-gray-500">Cuti Tertunda</h3>
            <p class="mt-4 text-3xl font-semibold text-gray-900">{{ $summary['pending_leaves'] }}</p>
        </div>
        <div class="rounded-lg bg-white p-6 shadow-sm">
            <h3 class="text-sm font-semibold text-gray-500">Hadir Hari Ini</h3>
            <p class="mt-4 text-3xl font-semibold text-gray-900">{{ $summary['present_today'] }}</p>
        </div>
    </div>
</div>
@endsection
