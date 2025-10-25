<?php

namespace App\Exports;

use App\Models\PenerimaanBarang;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Carbon\Carbon; 

class PenerimaanBarangDetailExport implements FromView, WithStyles
{
    protected $nomor_penerimaan;

    public function __construct($nomor_penerimaan)
    {
        $this->nomor_penerimaan = $nomor_penerimaan;
    }

    public function view(): View
    {
        $penerimaan = PenerimaanBarang::with('items')
            ->where('nomor_penerimaan', $this->nomor_penerimaan)
            ->first();

        if ($penerimaan) {
            foreach ($penerimaan->items as $item) {
                $item->sub_total = $item->qty * $item->harga_beli;
            }

            $penerimaan->tanggal_penerimaan = \Carbon\Carbon::parse($penerimaan->created_at)
                ->locale('id')
                ->translatedFormat('l, d F Y');
        }

        return view('laporan.excel_detail', [
            'data'  => $penerimaan,
            'penerimaanBarang' => $penerimaan->items ?? collect(),
            'tanggal' => \Carbon\Carbon::now('Asia/Jakarta')->format('d-m-Y'),
            'jam'     => \Carbon\Carbon::now('Asia/Jakarta')->format('H:i:s'),
        ]);
    }

   public function styles(Worksheet $sheet)
{
    // Lokasi header tabel (No, Nama Produk, Qty, Harga Beli, Sub Total)
    $headerRange = 'A8:E8'; // sesuaikan baris & kolom header tabel

    $sheet->getStyle($headerRange)->applyFromArray([
        'font' => [
            'bold' => true,
            'color' => ['rgb' => '000000'], // hitam
        ],
        'fill' => [
            'fillType'   => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
            'startColor' => ['rgb' => 'FFFF00'], // kuning
        ],
        'alignment' => [
            'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
            'vertical'   => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
        ],
        'borders' => [
            'allBorders' => [
                'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                'color' => ['rgb' => '000000'],
            ],
        ],
    ]);
}

}
