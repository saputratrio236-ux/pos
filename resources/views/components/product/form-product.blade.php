<div>
    <button type="button" class="btn {{ $id ? 'btn-warning' : 'btn-primary' }}" data-toggle="modal" data-target="#formProduct{{ $id ?? '' }}">
       @if ($id)
           <i class="fas fa-edit"></i>
        @else
        <i class="fas fa-plus mr-1"></i>
        Tambah Product baru
       @endif
    </button>

    <div class="modal fade" id="formProduct{{ $id ?? ''}}">
        <form action="{{ route('master-data.product.store') }}" method="POST">
            @csrf
            <input type="hidden" name="id" value="{{ $id ?? '' }}">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">{{ $id ? 'Form Edit Product' : 'Form Product Baru' }}</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
            <div class="form-group my-1">
                <label for="">Nama Product</label>
                <input type="text" name="nama_product" id="nama_product" class="form-control" value="{{ $id ? 
                    $nama_product : old('nama_product') }}">
            </div>
            <div class="form-group my-1">
                <label for="">Kategori Product</label>
                <select name="kategori_id" id="kategori_id" class="form-control">
                    <option value="">Pilih Kategori</option>
                    @foreach ($kategori as $item)
                    <option value="{{ $item->id }}" {{ $kategori_id || old('kategori_id')==$item->id ? 'selected' : 
                    '' }}>{{ $item->nama_kategori }}</option>    
                    @endforeach
                </select>
            </div>
            <div class="form-group my-1">
                <label for="">Harga Jual</label>
                <input type="number" name="harga_jual" id="harga_jual" class="form-control" value="{{ $id ? 
                $harga_jual : old('harga_jual') }}">

            </div>
             <div class="form-group my-1">
                <label for="">Harga Beli Pokok</label>
                <input type="number" name="harga_beli_pokok" id="harga_beli_pokok" class="form-control" value="{{ $id ? 
                $harga_beli_pokok : old('harga_beli_pokok') }}">
            </div>
            <div class="form-group my-1">
                <label for="">Stok Persediaan</label>
                <input type="number" name="stok" id="stok" class="form-control" value="{{ $id ? 
                $stok : old('stok') }}">
            </div>
             <div class="form-group my-1">
                <label for="">Stok Minimal</label>
                <input type="number" name="stok_minimal" id="stok_minimal" class="form-control" value="{{ $id ? 
                $stok_minimal : old('stok') }}">
            </div>
            <div>
                <div class="form-group my-1 d-flex flex-column">
                    <div class="d-flex align-items-center">
                        <label for="" class="mr-4">Produk Aktif ?</label>
                        <input type="checkbox" name="is_active" id="is_active"
                            {{ old('is_active', $id ? $is_active : false) ? 'checked' : '' }}
                        >
                    </div>
                     <small class="text-secondary">Jika Aktif maka product akan ditampilkan di halaman kasir</small>                  
                </div>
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
