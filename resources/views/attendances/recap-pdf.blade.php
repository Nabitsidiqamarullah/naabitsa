<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Rekap Absensi Karyawan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
        }
        .header h1 {
            margin: 0;
            font-size: 18px;
            font-weight: bold;
        }
        .header p {
            margin: 5px 0;
            font-size: 12px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        table thead {
            background-color: #f3f4f6;
        }
        table th {
            border: 1px solid #d1d5db;
            padding: 10px;
            text-align: left;
            font-weight: bold;
            font-size: 11px;
        }
        table td {
            border: 1px solid #e5e7eb;
            padding: 8px;
            font-size: 11px;
        }
        table tr:nth-child(even) {
            background-color: #f9fafb;
        }
        table tr:hover {
            background-color: #f3f4f6;
        }
        .text-center {
            text-align: center;
        }
        .summary {
            margin-top: 20px;
            padding: 15px;
            background-color: #f9fafb;
            border-radius: 5px;
        }
        .summary h3 {
            margin: 0 0 10px 0;
            font-size: 14px;
        }
        .summary-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 10px;
        }
        .summary-item {
            text-align: center;
        }
        .summary-item-label {
            font-size: 10px;
            color: #666;
            font-weight: bold;
        }
        .summary-item-value {
            font-size: 14px;
            font-weight: bold;
            color: #1f2937;
        }
        .footer {
            margin-top: 30px;
            text-align: right;
            font-size: 10px;
            color: #999;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Rekap Absensi Karyawan</h1>
        <p>Periode: <strong>{{ \Carbon\Carbon::create($year, $month, 1)->translatedFormat('F Y') }}</strong></p>
        @if($department)
            <p>Divisi: <strong>{{ $department }}</strong></p>
        @endif
        <p>Hari Kerja Efektif: <strong>{{ $workDays }} hari</strong></p>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 25%;">Nama Karyawan</th>
                <th style="width: 18%;">Divisi</th>
                <th style="width: 10%; text-align: center;">Hadir</th>
                <th style="width: 12%; text-align: center;">Terlambat</th>
                <th style="width: 10%; text-align: center;">Absen</th>
                <th style="width: 10%; text-align: center;">Cuti</th>
                <th style="width: 10%; text-align: center;">Sakit</th>
                <th style="width: 12%; text-align: center;">Total Hari</th>
                <th style="width: 12%; text-align: center;">Total Jam</th>
            </tr>
        </thead>
        <tbody>
            @forelse($recapData as $recap)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td>{{ $recap['employee']->name }}</td>
                    <td>{{ $recap['employee']->department }}</td>
                    <td class="text-center">{{ $recap['present'] }}</td>
                    <td class="text-center">{{ $recap['late'] }}</td>
                    <td class="text-center">{{ $recap['absent'] }}</td>
                    <td class="text-center">{{ $recap['leave'] }}</td>
                    <td class="text-center">{{ $recap['sick'] }}</td>
                    <td class="text-center">{{ $recap['total_days'] }}</td>
                    <td class="text-center">{{ number_format($recap['total_hours'], 1) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" class="text-center">Tidak ada data absensi untuk periode ini</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="summary">
        <h3>Ringkasan</h3>
        <div class="summary-grid">
            <div class="summary-item">
                <div class="summary-item-label">Total Hadir</div>
                <div class="summary-item-value">{{ $summary['total_present'] }}</div>
            </div>
            <div class="summary-item">
                <div class="summary-item-label">Total Terlambat</div>
                <div class="summary-item-value">{{ $summary['total_late'] }}</div>
            </div>
            <div class="summary-item">
                <div class="summary-item-label">Total Absen</div>
                <div class="summary-item-value">{{ $summary['total_absent'] }}</div>
            </div>
            <div class="summary-item">
                <div class="summary-item-label">Total Cuti</div>
                <div class="summary-item-value">{{ $summary['total_leave'] }}</div>
            </div>
            <div class="summary-item">
                <div class="summary-item-label">Total Sakit</div>
                <div class="summary-item-value">{{ $summary['total_sick'] }}</div>
            </div>
        </div>
        <p style="margin-top: 10px; text-align: center;">
            <strong>Total Jam Kerja: {{ number_format($summary['total_hours'], 1) }} jam</strong>
        </p>
    </div>

    <div class="footer">
        <p>Dihasilkan pada: {{ now()->format('d F Y H:i') }}</p>
    </div>
</body>
</html>
