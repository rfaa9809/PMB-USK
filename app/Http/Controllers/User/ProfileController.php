<?php

// App/Http/Controllers\User/ProfileController.php
namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\CalonMahasiswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function index()
    {
        $calonMahasiswa = Auth::user()->calonMahasiswa;
        
        if (!$calonMahasiswa) {
            return redirect()->route('user.dashboard')
                ->with('error', 'Data calon mahasiswa tidak ditemukan.');
        }
        
        return view('user.profil', compact('calonMahasiswa'));
    }
    
    public function update(Request $request)
    {
        $user = Auth::user();
        $calonMahasiswa = $user->calonMahasiswa;
        
        if (!$calonMahasiswa) {
            return redirect()->route('user.dashboard')
                ->with('error', 'Data calon mahasiswa tidak ditemukan.');
        }
        
        $validated = $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'nik' => 'required|string|size:16|unique:calon_mahasiswa,nik,' . $calonMahasiswa->id,
            'jenis_kelamin' => 'required|in:L,P',
            'tempat_lahir' => 'required|string|max:100',
            'tanggal_lahir' => 'required|date',
            'alamat' => 'required|string|max:500',
            'no_hp' => 'required|string|max:15',
            'asal_sekolah' => 'required|string|max:255',
            'jurusan_pilihan' => 'required|string|max:100',
        ], [
            'nik.required' => 'NIK harus diisi',
            'nik.size' => 'NIK harus 16 digit',
            'nik.unique' => 'NIK sudah terdaftar',
            'nama_lengkap.required' => 'Nama lengkap harus diisi',
            'jenis_kelamin.required' => 'Jenis kelamin harus dipilih',
            'tempat_lahir.required' => 'Tempat lahir harus diisi',
            'tanggal_lahir.required' => 'Tanggal lahir harus diisi',
            'alamat.required' => 'Alamat harus diisi',
            'no_hp.required' => 'Nomor HP harus diisi',
            'asal_sekolah.required' => 'Asal sekolah harus diisi',
            'jurusan_pilihan.required' => 'Jurusan pilihan harus dipilih',
        ]);
        
        try {
            $calonMahasiswa->update($validated);
            
            return redirect()->route('user.profil')
                ->with('success', 'Data berhasil disimpan!');
                
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}
