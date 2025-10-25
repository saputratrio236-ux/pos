<table style="border-collapse: collapse; table-layout: fixed; width:100%;" cellpadding="5" cellspacing="0">

    <thead>
        <tr>
            <th colspan="5" style="border: 1px solid black;" align="center">Detail Laporan Pengeluaran Barang</th>
        </tr>
        <tr>
            <th colspan="5" style="border: 1px solid black;" align="center">Tanggal Cetak : {{ $data->tanggal }}</th>
        </tr>
        <tr>
            <th colspan="5" style="border: 1px solid black;" align="center">Pukul : {{ $data->jam }}</th>
        </tr>
        <tr>
            <th colspan="5" style="border: 1px solid black;" align="center">Tanggal Transaksi : {{ $data->tanggal_transaksi }}</th>
        </tr>
        <tr>
            <th colspan="5" style="border: 1px solid black;" align="center">Nama Petugas :{{ $data->nama_petugas }}</th>
        </tr>
        <tr>
            <th colspan="5" style="border: 1px solid black;" align="center">Jumlah Bayar : Rp. {{ number_format($data->bayar) }}</th>
        </tr>
        <tr>
            <th colspan="5" style="border: 1px solid black;" align="center">Kembalian : Rp. {{ number_format($data->kembalian) }}</th>
        </tr>
        <tr>
            <th colspan="5" style="border: 1px solid black;" align="center">Total Harga : Rp. {{ number_format($data->total_harga) }}</th>
        </tr>
        <tr>
            <th style="border: 1px solid black;" width="20" align="center">No</th>
            <th style="border: 1px solid black;" width="20" align="center">Produk</th>
            <th style="border: 1px solid black;" width="20" align="center">Qty</th>
            <th style="border: 1px solid black;" width="20" align="center">Harga</th>
            <th style="border: 1px solid black;" width="20" align="center">Sub Total</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($data->items as $index => $item)
            <tr>
                <td style="border: 1px solid black;" align="center">{{ $index + 1 }}</td>
                <td style="border: 1px solid black;" align="center">{{ $item->nama_produk }}</td>
                <td style="border: 1px solid black;">Rp. {{ number_format($item->qty) }} Pcs</td>
                <td style="border: 1px solid black;">Rp. {{ number_format($item->harga) }}</td>
                <td style="border: 1px solid black;">Rp. {{ number_format($item->sub_total) }}</td>
            </tr>
        @endforeach
        <tr>
            <td colspan="4" style="text-align:right; font-weight:bold; border: 1px solid black;">Total Harga</td>
            <td style="font-weight:bold; border: 1px solid black;">Rp. {{ number_format($data->total_harga) }}</td>
        </tr>
    </tbody>
</table>
