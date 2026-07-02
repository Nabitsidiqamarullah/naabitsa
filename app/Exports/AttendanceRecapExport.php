<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Carbon\Carbon;

class AttendanceRecapExport implements FromArray, WithHeadings, WithStyles
{
    protected $recapData;
    protected $summary;
    protected $month;
    protected $year;
    protected $workDays;
    protected $department;

    public function __construct($recapData, $summary, $month, $year, $workDays, $department = null)
    {
        $this->recapData = $recapData;
        $this->summary = $summary;
        $this->month = $month;
        $this->year = $year;
        $this->workDays = $workDays;
        $this->department = $department;
    }

    public function array(): array
    {
        $data = [];
        
        // Tambah title dan periode
        $data[] = ['REKAP ABSENSI KARYAWAN'];
        $data[] = ['Periode: ' . Carbon::create($this->year, $this->month, 1)->translatedFormat('F Y')];

        if ($this->department) {
            $data[] = ['Divisi: ' . $this->department];
        }

        $data[] = ['Hari Kerja Efektif: ' . $this->workDays . ' hari'];
        $data[] = []; // Blank row

        // Data karyawan (header akan ditambah otomatis)
        foreach ($this->recapData as $recap) {
            $employee = $recap['employee'];
            $data[] = [
                count($data) - 5, // No
                $employee->name,
                $employee->department,
                $recap['present'],
                $recap['late'],
                $recap['absent'],
                $recap['leave'],
                $recap['sick'],
                $recap['total_days'],
                $recap['total_hours']
            ];
        }

        $data[] = []; // Blank row

        // Summary
        $data[] = ['RINGKASAN'];
        $data[] = ['Total Hadir', $this->summary['total_present']];
        $data[] = ['Total Terlambat', $this->summary['total_late']];
        $data[] = ['Total Absen', $this->summary['total_absent']];
        $data[] = ['Total Cuti', $this->summary['total_leave']];
        $data[] = ['Total Sakit', $this->summary['total_sick']];
        $data[] = ['Total Jam Kerja', $this->summary['total_hours'] . ' jam'];

        return $data;
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama Karyawan',
            'Divisi',
            'Hadir',
            'Terlambat',
            'Absen',
            'Cuti',
            'Sakit',
            'Total Hari',
            'Total Jam'
        ];
    }

    public function styles(Worksheet $sheet)
    {
        // Set column widths
        $sheet->getColumnDimension('A')->setWidth(5);
        $sheet->getColumnDimension('B')->setWidth(25);
        $sheet->getColumnDimension('C')->setWidth(18);
        $sheet->getColumnDimension('D')->setWidth(10);
        $sheet->getColumnDimension('E')->setWidth(12);
        $sheet->getColumnDimension('F')->setWidth(10);
        $sheet->getColumnDimension('G')->setWidth(10);
        $sheet->getColumnDimension('H')->setWidth(10);
        $sheet->getColumnDimension('I')->setWidth(12);
        $sheet->getColumnDimension('J')->setWidth(12);

        return [];
    }
}

