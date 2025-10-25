@extends('layouts.app')
@section('content_title', 'Laporan Pengeluaran-barang')
@section('content')
    <div class="card">
        <div class="card-header">
            <h4 class="card-title">Laporan Pengeluaran Barang (Transaksi)</h4>
            <div class="text-right">
                <div class="btn-group dropleft">
                    <button type="button" class="btn btn-sm btn-warning dropdown-toggle" data-toggle="dropdown"
                        aria-expanded="false">
                        <i class="fas fa-print mr-1"></i>
                        Cetak
                    </button>
                    <div class="dropdown-menu dropdown-menu-right">
                        <a class="dropdown-item text-success" href="{{ route('laporan.pengeluaran-barang.export-excel') }}">
                            <i class="fas fa-file-excel mr-1"></i>
                            Excel
                        </a>
                        <a class="dropdown-item text-danger" href="{{ route('laporan.pengeluaran-barang.export-pdf') }}"
                            target="_blank">
                            <i class="fas fa-file-pdf mr-1"></i>
                            PDF
                        </a>
                    </div>
                </div>
            </div>

        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-sm table-striped table-bordered table-hover" id="table2">
                    <thead class="table-warning">
                        <tr>
                            <th class="text-center">No</th>
                            <th class="text-center">Nomor Pengeluaran</th>
                            <th class="text-center">Tanggal Transaksi</th>
                            <th class="text-center">Total Harga</th>
                            <th class="text-center">Total Bayar</th>
                            <th class="text-center">Kembalian</th>
                            <th class="text-center">Nama Petugas</th>
                            <th class="text-center">Opsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data as $index => $item)
                            <tr>
                                <td class="text-center">{{ $index + 1 }}</td>
                                <td class="text-center">{{ $item->nomor_pengeluaran }}</td>
                                <td class="text-center">{{ $item->tanggal_transaksi }}</td>
                                <td>Rp. {{ number_format($item->total_harga) }}</td>
                                <td>Rp. {{ number_format($item->bayar) }}</td>
                                <td>Rp. {{ number_format($item->kembalian) }}</td>
                                <td class="text-center">{{ ucwords($item->nama_petugas) }}</td>
                                <td class="text-center">
                                    <a href="{{ route('laporan.pengeluaran-barang.detail-laporan', $item->nomor_pengeluaran) }}"
                                        class="btn btn-primary mx-1" title="Lihat Detail">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <button type="button" class="btn btn-warning mx-1" data-toggle="modal"
                                        data-target="#editModal"
                                        onclick="setEditForm({ 
                                        id: {{ $item->id }}, 
                                        nomor_pengeluaran: '{{ $item->nomor_pengeluaran }}', 
                                        total_harga: '{{ $item->total_harga }}', 
                                        bayar: '{{ $item->bayar }}', 
                                        kembalian: '{{ $item->kembalian }}', 
                                        nama_petugas: '{{ $item->nama_petugas }}' 
                                    })">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <a href="javascript:void(0)" onclick="deletePengeluaran({{ $item->id }})"
                                        class="btn btn-danger mx-1">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                    <form id="delete-form-{{ $item->id }}"
                                        action="{{ route('pengeluaran-barang.destroy', $item->id) }}" method="POST"
                                        style="display: none;">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Modal Edit -->
        <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <form id="formPengeluaranForm" method="POST">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="id" id="pengeluaran-id">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Form Edit Pengeluaran Barang</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="form-group">
                                <label>Nomor Pengeluaran</label>
                                <input type="text" name="nomor_pengeluaran" id="pengeluaran-nomor" class="form-control">
                            </div>
                            <div class="form-group">
                                <label>Total Harga</label>
                                <input type="number" name="total_harga" id="pengeluaran-total" class="form-control">
                            </div>
                            <div class="form-group">
                                <label>Bayar</label>
                                <input type="number" name="bayar" id="pengeluaran-bayar" class="form-control">
                            </div>
                            <div class="form-group">
                                <label>Kembalian</label>
                                <input type="number" name="kembalian" id="pengeluaran-kembalian" class="form-control"
                                    readonly>
                            </div>
                            <div class="form-group">
                                <label>Nama Petugas</label>
                                <input type="text" name="nama_petugas" id="pengeluaran-petugas" class="form-control">
                            </div>
                        </div>
                        <div class="modal-footer justify-content-between">
                            <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">
                                <i class="fas fa-times mr-1"></i>
                                Tutup</button>
                            <button type="submit" class="btn btn-sm btn-warning">
                                <i class=" fas fa-edit"></i>Update Data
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
                @if (session('success'))
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil',
                        text: '{{ session('success') }}',
                        showConfirmButton: true,
                    });
                @endif

                @if (session('error'))
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: '{{ session('error') }}',
                    });
                @endif

            });
        </script>
        <script>
            function setEditForm(item) {
                const form = document.getElementById('formPengeluaranForm');
                form.action = "/pengeluaran-barang/" + item.id;

                document.getElementById('pengeluaran-id').value = item.id ?? '';
                document.getElementById('pengeluaran-nomor').value = item.nomor_pengeluaran ?? '';
                document.getElementById('pengeluaran-total').value = item.total_harga ?? '';
                document.getElementById('pengeluaran-bayar').value = item.bayar ?? '';
                document.getElementById('pengeluaran-kembalian').value = item.kembalian ?? '';
                document.getElementById('pengeluaran-petugas').value = item.nama_petugas ?? '';

                document.getElementById('pengeluaran-bayar').addEventListener('input', function() {
                    const total = parseFloat(document.getElementById('pengeluaran-total').value) || 0;
                    const bayar = parseFloat(this.value) || 0;
                    document.getElementById('pengeluaran-kembalian').value = Math.max(bayar - total, 0);
                });
            }

            function deletePengeluaran(id) {
                Swal.fire({
                    title: 'Yakin ingin menghapus?',
                    text: "Data pengeluaran akan dihapus permanen!",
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
        </script>
    @endpush
