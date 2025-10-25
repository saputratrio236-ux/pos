<div>
    <button type="button" class="btn {{ $id ? 'btn-warning' : 'btn-primary' }}" data-toggle="modal"
        data-target="#formUser{{ $id ?? '' }}">
        @if ($id)
            <i class="fas fa-edit"></i>
        @else
            <i class="fas fa-plus mr-1"></i>
            Tambah User Baru
        @endif
    </button>
    <div class="modal fade" id="formUser{{ $id ?? '' }}">
        <form action="{{ route('users.store') }}" method="POST">
            @csrf
            <input type="hidden" name="id" value="{{ $id ?? '' }}">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">{{ $id ? 'Form Edit User' : 'Form User Baru' }}</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body text-left">
                        <div class="form-group my-1">
                            <label for="">Email</label>
                            <input type="email" name="email" id="email" class="form-control"
                                value="{{ $id ? $email : old('email') }}" placeholder="Masukkan email">
                        </div>
                        <div class="form-group my-1">
                            <label for="">Name User</label>
                            <input type="text" name="name" id="name" class="form-control"
                                value="{{ $id ? $name : old('name') }}" placeholder="Masukkan nama user">
                        </div>
                        @if (!$id)
                            <div class="form-group my-1">
                                <label>Password</label>
                                <input type="password" name="password" class="form-control"
                                    placeholder="Masukkan password">
                           </div>
                            <div class="form-group my-1">
                                <label>Konfirmasi Password</label>
                                <input type="password" name="password_confirmation" class="form-control"
                                    placeholder="Masukkan ulang password">
                            </div>
                        @endif
                    </div>
                    <div class="modal-footer justify-content-between">
                        <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">
                            <i class="fas fa-times mr-1"></i> Tutup
                        </button>
                        @if ($id)
                            <button type="submit" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit mr-1"></i> Update Data
                            </button>
                        @else
                            <button type="submit" class="btn btn-sm btn-primary">
                                <i class="fas fa-save mr-1"></i> Simpan
                            </button>
                        @endif
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
        </form>
        <!-- /.modal-dialog -->
    </div>
    <!-- /.modal -->
</div>

