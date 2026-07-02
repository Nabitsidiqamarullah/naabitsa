@extends('layouts.app')
@section('header') Absensi Saya @endsection
@section('content')
<div class="bg-white shadow sm:rounded-lg p-6">
    {{-- Tombol Clock In/Out --}}
    <div class="mb-6 flex flex-col sm:flex-row gap-4">
        <button onclick="clockIn()"
            class="bg-green-600 text-white px-6 py-3 rounded-lg font-semibold w-full sm:w-auto">
            ✅ Absen Masuk
        </button>
        <button onclick="clockOut()"
            class="bg-red-600 text-white px-6 py-3 rounded-lg font-semibold w-full sm:w-auto">
            🚪 Absen Pulang
        </button>
    </div>

    {{-- Tabel riwayat --}}
    <div class="overflow-x-auto">
        <table class="w-full text-sm whitespace-nowrap sm:whitespace-normal">
            <thead>
                <tr class="bg-gray-100">
                    <th class="p-3 text-left">Tanggal</th>
                    <th class="p-3 text-left">Jam Masuk</th>
                    <th class="p-3 text-left">Jam Pulang</th>
                    <th class="p-3 text-left">Status Masuk</th>
                    <th class="p-3 text-left">Status Keluar</th>
                </tr>
            </thead>
            <tbody>
                @foreach($attendances as $att)
                <tr class="border-b hover:bg-gray-50 transition-colors">
                    <td class="p-3">{{ \Carbon\Carbon::parse($att->date)->translatedFormat('d F Y') }}</td>
                    <td class="p-3 font-semibold">{{ $att->clock_in ? \Carbon\Carbon::parse($att->clock_in)->format('H:i') : '-' }}</td>
                    <td class="p-3 font-semibold">{{ $att->clock_out ? \Carbon\Carbon::parse($att->clock_out)->format('H:i') : '-' }}</td>
                    <td class="p-3">
                        <span class="px-2 py-1 rounded text-xs
                            {{ $att->status === 'present' ? 'bg-green-100 text-green-700' : '' }}
                            {{ $att->status === 'late' ? 'bg-yellow-100 text-yellow-700' : '' }}
                            {{ $att->status === 'absent' ? 'bg-red-100 text-red-700' : '' }}
                            {{ in_array($att->status, ['sick', 'leave']) ? 'bg-blue-100 text-blue-700' : '' }}">
                            {{ $att->status === 'present' ? 'Tepat' : ($att->status === 'late' ? 'Terlambat' : ucfirst($att->status)) }}
                        </span>
                    </td>
                    <td class="p-3">
                        @if($att->clock_out)
                            <span class="px-2 py-1 rounded text-xs
                                {{ $att->checkout_status === 'cukup' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                {{ ucfirst($att->checkout_status) }}
                            </span>
                        @else
                            -
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-4">
        {{ $attendances->links() }}
    </div>
</div>

{{-- Script geolokasi --}}
<script>
function clockIn() {
    navigator.geolocation.getCurrentPosition(function(pos) {
        fetch("{{ route('attendances.check-in') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                latitude: pos.coords.latitude,
                longitude: pos.coords.longitude
            })
        }).then(r => r.json()).then(d => {
            alert(d.message);
            location.reload();
        }).catch(err => {
            alert('Terjadi kesalahan pada server saat absen masuk.');
            console.error(err);
        });
    }, () => alert('Izinkan akses lokasi untuk absensi.'));
}

function clockOut() {
    navigator.geolocation.getCurrentPosition(function(pos) {
        fetch("{{ route('attendances.check-out') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                latitude: pos.coords.latitude,
                longitude: pos.coords.longitude
            })
        }).then(r => r.json()).then(d => {
            alert(d.message);
            location.reload();
        }).catch(err => {
            alert('Terjadi kesalahan pada server saat absen pulang.');
            console.error(err);
        });
    }, () => alert('Izinkan akses lokasi untuk absensi.'));
}
</script>
@endsection
