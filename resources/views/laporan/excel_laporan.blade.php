<table border="1" cellspacing="0" cellpadding="5">
    <thead>
        <tr>
            <th colspan="6" style="border: 1px solid black;" align="center">Laporan Penerimaan Barang</th>
        </tr>
        <tr>
            <th colspan="6" style="border: 1px solid black;" align="center">Tanggal : {{ $tanggal }}</th>
        </tr>
        <tr>
            <th colspan="6" style="border: 1px solid black;" align="center">Pukul : {{ $jam }}</th>
        </tr>
        <tr>
            <th style="border: 1px solid black;" width="20" align="center">No</th>
            <th style="border: 1px solid black;" width="20" align="center">Nomor Penerimaan</th>
            <th style="border: 1px solid black;" width="20" align="center">Nomor Faktur</th>
            <th style="border: 1px solid black;" width="20" align="center">Distributor</th>
            <th style="border: 1px solid black;" width="20" align="center">Tanggal Masuk</th>
            <th style="border: 1px solid black;" width="20" align="center">Petugas Penerima</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($penerimaanBarang as $index => $item)
            <tr>
                <td style="border: 1px solid black;" align="center">{{ $loop->iteration }}</td>
                <td style="border: 1px solid black;" align="center">{{ $item->nomor_penerimaan }}</td>
                <td style="border: 1px solid black;" align="center">{{ $item->nomor_faktur }}</td>
                <td style="border: 1px solid black;">{{ $item->distributor }}</td>
                <td style="border: 1px solid black;" align="center">{{ \Carbon\Carbon::parse($item->created_at)->format('d-m-Y') }}</td>
                <td style="border: 1px solid black;" align="center">{{ $item->petugas_penerima }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
