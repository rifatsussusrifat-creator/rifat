<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckLogin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        //ini logika untuk mengecek apakah user sudah login atau belum
        if (!Auth::check()) {
            return redirect('/login');
        }

        //logika untuk cek user sudah login dan akses halaman
        if($request->is('login')|| $request->is('/')) {
            return redirect('/produk');
        }
        return $next($request);
    }
}
