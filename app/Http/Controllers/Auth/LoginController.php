<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use RealRashid\SweetAlert\Facades\Alert;
class LoginController extends Controller

{
    
    public function index(){
        return view('auth.login');
    }

    public function handleLogin(Request $request)
    {
        $credentials             = $request->validate([
            'email'              => 'required|email',
            'password'          => 'required'
        ], [
            'email.required'    => 'Email harus diisi',
            'password.required' => 'Password harus diisi',
            'email.email'       => 'Email tidak valid',
           
        ]);

        if(Auth::attempt($credentials)){
            $request->session()->regenerate();
            Alert::success('Sukses', 'Login berhasil');
            return redirect()->intended('/dashboard');
        }
         return back()
            ->withInput($request->only('email'))
            ->with('error', 'Email atau password salah');
 
    }

    public function logout(Request $request){

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
 return redirect('/login')->with('success', 'Anda berhasil logout');
    }
}
