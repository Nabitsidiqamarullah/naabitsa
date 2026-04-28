@extends('layouts.app')
@section('header') Absensi Saya @endsection
@section('content')
<div class="bg-white shadow sm:rounded-lg p-6">
    {{-- Tombol Clock In/Out --}}
    <div class="mb-6 flex gap-4">
        <button onclick="clockIn()"
            class="bg-green-600 text-white px-6 py-3 rounded-lg font-semibold">
            ✅ Absen Masuk
        </button>
        <button onclick="clockOut()"
            class="bg-red-600 text-white px-6 py-3 rounded-lg font-semibold">
            🚪 Absen Pulang
        </button>
    </div>

    {{-- Tabel riwayat --}}
    <table class="w-full text-sm">
        <thead>
            <tr class="bg-gray-100">
                <th class="p-3 text-left">Tanggal</th>
                <th class="p-3 text-left">Jam Masuk</th>
                <th class="p-3 text-left">Jam Pulang</th>
                <th class="p-3 text-left">Status</th>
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
                        {{ $att->status === 'absent' ? 'bg-red-100 text-red-700' : '' }}">
                        {{ $att->status === 'present' ? 'Hadir' : ($att->status === 'late' ? 'Terlambat' : 'Tidak Hadir') }}
                    </span>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    {{ $attendances->links() }}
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
