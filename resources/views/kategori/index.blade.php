@extends('layouts.app')
@section('content_title', 'Data Kategori')
@section('content')
    <div class="card">
        <div class="p-2 d-flex justify-content-between border">
            <h4 class="h5">Data Kategori Barang</h4>
            <div>
                <x-kategori.form-kategori />
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-bordered table-hover text-center" id="table2">
                    <thead class="table-warning">
                        <tr>
                            <th class="text-center">No</th>
                            <th class="text-center">Nama Kategori</th>
                            <th class="text-center">Deskripsi</th>
                            <th>Foto Produk</th>
                            <th class="text-center">Opsi</th>

                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($kategori as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $item->nama_kategori }}</td>
                                <td>{{ $item->deskripsi }}</td>
                                  <td>
                            @if($item->foto)
                                <img src="{{ asset('storage/' . $item->foto) }}" 
                                     alt="Foto Produk" 
                                     class="img-thumbnail"
                                     style="width:80px; height:80px; object-fit:cover;">
                            @else
                                -
                            @endif
                        </td>
                                <td>
                                    <div class="d-flex justify-content-center">
                                        <x-kategori.form-kategori :id="$item->id" />
                                        <form id="delete-form-{{ $item->id }}"
                                            action="{{ route('master-data.kategori.destroy', $item->id) }}" method="POST"
                                            style="display: none;">
                                            @csrf
                                            @method('DELETE')
                                        </form>
                                        <button class="btn btn-danger mx-1 btn-delete" data-id="{{ $item->id }}">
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
    </div>

@endsection
@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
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
                autoWidth: false,
                lengthChange: false
            });
            $('#table2_filter input')
                .attr('placeholder', 'Pencarian...')
                .css({
                    'width': '400px',
                    'height': '40px',
                    'font-size': '16px',
                    'padding': '5px 5px'
                });
            $('.btn-delete').on('click', function() {
                let id = $(this).data('id');
                Swal.fire({
                    title: 'Yakin hapus kategori?',
                    text: "Data akan dihapus secara permanen!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Ya,Hapus',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $('#delete-form-' + id).submit();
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
