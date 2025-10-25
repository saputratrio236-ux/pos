@extends('layouts.app')
@section('content_title', 'Laporan Penerimaan Barang')
@section('content')
    <div class="card">
        <div class="card-header">
            <h4 class="card-title">Laporan Penerimaan Barang</h4>
            <div class="text-right">
                <div class="btn-group dropleft">
                    <button type="button" class="btn btn-sm btn-warning dropdown-toggle" data-toggle="dropdown"
                        aria-expanded="false">
                        <i class="fas fa-print mr-1"></i>
                        Cetak
                    </button>
                    <div class="dropdown-menu dropdown-menu-right">
                        <a class="dropdown-item text-success" href="{{ route('laporan.penerimaan-barang.export-excel') }}">
                            <i class="fas fa-file-excel mr-1"></i>
                            Excel
                        </a>
                        <a class="dropdown-item text-danger" href="{{ route('laporan.penerimaan-barang.export-pdf') }}"
                            target="_blank">
                            <i class="fas fa-file-pdf mr-1"></i>
                            PDF
                        </a>
                    </div>
                </div>
            </div>

        </div>
        <div class="card-body">
            <div claass="table-responsive">
                <table class="table table-sm table-striped table-bordered table-hover" id="table2">
                    <thead class="table-warning">
                        <tr>
                            <th class="text-center">No</th>
                            <th class="text-center">Nomor Penerimaan</th>
                            <th class="text-center">Nomor Faktur</th>
                            <th class="text-center">Distributor</th>
                            <th class="text-center">Tanggal Masuk</th>
                            <th class="text-center">Petugas Penerima</th>
                            <th class="text-center">Opsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($penerimaanBarang as $index => $item)
                            <tr>
                                <td class="text-center">{{ $index + 1 }}</td>
                                <td class="text-center">{{ $item->nomor_penerimaan }}</td>
                                <td class="text-center">{{ $item->nomor_faktur }}</td>
                                <td class="text-center">{{ $item->distributor }}</td>
                                <td>{{ $item->tanggal_penerimaan }}</td>
                                <td class="text-center">{{ $item->petugas_penerima }}</td>
                                <td class="text-center">
                                    <a href="{{ route('laporan.penerimaan-barang.detail-laporan', $item->nomor_penerimaan) }}"
                                        class="btn btn-primary mx-1"> <i class="fas fa-eye"></i>
                                    </a>
                                    <button type="button" class="btn btn-warning mx-1" data-toggle="modal"
                                        data-target="#editModal"
                                        onclick="setEditForm({
                                        id: {{ $item->id }},
                                        nomor_penerimaan: '{{ $item->nomor_penerimaan }}',
                                        nomor_faktur: '{{ $item->nomor_faktur }}',
                                        distributor: '{{ $item->distributor }}',
                                        tanggal_penerimaan: '{{ $item->tanggal_penerimaan }}',
                                        petugas_penerima: '{{ $item->petugas_penerima }}'
                                    })">
                                        <i class="fas fa-edit"></i>
                                    </button>


                                    <a href="javascript:void(0)" onclick="deletePenerimaan({{ $item->id }})"
                                        class="btn btn-danger mx-1">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                    <form id="delete-form-{{ $item->id }}"
                                        action="{{ route('penerimaan-barang.destroy', $item->id) }}" method="POST"
                                        style="display: none;"> @csrf @method('DELETE')
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <!-- Button trigger modal -->

    <!-- Modal -->
    <div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="editModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <form id="formPenerimaanForm" method="POST">
                @csrf
                @method('PUT')
                <input type="hidden" name="id" id="penerimaan-id">

                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalTitle">Form Edit Penerimaan Barang</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>

                    <div class="modal-body">
                        <div class="form-group">
                            <label>Nomor Penerimaan</label>
                            <input type="text" name="nomor_penerimaan" id="penerimaan-nomor" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>Nomor Faktur</label>
                            <input type="text" name="nomor_faktur" id="penerimaan-faktur" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>Distributor</label>
                            <input type="text" name="distributor" id="penerimaan-distributor" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>Tanggal Penerimaan</label>
                            <input type="date" name="tanggal_penerimaan" id="penerimaan-tanggal" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>Petugas Penerima</label>
                            <input type="text" name="petugas_penerima" id="penerimaan-petugas" class="form-control">
                        </div>
                    </div>

                    <div class="modal-footer justify-content-between">
                        <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">
                            <i class="fas fa-times mr-1"></i> Tutup
                        </button>
                        <button type="submit" class="btn btn-sm btn-warning">
                            <i class="fas fa-edit mr-1"></i> Update Data
                        </button>
                    </div>
                </div>
            </form>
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
            // table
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
            @if (session('swal_success'))
                Swal.fire({
                    icon: 'success',
                    title: 'Sukses',
                    text: '{{ session('swal_success') }}'
                });
            @endif
            @if (session('swal_error'))
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: '{{ session('swal_error') }}'
                });
            @endif
        });

        function deletePenerimaan(id) {
            Swal.fire({
                title: 'Yakin ingin menghapus?',
                text: "Data penerimaan akan dihapus permanen!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, hapus',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + id).submit();
                }
            });
        }

        function setEditForm(item) {
            const form = document.getElementById('formPenerimaanForm');
            form.action = "/penerimaan-barang/" + item.id;
            document.getElementById('penerimaan-id').value = item.id ?? '';
            document.getElementById('penerimaan-nomor').value = item.nomor_penerimaan ?? '';
            document.getElementById('penerimaan-faktur').value = item.nomor_faktur ?? '';
            document.getElementById('penerimaan-distributor').value = item.distributor ?? '';
            document.getElementById('penerimaan-petugas').value = item.petugas_penerima ?? '';
            if (item.tanggal_penerimaan) {
                document.getElementById('penerimaan-tanggal').value = new Date(item.tanggal_penerimaan).toISOString().split(
                    'T')[0];
            } else {
                document.getElementById('penerimaan-tanggal').value = '';
            }
        }
    </script>
@endpush
