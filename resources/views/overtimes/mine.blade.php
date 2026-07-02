@extends('layouts.app')

@section('header')
    Pengajuan Lembur Saya
@endsection

@section('content')
<div class="bg-white p-6 rounded-lg shadow-sm mb-6">
    <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-4 mb-4">
        <h2 class="text-xl font-bold text-gray-800">Riwayat Lembur Anda</h2>
        <a href="{{ route('overtimes.create') }}" class="text-white bg-indigo-600 hover:bg-indigo-700 focus:ring-4 focus:ring-indigo-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center w-full sm:w-auto">
            + Ajukan Lembur
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif
    @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
            <span class="block sm:inline">{{ session('error') }}</span>
        </div>
    @endif

    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left text-gray-500 whitespace-nowrap sm:whitespace-normal">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                <tr>
                    <th class="px-4 py-3">Tanggal</th>
                    <th class="px-4 py-3">Jam Lembur</th>
                    <th class="px-4 py-3">Alasan</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Durasi</th>
                    <th class="px-4 py-3">Total Pendapatan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($overtimes as $ot)
                <tr class="border-b hover:bg-gray-50">
                    <td class="px-4 py-3">{{ \Carbon\Carbon::parse($ot->date)->format('d M Y') }}</td>
                    <td class="px-4 py-3">{{ \Carbon\Carbon::parse($ot->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($ot->end_time)->format('H:i') }}</td>
                    <td class="px-4 py-3">{{ Str::limit($ot->reason, 30) }}</td>
                    <td class="px-4 py-3">
                        @if($ot->status == 'pending')
                            <span class="bg-yellow-100 text-yellow-800 text-xs font-medium px-2.5 py-0.5 rounded">Menunggu</span>
                        @elseif($ot->status == 'approved')
                            <span class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded">Disetujui</span>
                        @else
                            <span class="bg-red-100 text-red-800 text-xs font-medium px-2.5 py-0.5 rounded">Ditolak</span>
                        @endif
                    </td>
                    <td class="px-4 py-3">
                        {{ $ot->status == 'approved' ? $ot->duration_hours . ' Jam' : '-' }}
                    </td>
                    <td class="px-4 py-3">
                        @if($ot->status == 'approved')
                            Rp {{ number_format($ot->total_amount, 0, ',', '.') }}
                        @else
                            -
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-4 py-4 text-center text-gray-500">Belum ada riwayat pengajuan lembur.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $overtimes->links() }}
    </div>
</div>
@endsection
