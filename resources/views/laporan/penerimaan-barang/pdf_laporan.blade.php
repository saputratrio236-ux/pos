<h1 align="center">Laporan Penerimaan Barang</h1>
<h3 align="center">Tanggal : {{ $tanggal  }}</h3>
<h3 align="center">Pukul        : {{ $jam  }}</h3>
<hr>
   <table width="100%" border='1px' style="border-collapse:collapse;">
        <thead>
            <tr>
                <th colspan="6" align="center">Laporan Penerimaan Barang</th>
            </tr>
            <tr>
                <th colspan="6" align="center">Tanggal Cetak : {{ $tanggal }}</th>
            </tr>
            <tr  style="background-color:#ffc107; color:#000; font-weight:bold;">
                <th width="20" align="center">No</th>
                <th width="20" align="center">Nomor Penerimaan</th>
                <th width="20" align="center">Nomor Faktur</th>
                <th width="20" align="center">Distributor</th>
                <th width="20" align="center">Tanggal Masuk</th>
                <th width="20" align="center">Petugas Penerima</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($penerimaanBarang as $index => $item)
                <tr>
                    <td align="center">{{ $loop->iteration }}</td>
                    <td align="center">{{ $item->nomor_penerimaan }}</td>
                    <td align="center">{{ $item->nomor_faktur }}</td>
                    <td align="center">{{ $item->distributor }}</td>
                    <td align="center">{{ $item->tanggal_penerimaan }}</td>
                    <td align="center">{{ $item->petugas_penerima }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
