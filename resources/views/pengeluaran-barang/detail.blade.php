@extends('layouts.app')
@section('content_title', 'Laporan Pengeluaran Barang')
@section('content')
    <div class="card">
        <div class="card-header">
            <h4 class="card-title">Laporan Pengeluaran Barang (Transaksi) #{{ $data->nomor_pengeluaran }} </h4>
            <div class="text-right">
                <div class="btn-group dropleft">
                    <button type="button" class="btn btn-sm btn-warning dropdown-toggle" data-toggle="dropdown"
                        aria-expanded="false">
                        <i class="fas fa-print mr-1"></i>
                        Cetak
                    </button>
                    <div class="dropdown-menu dropdown-menu-right">
                        <a class="dropdown-item text-success"
                            href="{{ route('laporan.pengeluaran-barang.export-detail-excel', $data->nomor_pengeluaran) }}">
                            <i class="fas fa-file-excel mr-1"></i>
                            Excel
                        </a>
                        <a class="dropdown-item text-danger"
                            href="{{ route('laporan.pengeluaran-barang.export-pdf-detail', $data->nomor_pengeluaran) }}"
                            target="_blank">
                            <i class="fas fa-file-pdf mr-1"></i>
                            PDF
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-body">
            <p class="m-0">Tanggal Transaksi : <strong>{{ $data->tanggal_transaksi }}</strong></p>
            <p class="m-0">Nama Petugas : <strong>{{ $data->nama_petugas }}</strong></p>
            <p class="m-0">Jumlah Bayar : <strong>Rp. {{ number_format($data->bayar) }}</strong></p>
            <p class="m-0">Kembalian : <strong>Rp. {{ number_format($data->kembalian) }}</strong></p>
            <p class="m-0">Total Harga : <strong>Rp. {{ number_format($data->total_harga) }}</strong></p>
            <table class="table table-sm table-bordered mt-3">
                <thead class="table-warning">
                    <tr>
                        <th class="text-center" style="width: 20px">No</th>
                        <th>Produk</th>
                        <th>Qty</th>
                        <th>Harga</th>
                        <th>Sub Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($data->items as $index => $item)
                        <tr>
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td>{{ $item->nama_produk }}</td>
                            <td>{{ number_format($item->qty) }}Pcs</td>
                            <td>Rp. {{ number_format($item->harga) }}</td>
                            <td>Rp. {{ number_format($item->sub_total) }}</td>
                        </tr>
                    @endforeach
                    <tr>
                        <td colspan="4" class="text-right text-bold">
                            Total Harga
                        </td>
                        <td class="text-bold">
                            Rp. {{ number_format($data->total_harga) }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
@endsection
