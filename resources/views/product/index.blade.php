@extends('layouts.app')
@section('content_title', 'Data Produk')
@section('content')

    <div class="card">
        <div class="p-2 d-flex justify-content-between border">
            <h4 class="h5">Data Product</h4>
            <div>
                <x-product.form-product />
            </div>
        </div>
        <div class="card-body">
            <table class="table table-striped table-bordered table-hover" id="table2">
                <thead class="table-warning">
                    <tr>
                        <th class="text-center">No</th>
                        <th class="text-center">SKU</th>
                        <th class="text-center">Nama Produk</th>
                        <th class="text-center">Harga Jual</th>
                        <th class="text-center">Harga Beli</th>
                        <th class="text-center">Stok</th>
                        <th class="text-center">Aktif</th>
                        <th class="text-center">Opsi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($products as $index => $product)
                        <tr>
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td class="text-center">{{ $product->sku }}</td>
                            <td class="text-center">{{ $product->nama_produk }}</td>
                            <td>Rp. {{ number_format($product->harga_jual) }}</td>
                            <td>Rp. {{ number_format($product->harga_beli_pokok) }}</td>
                            <td class="text-center">{{ number_format($product->stok) }}</td>
                            <td class="text-center">
                                <p class="badge {{ $product->is_active ? 'badge-success' : 'badge-danger' }}">
                                    {{ $product->is_active ? 'Aktif' : 'Tidak Aktif' }}
                                </p>
                            </td>
                            <td>
                                <div class="d-flex justify-content-center">
                                    <x-product.form-product :id="$product->id" />

                                    <form id="delete-form-{{ $product->id }}"
                                        action="{{ route('master-data.product.destroy', $product->id) }}" method="POST"
                                        style="display: none;">
                                        @csrf
                                        @method('DELETE')
                                    </form>

                                    <button class="btn btn-danger mx-1 btn-delete" data-id="{{ $product->id }}">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>

                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

@endsection
@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
@endpush
@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#table2').DataTable({
                responsive: true,
                paging: false,
                searching: true,
                ordering: false,
                info: false,
                autoWidth: false

            });
            $('#table2_filter input')
                .attr('placeholder', 'Pencarian...')
                .css({
                    'width': '400px',
                    'height': '40px',
                    'font-size': '16px',
                    'padding': '5px 5px'
                });

            $(document).on('click', '.btn-delete', function(e) {
                e.preventDefault();
                let productId = $(this).data('id');

                Swal.fire({
                    title: 'Yakin hapus produk?',
                    text: "Data akan dihapus secara permanen!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Ya,Hapus',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $('#delete-form-' + productId).submit();
                    }
                });
            });

            @if (session('swal_success'))
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil',
                    html: @json(session('swal_success'))
                });
            @endif

            @if (session('swal_error'))
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal...',
                    html: @json(session('swal_error'))
                });
            @endif
        });
    </script>
@endpush
