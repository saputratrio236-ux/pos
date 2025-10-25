
    <h1 align="center">Detail Laporan Penerimaan Barang</h1>
    <h3 align="center">Tanggal Cetak : {{ $tanggal }}</h3>
    <h3 align="center">Pukul : {{ $jam }}</h3>
    <hr>
    <table width="100%" border="1" style="border-collapse:collapse;">
        <thead>
            <tr>
                <th colspan="5" align="center">Distributor : {{ $data->distributor }}</th>
            </tr>
            <tr>
                <th colspan="5" align="center">Nomor Faktur : {{ $data->nomor_faktur }}</th>
            </tr>
            <tr>
                <th colspan="5" align="center">Nama Petugas Penerima : {{ $data->petugas_penerima }}</th>
            </tr>
            <tr>
                <th colspan="5" align="center">Tanggal Penerimaan : {{ $data->tanggal_penerimaan}}</th>
            </tr>
            <tr  style="background-color:#ffc107; color:#000; font-weight:bold;">
                <th width="20" align="center">No</th>
                <th width="20" align="center">Nama Produk</th>
                <th width="20" align="center">Qty</th>
                <th width="20" align="center">Harga Beli</th>
                <th width="20" align="center">Sub Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data->items as $index => $item)
            <tr>
                <td align="center">{{ $index + 1 }}</td>
                <td align="center">{{ $item->nama_produk }}</td>
                <td align="center">{{ $item->qty }} pcs</td>
                <td>Rp. {{ number_format($item->harga_beli) }}</td>
                <td>Rp. {{ number_format($item->sub_total) }}</td>
            </tr>
            @endforeach
            <tr style="background-color:#e9ecef; font-weight:bold;">
                <td colspan="4" align="right"><strong>Total Pembelian</strong></td>
                <td><strong>Rp. {{ number_format($data->total) }}</strong></td>
            </tr>
        </tbody>
    </table>
</body>
</html>
