<?php

namespace App\Http\Controllers;

use App\Models\PenerimaanBarang;
use Illuminate\Http\Request;

class LaporanPenerimaanController extends Controller
{
    public function destroy($id)
    {
        try {
            // Ambil penerimaan beserta itemnya
            $penerimaan = PenerimaanBarang::with('items')->findOrFail($id);

            // Hapus item terkait
            foreach ($penerimaan->items as $item) {
                $item->delete();
            }

            // Hapus penerimaan utama
            $penerimaan->delete();

            return redirect()->route('laporan.penerimaan-barang.laporan')
                             ->with('swal_success', 'Data berhasil dihapus');
        } catch (\Exception $e) {
            return back()->with('swal_error', 'Gagal hapus: ' . $e->getMessage());
        }
    }
}
