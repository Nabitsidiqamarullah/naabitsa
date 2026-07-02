<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Carbon\Carbon;

class OvertimeRecapExport implements FromArray, WithHeadings, WithStyles
{
    protected $recapData;
    protected $summary;
    protected $month;
    protected $year;

    public function __construct($recapData, $summary, $month, $year)
    {
        $this->recapData = $recapData;
        $this->summary = $summary;
        $this->month = $month;
        $this->year = $year;
    }

    public function array(): array
    {
        $data = [];
        
        // Add title and period
        $data[] = ['REKAP LEMBUR KARYAWAN'];
        $data[] = ['Periode: ' . Carbon::create($this->year, $this->month, 1)->translatedFormat('F Y')];
        $data[] = []; // Blank row

        // Add Data
        $no = 1;
        foreach ($this->recapData as $recap) {
            $data[] = [
                $no++,
                $recap['employee']->name,
                $recap['employee']->department ?? '-',
                $recap['total_days'],
                $recap['total_hours'],
                $recap['total_amount']
            ];
        }

        $data[] = []; // Blank row

        // Summary
        $data[] = ['RINGKASAN'];
        $data[] = ['Total Hari Lembur (Keseluruhan)', $this->summary['total_days']];
        $data[] = ['Total Jam Lembur (Keseluruhan)', $this->summary['total_hours'] . ' Jam'];
        $data[] = ['Total Pembayaran Lembur', 'Rp ' . number_format($this->summary['total_amount'], 0, ',', '.')];

        return $data;
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama Karyawan',
            'Divisi',
            'Total Hari Lembur',
            'Total Jam Lembur',
            'Total Pembayaran (Rp)'
        ];
    }

    public function styles(Worksheet $sheet)
    {
        // Set column widths
        $sheet->getColumnDimension('A')->setWidth(5);
        $sheet->getColumnDimension('B')->setWidth(30);
        $sheet->getColumnDimension('C')->setWidth(20);
        $sheet->getColumnDimension('D')->setWidth(20);
        $sheet->getColumnDimension('E')->setWidth(20);
        $sheet->getColumnDimension('F')->setWidth(25);

        // Make Title Bold
        $sheet->getStyle('A1')->getFont()->setBold(true);
        $sheet->getStyle('A1')->getFont()->setSize(14);
        $sheet->getStyle('A2')->getFont()->setBold(true);
        
        // Make Headings Bold (row 4)
        $sheet->getStyle('A4:F4')->getFont()->setBold(true);

        return [];
    }
}
