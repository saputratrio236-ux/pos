@extends('layouts.app')
@section('content_title', 'Dashboard')
@section('content')
<div class="row">
    <x-dashboard-card type="bg-info" icon="fas fa-users" label="Total Users" value="{{ $totalUsers }}" />
    <x-dashboard-card type="bg-warning" icon="fas fa-suitcase" label="Total Produk" value="{{ $totalProduk }}" />
    <x-dashboard-card type="bg-success" icon="fas fa-shopping-bag" label="Total Order" value="{{ $totalOrder }}" />
    <x-dashboard-card type="bg-teal" icon="fas fa-dollar-sign" label="Total Pendapatan" value="{{ $totalPendapatan }}" />
</div>
<div class="row">
    <div class="col-8">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title text-bold">Transaksi Terakhir</h4>
            </div>
            <div class="card-body">
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th class="text-center">No</th>
                            <th class="text-center">Tanggal Transaksi</th>
                            <th class="text-center">Nomor Transaksi</th>
                            <th class="text-center">Jumlah Item</th>
                            <th class="text-center">Total Harga</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($latestOrder as $index => $item)
                            <tr>
                                <td class="text-center">{{ $index + 1 }}</td>
                                <td class="text-center">{{ $item->tanggal_transaksi }}</td>
                                <td class="text-center">{{ $item->nomor_pengeluaran }}</td>
                                <td class="text-center">{{ $item->items->count() }} <small>Item</small> </td>
                                <td>Rp. {{ number_format($item->total_harga) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="card-footer">
                Menampilkan 5 Data Transaksi Terbaru
            </div>
        </div>
    </div>
    <div class="col-4">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title text-bold">Produk Terlaris</h4>
            </div>
            <div class="card-body">
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th class="text-center">No</th>
                            <th class="text-center">Nama Produk</th>
                            <th class="text-center">Jumlah Terjual</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($produkTerlaris as $index=> $item)
                           <tr>
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td class="text-center">{{ $item->nama_produk }}</td>
                            <td>Rp. {{ number_format($item->total_terjual) }}</td>
                           </tr> 
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="card-footer">
                Menampilkan 5 Produk Terlaris Bulan ini
            </div>
        </div>
    </div>
</div>
@endsection