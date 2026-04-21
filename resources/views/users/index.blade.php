@extends('layouts.app')

@section('header')
Manajemen Akun Pengguna
@endsection

@section('content')
<div class="bg-white shadow sm:rounded-lg p-6">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-lg font-semibold text-gray-900">Daftar Pengguna</h2>
            <p class="mt-1 text-sm text-gray-600">Tambah, edit, dan hapus akun admin dan user.</p>
        </div>
        <a href="{{ route('users.create') }}" class="inline-flex items-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500">Tambah Pengguna</a>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-3 py-3 text-left text-xs font-medium uppercase tracking-wide text-gray-500">Nama</th>
                    <th class="px-3 py-3 text-left text-xs font-medium uppercase tracking-wide text-gray-500">Email</th>
                    <th class="px-3 py-3 text-left text-xs font-medium uppercase tracking-wide text-gray-500">Role</th>
                    <th class="px-3 py-3 text-right text-xs font-medium uppercase tracking-wide text-gray-500">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 bg-white">
                @forelse($users as $user)
                <tr>
                    <td class="px-3 py-4 text-sm text-gray-900">{{ $user->name }}</td>
                    <td class="px-3 py-4 text-sm text-gray-500">{{ $user->email }}</td>
                    <td class="px-3 py-4 text-sm text-gray-500 capitalize">{{ str_replace('_', ' ', $user->role) }}</td>
                    <td class="px-3 py-4 text-right text-sm font-medium space-x-2">
                        <a href="{{ route('users.edit', $user) }}" class="text-indigo-600 hover:text-indigo-900">Ubah</a>
                        @if(auth()->id() !== $user->id)
                        <form action="{{ route('users.destroy', $user) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-900" onclick="return confirm('Hapus akun pengguna ini?')">Hapus</button>
                        </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-3 py-4 text-sm text-gray-500">Belum ada pengguna.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $users->links() }}
    </div>
</div>
@endsection
