<?php

namespace App\Http\Controllers;

use App\Models\ItemPengeluaranBarang;
use App\Models\PengeluaranBarang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Product;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf; 
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\PengeluaranBarangExport;
use App\Exports\PengeluaranBarangDetailExport;
use Illuminate\Support\Facades\Validator;


class PengeluaranBarangController extends Controller
{
    public function index(){
        return View('pengeluaran-barang.index');
        
    }

    public function store(Request $request)
    {
        

        $request->validate([
            'produk'    =>  'required|array|min:1',
            'bayar'     =>  'required|numeric|min:1',
        ], [
            'produk.required'   =>  'Produk harus dipilih',
            'bayar.required'    =>  'Bayar harus diisi',
            'bayar.numeric'     =>  'Bayar harus berupa angka',
            'bayar.min'         =>  'Bayar minimal 1'
            
        ]);

        $produk = collect($request->produk);
        $bayar = $request->bayar;
        $total  = $produk->sum('sub_total');
        $kembalian = intval($bayar) - intval($total);

        if($bayar < $total){
            return redirect()->back()
                ->withInput()
                ->with('error', 'Pembayaran kurang, total: ' . $total);
        }

        $data = PengeluaranBarang::create([
            'nomor_pengeluaran' => PengeluaranBarang::nomorPengeluaran(),
            'nama_petugas'      => auth::user()->name,
            'total_harga'       => $total,
            'bayar'             => $bayar,
            'kembalian'         => $kembalian,
        ]);
        foreach ($produk as $item) {
            ItemPengeluaranBarang::create([
                'nomor_pengeluaran' => $data->nomor_pengeluaran,
                'nama_produk'       => $item['nama_produk'],
                'qty'               => $item['qty'],
                'harga'             => $item['harga_jual'],
                'sub_total'         => $item['sub_total'],

            ]);

            Product::where('id', $item['produk_id'])->decrement('stok', $item['qty']);
        }

        return redirect()->route('pengeluaran-barang.index')
            ->with('success', 'Transaksi berhasil disimpan');
    }

    public function laporan()
    {
        $data = PengeluaranBarang::orderBy('created_at', 'desc')->get()->map(function($item){
            $item->tanggal_transaksi = Carbon::parse($item->created_at)->locale('id')->translatedFormat('l,d F Y');
            return $item;
        });

        return view('pengeluaran-barang.laporan', compact('data'));
    }

    public function detailLaporan(String $nomorPengeluaran) 
    {
        $data = PengeluaranBarang::with('items')->where('nomor_pengeluaran', $nomorPengeluaran)->first();
        $data->total_harga = $data->items->sum('sub_total');
        $data->tanggal_transaksi = Carbon::parse($data->created_at)->locale('id')->translatedFormat('l,d F Y');
        return view('pengeluaran-barang.detail', compact('data'));
    }

    public function update(Request $request, $id)
{
    $validator = Validator::make($request->all(), [
        'nomor_pengeluaran' => 'required|string',
        'total_harga'       => 'required|numeric|min:1',
        'bayar'             => 'required|numeric|min:1',
        'nama_petugas'      => 'required|string',
    ], [
        'nomor_pengeluaran.required' => 'Nomor pengeluaran wajib diisi',
        'total_harga.required'       => 'Total harga wajib diisi',
        'bayar.required'             => 'Bayar wajib diisi',
        'nama_petugas.required'      => 'Nama petugas wajib diisi',
    ]);

         if ($validator->fails()) {
        return redirect()->back()
            ->withErrors($validator)
            ->withInput()
            ->with('swal_error', implode('<br>', $validator->errors()->all()));
         }
    $pengeluaran = PengeluaranBarang::find($id);
    if (!$pengeluaran) {
        return redirect()->back()->with('error', 'Data pengeluaran tidak ditemukan');
    }

    if ($request->nomor_pengeluaran !== $pengeluaran->nomor_pengeluaran) {
        return redirect()->back()->with('error', 'Nomor pengeluaran tidak sesuai dengan data');
    }

    if ($request->bayar < $request->total_harga) {
        return redirect()->back()->with('error', 'Pembayaran kurang dari total harga');
    }

    $pengeluaran->update([
        'nomor_pengeluaran' => $request->nomor_pengeluaran,
        'total_harga'       => $request->total_harga,
        'bayar'             => $request->bayar,
        'kembalian'         => $request->bayar - $request->total_harga,
        'nama_petugas'      => $request->nama_petugas,
    ]);

    return redirect()->route('laporan.pengeluaran-barang.laporan')
                     ->with('success', 'Data pengeluaran berhasil diupdate');
}

 public function destroy($id)
    {
        $pengeluaran = PengeluaranBarang::with('items')->find($id);
        if (!$pengeluaran) {
            return redirect()->back()->with('error', 'Data pengeluaran tidak ditemukan');
        }

        foreach ($pengeluaran->items as $item) { Product::where('nama_produk', $item->nama_produk)
            ->increment('stok', $item->qty);
        }

        $pengeluaran->items()->delete();
        $pengeluaran->delete();

        return redirect()->route('laporan.pengeluaran-barang.laporan')
            ->with('success', 'Data pengeluaran berhasil dihapus');
    }

    public function exportPdf()
{
    $pengeluaranBarang = PengeluaranBarang::orderBy('created_at', 'desc')->get()->map(function($item){
        $item->tanggal_transaksi = Carbon::parse($item->created_at)->locale('id')->translatedFormat('l, d F Y');
        return $item;
    });

    $tanggal = Carbon::now('Asia/Jakarta')->format('d-m-Y');
    $jam     = Carbon::now('Asia/Jakarta')->format('H:i:s');

    $pdf = Pdf::loadView('pengeluaran-barang.pdf_pengeluaran', [
        'pengeluaranBarang' => $pengeluaranBarang,
        'tanggal' => $tanggal,
        'jam' => $jam,
    ]);

    return $pdf->setPaper('a4', 'landscape')->stream('LaporanPengeluaran_' . $tanggal . '.pdf');
}


    public function exportExcel()
    {
        $filename = \Carbon\Carbon::now('Asia/Jakarta')->format('d-m-Y_H.i.s');
        return Excel::download(new PengeluaranBarangExport, 'PengeluaranBarang_' . $filename . '.xlsx');
    }

public function exportPdfDetail($nomor_pengeluaran)
{
    $data = PengeluaranBarang::with('items')
        ->where('nomor_pengeluaran', $nomor_pengeluaran)
        ->firstOrFail();
    $data->tanggal_transaksi = Carbon::parse($data->created_at)
        ->locale('id')
        ->translatedFormat('l, d F Y');
        
    $tanggal = Carbon::now('Asia/Jakarta')->format('d-m-Y');
    $jam     = Carbon::now('Asia/Jakarta')->format('H:i:s');

    $pdf = Pdf::loadView('pengeluaran-barang.pdf_detail', [
        'data' => $data,
        'tanggal' => $tanggal,
        'jam' => $jam,
    ]);
    return $pdf->setPaper('a4', 'portrait')->stream('DetailPengeluaran_' . $tanggal  . '.pdf');
}

public function exportDetailExcel($nomor_pengeluaran)
{
    $filename = 'DetailPengeluaran_' . now()->format('d-m-Y_H.i.s') . '.xlsx';
    return Excel::download(new PengeluaranBarangDetailExport($nomor_pengeluaran), $filename);
}

}
