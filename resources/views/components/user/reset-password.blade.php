<div>
    <!-- Button trigger modal -->
    <button type="button" class="btn btn-dark" data-toggle="modal" data-target="#formResetPassword{{ $id }}">
        <i class="fas fa-lock-open"></i>
    </button>

    <!-- Modal -->
    <div class="modal fade" id="formResetPassword{{ $id }}" tabindex="-1" aria-labelledby="formResetPassword"
        aria-hidden="true">
        <form action="{{ route('users.reset-password') }}" method="POST">
            @csrf
            <input type="hidden" name="id" value="{{ $id }}">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="formResetPassword">Form Reset Password</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <p>Ketika Password user direset maka password User tersebut akan Dikembalikan ke 
                        <strong>password lama</strong></p>
                    </div>
                   <div class="modal-footer justify-content-between">
                       <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">
                            <i class="fas fa-times mr-1"></i> Tutup
                        </button>
                        <button type="submit" class="btn btn-sm btn-danger">
                            <i class="fas fa-lock-open mr-1"></i>
                            Reset Password</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
