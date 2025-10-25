<?php

namespace App\Exports;
use App\Models\PenerimaanBarang;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Carbon\Carbon; 

class PenerimaanBarangExport implements FromView, WithStyles
{
  public function view(): View
    {
        $data = [
            'penerimaanBarang' => PenerimaanBarang::orderBy('created_at', 'desc')->get(),
          'tanggal' => \Carbon\Carbon::now('Asia/Jakarta')->format('d-m-Y'),
          'jam'     => \Carbon\Carbon::now('Asia/Jakarta')->format('H:i:s'),

        ];

        return view('laporan.excel_laporan', $data);
    } 

    public function styles(Worksheet $sheet)
{
    $sheet->getStyle('A4:F4')->applyFromArray([
        'font' => [
            'bold' => true,
            'color' => ['rgb' => '000000'],
        ],
        'fill' => [
            'fillType'   => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
            'startColor' => ['rgb' => 'FFFF00'],
        ],
        'alignment' => [
            'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
            'vertical'   => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
        ],
    ]);
}

}
