<table border="1" cellspacing="5" cellpadding="5">
    <thead>
        <tr>
            <th colspan="7" style="border: 1px solid black;" align="center">Laporan Pengeluaran Barang</th>
        </tr>
        <tr>
            <th colspan="7" style="border: 1px solid black;" align="center">Tanggal Cetak : {{ $tanggal }}</th>
        </tr>
        <tr>
            <th colspan="7" style="border: 1px solid black;" align="center">Pukul : {{ $jam }}</th>
        </tr>
        <tr>
            <th style="border: 1px solid black;" width="20" align="center">No</th>
            <th style="border: 1px solid black;" width="20" align="center">Nomor Pengeluaran</th>
            <th style="border: 1px solid black;" width="20" align="center">Tanggal Transaksi</th>
            <th style="border: 1px solid black;" width="20" align="center">Total Harga</th>
            <th style="border: 1px solid black;" width="20" align="center">Total Bayar</th>
            <th style="border: 1px solid black;" width="20" align="center">Kembalian</th>
            <th style="border: 1px solid black;" width="20" align="center">Nama Petugas</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($pengeluaranBarang as $index => $item)
            <tr>
                <td style="border: 1px solid black;" align="center">{{ $index + 1 }}</td>
                <td style="border: 1px solid black;" align="center">{{ $item->nomor_pengeluaran }}</td>
                <td style="border: 1px solid black;" align="center">{{ $item->tanggal_transaksi ?? \Carbon\Carbon::parse($item->created_at)->format('d-m-Y') }}</td>
                <td style="border: 1px solid black;">Rp. {{ number_format($item->total_harga) }}</td>
                <td style="border: 1px solid black;">Rp. {{ number_format($item->bayar) }}</td>
                <td style="border: 1px solid black;">Rp. {{ number_format($item->kembalian) }}</td>
                <td style="border: 1px solid black;" align="center">{{ ucwords($item->nama_petugas) }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
