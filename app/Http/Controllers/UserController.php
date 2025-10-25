<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;




class UserController extends Controller
{
    public function index()
    {
    $users = User::all();
    return view('users.index', compact('users'));
    }

  public function store(Request $request){
    $id = $request->id;

    $validator = Validator::make($request->all(), [
        'name'  => 'required',
        'email' => 'required|email|unique:users,email,' . $id,
        'password' => $id ? '' : 'required|min:8|confirmed', 

    ], [
        'name.required'     => 'Nama harus diisi',
        'email.required'    => 'Email harus diisi',
        'email.email'       => 'Email tidak valid',
        'email.unique'      => 'Email sudah terdaftar',
        'password.required' => 'Password harus diisi',
        'password.min'      => 'Password minimal 8 karakter',
        'password.confirmed'=> 'Konfirmasi password tidak sama',
    
    ]);

    if ($validator->fails()) {
        return redirect()->back()
            ->withErrors($validator)
            ->withInput()
            ->with('swal_error', implode('<br>', $validator->errors()->all()));
    }

    $newRequest = $request->only('name','email');

    if($request->filled('password')) {
        $newRequest['password'] = Hash::make($request->password);
    }

  
    // Gunakan satu kali updateOrCreate
    $user = User::updateOrCreate(['id' => $id], $newRequest);

    $message = $id ? 'User berhasil diupdate' : 'User berhasil ditambahkan';

    return redirect()->route('users.index')
        ->with('swal_success', $message);
}

    public function gantiPassword(Request $request){
        $request->validate([
            'old_password'  => 'required',
            'password'      => 'required|min:8|confirmed',
            // 'password'      => [Password::min(8)->mixedCase()->numbers()->symbols(), 'confirmed'],
        ],[
            'old_password.required'     => 'Password lama harus diisi',
            'password.required'         => 'Password baru harus diisi',
            'password.min'              => 'Password baru minimal 8 karakter',
            'password.confirmed'        => 'Password baru tidak sama dengan konfirmasi password',
        ]);

        $user = User::find(Auth::id());

        // check old password
        if (!Hash::check($request->old_password, $user->password)){
            return redirect()->route('users.index')->with('swal_error', 'Password lama tidak sesuai');
        }

         $user->old_password = $user->password;
        $user->password = Hash::make($request->password);
        $user->save();

        return redirect()->route('users.index')->with('swal_success', 'Password berhasil diubah');
    }

    public function destroy(String $id)
    {
        $user = User::find($id);

        if (Auth::id() == $id) {
            return redirect()->route('users.index')
             ->with('swal_error', 'Tidak dapat menghapus akun yang sedang login');
        }

         if ($user->foto && \Illuminate\Support\Facades\Storage::disk('public')->exists($user->foto)) {
        \Illuminate\Support\Facades\Storage::disk('public')->delete($user->foto);
    }
        $user->delete();
        return redirect()->route('users.index')
        ->with('swal_success', 'User berhasil dihapus');
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'id' => 'required'
        ]);

        $user = User::findOrFail($request->id);

        if ($user->old_password) {
            $user->password = $user->old_password;
            $user->save();

           return redirect()->route('users.index')
            ->with('swal_success', 'Password berhasil dikembalikan ke password lama');
    } else {
        return redirect()->route('users.index')
            ->with('swal_error', 'Password lama tidak tersedia');
    }
}

}