<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }
        $userName = strtolower(Auth::user()->name ?? '');
        if ($userName === 'admin') {
            return $next($request);
        }
        return redirect()->route('dashboard')->with('swal_error', 'Anda Tidak Punya Akses');
    }
}
