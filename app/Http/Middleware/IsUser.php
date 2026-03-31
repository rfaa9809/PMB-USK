<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class IsUser
{
    public function handle(Request $request, Closure $next): Response
    {
        // Cek apakah user udah login
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu!');
        }

        // Cek apakah user adalah calon mahasiswa (bukan admin)
        if (!Auth::user()->isUser()) {
            abort(403, 'Akses ditolak! Halaman ini khusus untuk Calon Mahasiswa.');
        }

        return $next($request);
    }
}