<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use App\Models\ItemPengeluaranBarang;
use Carbon\Carbon;
use App\Models\PengeluaranBarang;

class PengeluaranBarangDetailExport implements FromView, WithStyles
{
    protected $nomor_pengeluaran;

    public function __construct($nomor_pengeluaran)
    {
        $this->nomor_pengeluaran = $nomor_pengeluaran;
    }

    public function view(): View
    {
        $pengeluaran = PengeluaranBarang::where('nomor_pengeluaran', $this->nomor_pengeluaran)->firstOrFail();

        $items = ItemPengeluaranBarang::where('nomor_pengeluaran', $this->nomor_pengeluaran)
            ->orderBy('id', 'asc')
            ->get();

        $data = (object)[
            'items' => $items,
            'total_harga' => $items->sum('sub_total'),
            'nomor_pengeluaran' => $this->nomor_pengeluaran,
            'tanggal' => \Carbon\Carbon::now('Asia/Jakarta')->format('d-m-Y'),
            'jam' => \Carbon\Carbon::now('Asia/Jakarta')->format('H:i:s'),
            'tanggal_transaksi' => Carbon::now()->locale('id')->translatedFormat('l, d F Y'),
            'nama_petugas' => $pengeluaran->nama_petugas,
            'bayar' => $pengeluaran->bayar,
            'kembalian' => $pengeluaran->kembalian,
        ];

        return view('pengeluaran-barang.excel_detail', compact('data'));
    }

    public function styles(Worksheet $sheet)
    {
        return [
            9 => [
                'font' => ['bold' => true],
                'alignment' => ['horizontal' => 'center'],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['argb' => 'FFFF00'],
                ],
            ],
        ];
    }
}
