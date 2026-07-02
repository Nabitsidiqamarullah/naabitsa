@extends('layouts.app')

@section('header')
    Form Pengajuan Lembur
@endsection

@section('content')
<div class="bg-white shadow sm:rounded-lg overflow-hidden max-w-3xl mx-auto">
    <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
        <h3 class="text-lg font-medium text-gray-900">Ajukan Lembur</h3>
        <p class="mt-1 max-w-2xl text-sm text-gray-500">Silakan isi formulir ini untuk mengajukan jam lembur Anda.</p>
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

        <form action="{{ route('overtimes.store') }}" method="POST">
            @csrf
            <div class="grid grid-cols-1 gap-y-6 sm:grid-cols-2 sm:gap-x-4">
                
                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium text-gray-700">Tanggal Lembur</label>
                    <input type="date" name="date" value="{{ old('date', date('Y-m-d')) }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Jam Mulai</label>
                    <input type="time" name="start_time" value="{{ old('start_time', '18:00') }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Jam Selesai</label>
                    <input type="time" name="end_time" value="{{ old('end_time') }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium text-gray-700">Alasan Lembur</label>
                    <textarea name="reason" rows="4" required placeholder="Contoh: Menyelesaikan laporan akhir bulan..." class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">{{ old('reason') }}</textarea>
                </div>

                <div class="sm:col-span-2 mt-4 flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-4">
                    <a href="{{ route('overtimes.mine') }}" class="w-full sm:w-auto text-center text-sm text-gray-600 hover:text-gray-900 py-2">Batal</a>
                    <button type="submit" class="w-full sm:w-auto inline-flex justify-center rounded-md border border-transparent bg-indigo-600 py-2 px-4 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                        Kirim Pengajuan
                    </button>
                </div>

            </div>
        </form>
    </div>
</div>
@endsection
