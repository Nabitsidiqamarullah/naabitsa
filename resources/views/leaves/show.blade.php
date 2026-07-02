@extends('layouts.app')

@section('header')
    {{ Request::is('*/create') ? 'Ajukan Cuti Baru' : 'Detail Pengajuan Cuti' }}
@endsection

@section('content')
<div class="bg-white shadow sm:rounded-lg overflow-hidden">
    
    {{-- MODE 1: DETAIL & PERSETUJUAN (Saat Admin/User klik "Lihat") --}}
    @if(!Request::is('*/create') && isset($leave))
        <div class="px-4 py-5 sm:px-6 flex flex-col sm:flex-row gap-4 justify-between sm:items-center border-b border-gray-200 bg-gray-50">
            <div>
                <h3 class="text-lg font-medium leading-6 text-gray-900">Informasi Pengajuan Cuti</h3>
                <p class="mt-1 max-w-2xl text-sm text-gray-500">Data detail pengajuan dari karyawan.</p>
            </div>
            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ $leave->status_badge }}">
                {{ $leave->status_label }}
            </span>
        </div>

        <div class="px-4 py-5 sm:p-6">
            <dl class="grid grid-cols-1 gap-x-4 gap-y-6 sm:grid-cols-2">
                <div class="sm:col-span-1">
                    <dt class="text-sm font-medium text-gray-500">Nama Karyawan</dt>
                    <dd class="mt-1 text-sm text-gray-900 font-bold">
                        {{-- Memastikan nama muncul walaupun relasi error --}}
                        {{ $leave->employee->name ?? 'Karyawan ID: '.$leave->employee_id }}
                    </dd>
                </div>
                
                <div class="sm:col-span-1">
                    <dt class="text-sm font-medium text-gray-500">Tipe Cuti</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $leave->type_label }}</dd>
                </div>

                <div class="sm:col-span-1">
                    <dt class="text-sm font-medium text-gray-500">Periode</dt>
                    <dd class="mt-1 text-sm text-gray-900">
                        @if($leave->start_date && $leave->end_date)
                            {{ $leave->start_date->format('d M Y') }} - {{ $leave->end_date->format('d M Y') }}
                        @else
                            <span class="text-red-500 italic">Tanggal tidak valid</span>
                        @endif
                        <span class="ml-2 text-indigo-600 font-semibold">({{ $leave->duration }} Hari)</span>
                    </dd>
                </div>

                <div class="sm:col-span-2">
                    <dt class="text-sm font-medium text-gray-500">Alasan Karyawan</dt>
                    <dd class="mt-1 text-sm text-gray-900 bg-gray-50 p-4 rounded-lg border border-gray-200">
                        "{{ $leave->reason ?? 'Tidak ada alasan.' }}"
                    </dd>
                </div>

                @if($leave->rejection_reason)
                <div class="sm:col-span-2">
                    <dt class="text-sm font-medium text-red-500">Alasan Penolakan</dt>
                    <dd class="mt-1 text-sm text-red-700 bg-red-50 p-3 rounded-md border border-red-100">
                        {{ $leave->rejection_reason }}
                    </dd>
                </div>
                @endif

                @if($leave->attachment)
                <div class="sm:col-span-2">
                    <dt class="text-sm font-medium text-gray-500">Dokumen Pendukung</dt>
                    <dd class="mt-1 text-sm text-gray-900">
                        <a href="{{ asset('storage/' . $leave->attachment) }}" target="_blank" class="inline-flex items-center text-indigo-600 hover:text-indigo-900">
                            <svg class="mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"></path></svg>
                            Lihat Dokumen
                        </a>
                    </dd>
                </div>
                @endif

                @if($leave->delegate_to)
                <div class="sm:col-span-1">
                    <dt class="text-sm font-medium text-gray-500">Delegasi Tugas Kepada</dt>
                    <dd class="mt-1 text-sm text-gray-900 font-semibold">{{ $leave->delegate_to }}</dd>
                </div>
                <div class="sm:col-span-1">
                    <dt class="text-sm font-medium text-gray-500">Tugas yang Didelegasikan</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $leave->delegate_task ?? '-' }}</dd>
                </div>
                @endif
            </dl>

            {{-- TOMBOL PERSETUJUAN (Hanya muncul untuk Admin/Super Admin jika status Pending) --}}
            @if(auth()->user()->role !== 'employee' && in_array(strtolower($leave->status), ['pending', 'tertunda']))
                <div class="mt-8 flex flex-col sm:flex-row items-center gap-4 border-t pt-6">
                    <form action="{{ route('leaves.approve', $leave) }}" method="POST" class="w-full sm:w-auto">
                        @csrf
                        <button type="submit" class="w-full inline-flex justify-center items-center rounded-md bg-green-600 px-6 py-2 text-sm font-semibold text-white shadow-sm hover:bg-green-700 transition">
                            Setujui Pengajuan
                        </button>
                    </form>
                    
                    <button onclick="rejectWithReason()" class="w-full sm:w-auto inline-flex justify-center items-center rounded-md bg-red-600 px-6 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-700 transition">
                        Tolak Pengajuan
                    </button>

                    <form id="reject-form" action="{{ route('leaves.reject', $leave) }}" method="POST" class="hidden">
                        @csrf
                        <input type="hidden" name="rejection_reason" id="rejection_input">
                    </form>
                </div>
            @endif
        </div>

    {{-- MODE 2: FORM AJUKAN CUTI (Saat klik "Ajukan Cuti") --}}
    @else
        <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">Form Pengajuan Cuti Baru</h3>
        </div>
        <div class="px-4 py-5 sm:p-6">
            <form action="{{ route('leaves.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="grid grid-cols-1 gap-y-6 sm:grid-cols-2 sm:gap-x-4">
                    <div class="sm:col-span-2">
                        <label class="block text-sm font-medium text-gray-700">Tipe Cuti</label>
                        <select name="type" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                            <option value="annual">Tahunan</option>
                            <option value="sick">Sakit</option>
                            <option value="maternity">Melahirkan</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Tanggal Mulai</label>
                        <input type="date" name="start_date" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Tanggal Selesai</label>
                        <input type="date" name="end_date" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-sm font-medium text-gray-700">Alasan</label>
                        <textarea name="reason" rows="3" required placeholder="Tulis alasan cuti Anda..." class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"></textarea>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-sm font-medium text-gray-700">Dokumen Pendukung (PDF/Foto) *Opsional</label>
                        <input type="file" name="attachment" accept=".pdf,image/*" class="mt-1 block w-full text-sm text-gray-500
                            file:mr-4 file:py-2 file:px-4
                            file:rounded-md file:border-0
                            file:text-sm file:font-semibold
                            file:bg-indigo-50 file:text-indigo-700
                            hover:file:bg-indigo-100">
                    </div>
                    <div class="sm:col-span-1">
                        <label class="block text-sm font-medium text-gray-700">Delegasi Tugas Kepada *Opsional</label>
                        <input type="text" name="delegate_to" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" placeholder="Nama rekan kerja...">
                    </div>
                    <div class="sm:col-span-1">
                        <label class="block text-sm font-medium text-gray-700">Tugas yang Didelegasikan *Opsional</label>
                        <textarea name="delegate_task" rows="2" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" placeholder="Detail tugas..."></textarea>
                    </div>
                    <div class="sm:col-span-2">
                        <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent bg-indigo-600 py-2.5 text-sm font-bold text-white shadow-sm hover:bg-indigo-700">
                            Kirim Pengajuan Cuti
                        </button>
                    </div>
                </div>
            </form>
        </div>
    @endif

    <div class="bg-gray-50 px-4 py-3 text-right sm:px-6 border-t border-gray-200">
        <a href="{{ route('leaves.index') }}" class="text-sm font-medium text-gray-600 hover:text-indigo-600"> Kembali ke Daftar</a>
    </div>
</div>

<script>
function rejectWithReason() {
    const reason = prompt("Silakan masukkan alasan penolakan cuti ini:");
    if (reason !== null && reason.trim() !== "") {
        document.getElementById('rejection_input').value = reason;
        document.getElementById('reject-form').submit();
    } else if (reason !== null) {
        alert("Alasan penolakan wajib diisi!");
    }
}
</script>
@endsection