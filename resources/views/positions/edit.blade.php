@extends('layouts.app')

@section('header')
Ubah Jabatan
@endsection

@section('content')
<div class="bg-white shadow sm:rounded-lg p-6">
    <form action="{{ route('positions.update', $position) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="grid gap-6">
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700">Nama Jabatan</label>
                <input type="text" name="name" id="name" value="{{ old('name', $position->name) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                @error('name')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="department_id" class="block text-sm font-medium text-gray-700">Divisi</label>
                <select name="department_id" id="department_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                    <option value="">Pilih Divisi</option>
                    @foreach($departments as $department)
                    <option value="{{ $department->id }}" {{ old('department_id', $position->department_id) == $department->id ? 'selected' : '' }}>{{ $department->name }}</option>
                    @endforeach
                </select>
                @error('department_id')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>

            <div class="flex justify-end gap-3 pt-4">
                <a href="{{ route('positions.index') }}" class="inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">Batal</a>
                <button type="submit" class="inline-flex items-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500">Simpan</button>
            </div>
        </div>
    </form>
</div>
@endsection
