<h1 align="center">Laporan Pengeluaran Barang</h1>
<h3 align="center">Tanggal : {{ $tanggal  }}</h3>
<h3 align="center">Pukul        : {{ $jam  }}</h3>
<hr>


<table width="100%" border='1px' style="border-collapse:collapse;" >
    <thead>
    <tr>
        <th colspan="7" align="center">Tanggal Cetak : {{ $tanggal }}</th>
    </tr>
    <tr>
        <th colspan="7" align="center">Pukul : {{ $jam }}</th>
    </tr>
        <tr style="background-color:#ffc107; color:#000; font-weight:bold;">
            <th width="20" align="center">No</th>
            <th width="20" align="center">Nomor Pengeluaran</th>
            <th width="20" align="center">Tanggal Transaksi</th>
            <th width="20" align="center">Total Harga</th>
            <th width="20" align="center">Total Bayar</th>
            <th width="20" align="center">Kembalian</th>
            <th width="20" align="center">Nama Petugas</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($pengeluaranBarang as $index => $item)
            <tr>
                <td align="center">{{ $index + 1 }}</td>
                <td align="center">{{ $item->nomor_pengeluaran }}</td>
                <td align="center">{{ $item->tanggal_transaksi }}</td>
                <td>Rp. {{ number_format($item->total_harga) }}</td>
                <td>Rp. {{ number_format($item->bayar) }}</td>
                <td>Rp. {{ number_format($item->kembalian) }}</td>
                <td>{{ ucwords($item->nama_petugas) }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

</body>
</html>
