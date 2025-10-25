@extends('layouts.app')
@section('content_title', 'Laporan Penerimaan Barang')
@section('content')
    <div class="card">
        <div class="d-flex justify-content-between align-items-center p-3">
            <div>
                <h3 class="h3">PT POS KASIR</h3>
                <h4 class="h6">Laporan Penerimaan Barang</h4>
            </div>
            <div class="text-right mt-2">
                <div class="text-right">
                    <div class="btn-group dropleft">
                        <button type="button" class="btn btn-sm btn-warning dropdown-toggle" data-toggle="dropdown"
                            aria-expanded="false">
                            <i class="fas fa-print mr-2"></i>
                            Cetak
                        </button>
                        <div class="dropdown-menu dropdown-menu-right">
                            <a class="dropdown-item text-success"
                                href="{{ route('laporan.penerimaan-barang.export-detail-excel', $data->nomor_penerimaan) }}">
                                <i class="fas fa-file-excel mr-1"></i>
                                Excel
                            </a>
                            <a class="dropdown-item text-danger"
                                href="{{ route('laporan.penerimaan-barang.export-pdf-detail', $data->nomor_penerimaan) }}"
                                target="_blank">
                                <i class="fas fa-file-pdf mr-1"></i>
                                PDF
                            </a>
                        </div>
                    </div>
                </div>
                <small class="d-block mt-3">{{ $data->tanggal_penerimaan }}</small>
            </div>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-4">
                    <div class="d-flex align-content-center">
                        <h6 class="text-bold w-50">Distributor</h6>
                        <p>{{ $data->distributor }}</p>
                    </div>
                    <div class="d-flex align-content-center">
                        <h6 class="text-bold w-50">Nomor Faktur</h6>
                        <p>{{ $data->nomor_faktur }}</p>
                    </div>
                </div>
                <div class="col-4">
                    <div class="d-flex align-content-center">
                        <h6 class="text-bold w-50">
                            Nama Petugas <br>
                            Penerima</h6>
                        <p>{{ $data->petugas_penerima }}</p>
                    </div>
                </div>
            </div>
            <div class="row mt-3">
                <table class="table table-sm table-bordered text-center">
                    <thead class="table-warning">
                        <tr>
                            <th class="text-center" style="width: 20px">No</th>
                            <th>Nama Produk</th>
                            <th>Qty</th>
                            <th>Harga Beli</th>
                            <th>Sub Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data->items as $index => $item)
                            <tr>
                                <td class="text-center">{{ $index + 1 }}</td>
                                <td>{{ $item->nama_produk }}</td>
                                <td>{{ number_format($item->qty) }} <small>pcs</small></td>
                                <td>Rp. {{ number_format($item->harga_beli) }}</td>
                                <td>Rp. {{ number_format($item->sub_total) }}</td>
                            </tr>
                        @endforeach
                        <tr>
                            <td colspan="4" class="text-bold text-right">Total Pembelian</td>
                            <td class="text-bold">Rp. {{ number_format($data->total) }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

@endsection
