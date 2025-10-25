@extends('layouts.app')
@section('content_title', 'Data Users')
@section('content')
    <div class="card">
        <div class="p-2 d-flex justify-content-between border">
            <h4 class="h5">Data Users</h4>
            <div>
                <x-user.form-user />
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table id="table2" class="table table-striped table-bordered table-hover text-center">
                    <thead class="table-warning">
                        <tr>
                            <th>No</th>
                            <th>Email</th>
                            <th>Nama Users</th>
                            <th>Password</th>
                            <th>Opsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $index => $user)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $user->email }}</td>
                                <td>{{ $user->name }}</td>
                                <td>{{ Str::repeat('*', 8) }}</td>
                                <td>
                                    <div class="d-flex justify-content-center">
                                        <x-user.form-user :id="$user->id" />

                                        <form id="delete-form-{{ $user->id }}"
                                            action="{{ route('users.destroy', $user->id) }}" method="POST"
                                            style="display: none;">
                                            @csrf
                                            @method('DELETE')
                                        </form>

                                        {{-- Tombol Hapus --}}
                                        <button class="btn btn-danger mx-1" onclick="confirmDelete({{ $user->id }})">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                        <x-user.reset-password :id="$user->id" />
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
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
@endpush

@push('scripts')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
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
            window.confirmDelete = function(userId) {
                Swal.fire({
                    title: 'Yakin hapus user?',
                    text: "Data user akan dihapus secara permanen!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Ya, hapus',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        document.getElementById('delete-form-' + userId).submit();
                    }
                });
            }
            // Konfirmasi Reset Password
            document.querySelectorAll('.btn-reset-password').forEach(function(btn) {
                btn.addEventListener('click', function(e) {
                    e.preventDefault();
                    let userId = this.getAttribute('data-id');
                    let form = document.getElementById('form-reset-password-' + userId);

                    Swal.fire({
                        title: 'Yakin reset password?',
                        text: "Password user akan dikembalikan ke password lama.",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#3085d6',
                        confirmButtonText: 'Ya, reset!',
                        cancelButtonText: 'Batal'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    })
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
