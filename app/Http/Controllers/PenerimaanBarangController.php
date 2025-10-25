<?php

namespace App\Http\Controllers;

use App\Models\ItemPenerimaanBarang;
use App\Models\PenerimaanBarang;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\PenerimaanBarangExport;
use App\Exports\PenerimaanBarangDetailExport;
use Illuminate\Support\Facades\Validator;




class PenerimaanBarangController extends Controller
{
    public function index()
    {
        return view('penerimaan-barang.index');
    }

    public function store(Request $request)
    {

        $request->validate([
            'distributor'   => 'required',
            'nomor_faktur'  => 'required',
            'produk'        => 'required|array|min:1',
        ], [
            'distributor.required'  => 'Distributor harus diisi',
            'nomor_faktur.required' => 'Nomor Faktur harus diisi',
            'produk.required'       => 'Produk harus diisi',
        ]);

        try {
        $newData = PenerimaanBarang::create([
            'nomor_penerimaan'  => PenerimaanBarang::nomorPenerimaan(),
            'distributor'       => $request->distributor,
            'nomor_faktur'      => $request->nomor_faktur,
            'petugas_penerima'  => Auth::user()->name,
        ]);

        $produk = $request->produk;
        foreach ($produk as $item) {
            ItemPenerimaanBarang::create([
                'nomor_penerimaan'  => $newData->nomor_penerimaan,
                'nama_produk'       => $item['nama_produk'],
                'qty'               => $item['qty'],
                'harga_beli'        => $item['harga_beli'],
                'sub_total'         => $item['sub_total'],
            ]);

            Product::where('id', $item['produk_id'])->increment('stok', $item['qty']);
        }

       return redirect()->route('penerimaan-barang.index')
            ->with('swal_success', 'Data berhasil ditambahkan');
    } catch (\Exception $e) {
        return redirect()->route('penerimaan-barang.index')
            ->with('swal_error', 'Terjadi kesalahan: ' . $e->getMessage());
    }

    }

   public function laporan()
{
    $penerimaanBarang = PenerimaanBarang::orderBy('created_at', 'desc')->get()->map(function ($item) {
        $item->tanggal_penerimaan = \Carbon\Carbon::parse($item->created_at)
            ->locale('id')
            ->translatedFormat('l, d F Y');
        $item->tanggal_raw = \Carbon\Carbon::parse($item->created_at)->format('Y-m-d');
        return $item;
    });

    return view('laporan.penerimaan-barang.laporan', compact('penerimaanBarang'));
}


    public function detailLaporan(String $nomorPenerimaan)
    {
        $data = PenerimaanBarang::with('items')->where('nomor_penerimaan', $nomorPenerimaan)->first();
        $data->tanggal_penerimaan = Carbon::parse($data->created_at)->locale('id')->translatedFormat('l, d F Y');
        $data->total = $data->items->sum('sub_total');
        return view('laporan.penerimaan-barang.detail', compact('data'));
    }


     public function update(Request $request, $id)
{
    $validator = Validator::make($request->all(), [
        'nomor_penerimaan'            => 'required|string|max:50',
        'nomor_faktur'                => 'required|string|max:100',
        'distributor'                 => 'required|string|max:255',
        'tanggal_penerimaan'          => 'required|date',
        'petugas_penerima'            => 'required|string|max:255',
    ], [
        'nomor_penerimaan.required'   => 'Nomor penerimaan harus diisi',
        'nomor_faktur.required'       => 'Nomor faktur harus diisi',
        'distributor.required'        => 'Distributor harus diisi',
        'tanggal_penerimaan.required' => 'Tanggal penerimaan harus diisi',
        'petugas_penerima.required'   => 'Petugas penerima harus diisi',
    ]);

    if ($validator->fails()) {
        return back()
            ->withErrors($validator)
            ->withInput()
            ->with('swal_error', implode('<br>', $validator->errors()->all())); 
    }

    try {
        $penerimaan = PenerimaanBarang::findOrFail($id);
        $penerimaan->update([
            'nomor_penerimaan'   => $request->nomor_penerimaan,
            'nomor_faktur'       => $request->nomor_faktur,
            'distributor'        => $request->distributor,
            'tanggal_penerimaan' => $request->tanggal_penerimaan,
            'petugas_penerima'   => $request->petugas_penerima,
        ]);

        return redirect()->route('laporan.penerimaan-barang.laporan')
            ->with('swal_success', 'Data berhasil diupdate');
    } catch (\Exception $e) {
        return back()->with('swal_error', 'Gagal update: ' . $e->getMessage());
    }
}

   public function destroy($id)
    {
        try {
            $penerimaan = PenerimaanBarang::with('items')->findOrFail($id);
            foreach ($penerimaan->items as $item) {
                $item->delete();
            }
            $penerimaan->delete();
            return redirect()->route('laporan.penerimaan-barang.laporan')
                             ->with('swal_success', 'Data berhasil dihapus');
        } catch (\Exception $e) {
            return back()->with('swal_error', 'Gagal hapus: ' . $e->getMessage());
        }
    }



    public function exportPdf()
    {
        $penerimaanBarang = PenerimaanBarang::orderBy('created_at', 'desc')->get()->map(function ($item) {
            $item->tanggal_penerimaan = Carbon::parse($item->created_at)->locale('id')->translatedFormat('l, d F Y');
            return $item;
        });

     $tanggal = Carbon::now('Asia/Jakarta')->format('d-m-Y');
     $jam     = Carbon::now('Asia/Jakarta')->format('H:i:s');

        $pdf = Pdf::loadView('laporan.penerimaan-barang.pdf_laporan', [
            'penerimaanBarang' => $penerimaanBarang,
            'tanggal' => $tanggal,
            'jam' => $jam,
        ]);

        return $pdf->setPaper('a4', 'landscape')->stream('LaporanPenerimaan_' . $tanggal . '.pdf');
    }

    public function exportExcel()
    {
        $filename = Carbon::now('Asia/Jakarta')->format('d-m-Y_H.i.s');
        return Excel::download(new PenerimaanBarangExport, 'Laporan_PenerimaanBarang_' . $filename . '.xlsx');
    }

    public function exportPdfDetail($nomor_penerimaan)
    {
        $data = PenerimaanBarang::with('items')
            ->where('nomor_penerimaan', $nomor_penerimaan)
            ->first();

        if (!$data) {
            toast()->error('Data tidak ditemukan');
            return redirect()->route('laporan.penerimaan-barang.laporan');
        }

        $data->tanggal_penerimaan = Carbon::parse($data->created_at)
            ->locale('id')
            ->translatedFormat('l, d F Y');

        $data->total = $data->items->sum('sub_total');

         $tanggal = Carbon::now('Asia/Jakarta')->format('d-m-Y');
         $jam     = Carbon::now('Asia/Jakarta')->format('H:i:s');

        $pdf = Pdf::loadView('laporan.penerimaan-barang.pdf_detail', [
            'data' => $data,
            'tanggal' => $tanggal,
            'jam' => $jam,
        ]);

        return $pdf->setPaper('a4', 'landscape')->stream('DetailPenerimaan_' . $tanggal . '.pdf');
    }

    public function exportDetailExcel($nomor_penerimaan)
    {
        $filename = 'Detail_PenerimaanBarang_'. Carbon::now('Asia/Jakarta')->format('d-m-Y_H.i.s') . '.xlsx';
        return Excel::download(new PenerimaanBarangDetailExport($nomor_penerimaan), $filename);
    }
}
