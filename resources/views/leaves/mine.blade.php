@extends('layouts.app')

@section('header', 'Pengajuan Cuti Saya')

@section('content')
<div class="max-w-6xl mx-auto">
    @if (session('success'))
        <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-lg border border-green-200">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-4 p-4 bg-red-100 text-red-700 rounded-lg border border-red-200">
            <ul class="list-disc ml-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-1">
            <div class="bg-indigo-50 rounded-xl shadow-sm border border-indigo-100 p-4 mb-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <svg class="h-6 w-6 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-indigo-800">Sisa Kuota Cuti Tahunan</h3>
                        <div class="mt-1 text-2xl font-bold text-indigo-900">{{ $employee->remaining_leave_quota }} Hari</div>
                        <p class="text-xs text-indigo-700 mt-1">Dari total {{ $employee->available_leave_quota }} hari jatah cuti Anda tahun ini.</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Ajukan Cuti Baru</h3>
                
                <form action="{{ route('leaves.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Tipe Cuti</label>
                            <select name="type" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                                <option value="annual">Cuti Tahunan</option>
                                <option value="sick">Sakit</option>
                                <option value="maternity">Melahirkan</option>
                                <option value="paternity">Cuti Ayah</option>
                                <option value="marriage">Menikah</option>
                                <option value="unpaid">Tanpa Bayaran</option>
                                <option value="important_reason">Alasan Penting</option>
                                <option value="other">Lainnya</option>
                            </select>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Mulai</label>
                                <input type="date" name="start_date" value="{{ date('Y-m-d') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Selesai</label>
                                <input type="date" name="end_date" value="{{ date('Y-m-d') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Alasan</label>
                            <textarea name="reason" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" placeholder="Berikan alasan singkat..." required></textarea>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Dokumen Pendukung (PDF/Foto) *Opsional</label>
                            <input type="file" name="attachment" accept=".pdf,image/*" class="mt-1 block w-full text-sm text-gray-500
                              file:mr-4 file:py-2 file:px-4
                              file:rounded-md file:border-0
                              file:text-sm file:font-semibold
                              file:bg-indigo-50 file:text-indigo-700
                              hover:file:bg-indigo-100">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Delegasi Tugas Kepada *Opsional</label>
                            <input type="text" name="delegate_to" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" placeholder="Nama rekan kerja...">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Tugas yang Didelegasikan *Opsional</label>
                            <textarea name="delegate_task" rows="2" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" placeholder="Detail tugas..."></textarea>
                        </div>
                    </div>

                        <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-lg shadow-lg transition">
                            Kirim Pengajuan
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="lg:col-span-2">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-4 border-b border-gray-100 bg-gray-50">
                    <h3 class="font-bold text-gray-700">Status Pengajuan</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm whitespace-nowrap sm:whitespace-normal">
                        <thead>
                            <tr class="bg-gray-50 text-gray-400 uppercase text-[10px] tracking-widest">
                                <th class="px-6 py-3">Tanggal</th>
                                <th class="px-6 py-3">Tipe</th>
                                <th class="px-6 py-3 text-right">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($leaves as $leave)
                            <tr>
                                <td class="px-6 py-4">
                                    <span class="block font-medium text-gray-900">{{ date('d M Y', strtotime($leave->start_date)) }}</span>
                                    <span class="text-[10px] text-gray-400 text-xs">s/d {{ date('d M Y', strtotime($leave->end_date)) }} ({{ $leave->duration }} Hari)</span>
                                </td>
                                <td class="px-6 py-4 text-gray-600 font-medium">{{ $leave->type_label }}</td>
                                <td class="px-6 py-4 text-right">
                                    @php
                                        $status = strtolower($leave->status);
                                        $color = 'text-yellow-600';
                                        if (in_array($status, ['approved', 'disetujui'])) $color = 'text-green-600';
                                        if (in_array($status, ['rejected', 'ditolak'])) $color = 'text-red-600';
                                    @endphp
                                    <span class="{{ $color }} font-bold uppercase">{{ $leave->status_label }}</span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="px-6 py-10 text-center text-gray-400 italic">Belum ada riwayat pengajuan.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection