<?php

namespace App\Exports;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use App\Models\PengeluaranBarang;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Carbon\Carbon;

class PengeluaranBarangExport implements FromView, WithStyles
{
  public function view(): View
    {
        $data = [
            'pengeluaranBarang' => PengeluaranBarang::orderBy('created_at', 'desc')->get(),
            'tanggal'          => Carbon::now('Asia/Jakarta')->format('d-m-Y'),
            'jam'              => Carbon::now('Asia/Jakarta')->format('H.i.s'),
        ];

        return view('pengeluaran-barang.excel_pengeluaran', $data);
    } 

    public function styles(Worksheet $sheet)
    {
        $sheet->getStyle('A4:G4')->applyFromArray([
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

