<h1 align="center">Detail Laporan Pengeluaran Barang</h1>
<h3 align="center">Tanggal Cetak : {{ $tanggal }}</h3>
<h3 align="center">Pukul : {{ $jam }}</h3>
<hr>
<table width="100%" border="1" style="border-collapse:collapse; font-size:13px;">
    <thead>
        <tr>
            <th colspan="5" align="center">Tanggal Cetak : {{ $tanggal }}</th>
        </tr>
        <tr>
            <th colspan="5" align="center">Pukul : {{ $jam }}</th>
        </tr>
        <tr>
            <th colspan="5" align="center">Tanggal Transaksi : {{ $data->tanggal_transaksi}}</th>
        </tr>
        <tr>
            <th colspan="5" align="center">Nama Petugas : {{ $data->nama_petugas }}</th>
        </tr>
        <tr>
            <th colspan="5" align="center">Jumlah Bayar : Rp. {{ number_format($data->bayar) }}</th>
        </tr>
        <tr>
            <th colspan="5" align="center">Kembalian : Rp. {{ number_format($data->kembalian) }}</th>
        </tr>
        <tr>
            <th colspan="5" align="center">Total Harga : Rp. {{ number_format($data->total_harga) }}</th>
        </tr>
        <tr style="background-color:#ffc107; color:#000; font-weight:bold;">
            <th width="20" align="center">No</th>
            <th width="20" align="center">Nama Produk</th>
            <th width="20" align="center">Qty</th>
            <th width="20" align="center">Harga</th>
            <th width="20" align="center">Sub Total</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($data->items as $index => $item)
        <tr>
            <td align="center">{{ $index + 1 }}</td>
            <td align="center">{{ $item->nama_produk }}</td>
            <td align="center">{{ $item->qty }}</td>
            <td>Rp. {{ number_format($item->harga) }}</td>
            <td>Rp. {{ number_format($item->sub_total) }}</td>
        </tr>
        @endforeach
        <tr style="background-color:#e9ecef; font-weight:bold;">
            <td colspan="4" align="right">Total Harga</td>
            <td>Rp. {{ number_format($data->total_harga) }}</td>
        </tr>
    </tbody>
</table>
