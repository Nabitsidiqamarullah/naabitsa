@extends('layouts.app')

@section('header')
Struktur Organisasi - Divisi
@endsection

@section('content')
<div class="bg-white shadow sm:rounded-lg p-6">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-lg font-semibold text-gray-900">Daftar Divisi</h2>
            <p class="mt-1 text-sm text-gray-600">Kelola struktur organisasi berdasarkan divisi.</p>
        </div>
        <a href="{{ route('departments.create') }}" class="inline-flex items-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500">Tambah Divisi</a>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-3 py-3 text-left text-xs font-medium uppercase tracking-wide text-gray-500">Nama Divisi</th>
                    <th class="px-3 py-3 text-left text-xs font-medium uppercase tracking-wide text-gray-500">Deskripsi</th>
                    <th class="px-3 py-3 text-right text-xs font-medium uppercase tracking-wide text-gray-500">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 bg-white">
                @forelse($departments as $department)
                <tr>
                    <td class="px-3 py-4 text-sm text-gray-900">{{ $department->name }}</td>
                    <td class="px-3 py-4 text-sm text-gray-500">{{ $department->description }}</td>
                    <td class="px-3 py-4 text-right text-sm font-medium space-x-2">
                        <a href="{{ route('departments.edit', $department) }}" class="text-indigo-600 hover:text-indigo-900">Ubah</a>
                        <form action="{{ route('departments.destroy', $department) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-900" onclick="return confirm('Hapus divisi ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" class="px-3 py-4 text-sm text-gray-500">Belum ada divisi.</td>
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
