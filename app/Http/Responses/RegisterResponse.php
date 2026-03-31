<?php

namespace App\Http\Responses;

use Laravel\Fortify\Contracts\RegisterResponse as RegisterResponseContract;
use Illuminate\Support\Facades\Auth;

class RegisterResponse implements RegisterResponseContract
{
    public function toResponse($request)
    {
        // Ambil nomor test dari user yang baru register
        $nomerTest = Auth::user()->calonMahasiswa->nomer_test;

        // Logout user otomatis
        Auth::logout();
        
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Redirect ke halaman success dengan nomor test
        return redirect()->route('registration.success')->with('nomer_test', $nomerTest);
    }
}