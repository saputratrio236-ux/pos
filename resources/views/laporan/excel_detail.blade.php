<table border="1" cellspacing="0" cellpadding="5">
    <thead>
        <tr>
            <th colspan="5" style="border: 1px solid black;" align="center">Detail Laporan Penerimaan Barang</th>
        </tr>
        <tr>
            <th colspan="5" style="border: 1px solid black;" align="center">Tanggal Cetak : {{ $tanggal  }}</th>
        </tr>
        <tr>
            <th colspan="5" style="border: 1px solid black;" align="center">Pukul : {{ $jam ?? '_' }}</th>
        </tr>
        <tr>
            <th colspan="5" style="border: 1px solid black;" align="center">Distributor : {{ $data->distributor ?? '_' }}</th>
        </tr>
        <tr>
            <th colspan="5" style="border: 1px solid black;" align="center">Nama Faktur : {{ $data->nomor_faktur ?? '_' }}</th>
        </tr>
        <tr>
            <th colspan="5" style="border: 1px solid black;" align="center">Nama Petugas Penerima : {{ $data->petugas_penerima ?? '_' }}</th>
        </tr>
        <tr>
            <th colspan="5" style="border: 1px solid black;" align="center">Tanggal Penerima : {{ $data->tanggal_penerimaan ?? '_' }}</th>
        </tr>
        <tr>
            <th style="border: 1px solid black;" width="20" align="center">No</th>
            <th style="border: 1px solid black;" width="20" align="center">Nama Produk</th>
            <th style="border: 1px solid black;" width="20" align="center">Qty</th>
            <th style="border: 1px solid black;" width="20" align="center">Harga Beli</th>
            <th style="border: 1px solid black;" width="20" align="center">Sub Total</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($penerimaanBarang as $index => $item)
            <tr>
                <td style="border: 1px solid black;" align="center">{{ $index + 1 }}</td>
                <td style="border: 1px solid black;" align="center">{{ $item->nama_produk }}</td>
                <td style="border: 1px solid black;" align="center">{{ $item->qty }} pcs</td>
                <td style="border: 1px solid black;">Rp {{ number_format($item->harga_beli) }}</td>
                <td style="border: 1px solid black;">Rp {{ number_format($item->sub_total) }}</td>
            </tr>
        @endforeach
        <tr>
            <td colspan="4" style="border: 1px solid black;" align="right"><strong>Total Pembelian</strong></td>
            <td style="border: 1px solid black;"><strong>Rp {{ number_format($penerimaanBarang->sum('sub_total')) }}</strong></td>
        </tr>
    </tbody>
</table>
