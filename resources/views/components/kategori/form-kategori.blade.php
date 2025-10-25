<div>
    <button type="button" class="btn {{ $id ? 'btn-warning' : 'btn-primary' }}" data-toggle="modal"
        data-target="#formKategori{{ $id ?? '' }}">
        @if ($id)
            <i class="fas fa-edit"></i>
        @else
            <i class="fas fa-plus mr-1"></i>
            Tambah Kategori baru
        @endif
    </button>

    <div class="modal fade" id="formKategori{{ $id ?? '' }}">
        <form action="{{ $id ? route('master-data.kategori.update', $id) : route('master-data.kategori.store') }}" 
              method="POST" enctype="multipart/form-data">
            @csrf
            @if($id)
                @method('PUT')
            @endif
            <input type="hidden" name="id" value="{{ $id ?? '' }}">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">{{ $id ? 'Form Edit Kategori' : 'Form Kategori Baru' }}</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body text-left">
                        <!-- Nama Kategori -->
                        <div class="form-group mb-3">
                            <label for="nama_kategori" class="form-label d-block mb-1">Nama Kategori</label>
                            <input type="text" name="nama_kategori" id="nama_kategori" class="form-control"
                                value="{{ $nama_kategori ?? '' }}">
                        </div>
                        <!-- Deskripsi -->
                        <div class="form-group mb-3">
                            <label for="deskripsi" class="form-label d-block mb-1">Deskripsi</label>
                            <textarea name="deskripsi" id="deskripsi" cols="30" rows="5" class="form-control">{{ $deskripsi ?? '' }}</textarea>
                        </div>

                        <!-- Foto Kategori -->
                        <div class="form-group mb-3">
                            <label for="foto" class="form-label d-block mb-1">Foto Kategori</label>
                            <input type="file" name="foto" id="foto" class="form-control" accept="image/*">
                            @if (isset($foto) && $foto)
                                <img src="{{ asset('storage/' . $foto) }}" class="mt-2 img-thumbnail"
                                    style="width:80px; height:80px; object-fit:cover;">
                            @endif
                        </div>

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
            <!-- /.modal-dialog -->
        </form>
    </div>
    <!-- /.modal -->
</div>
