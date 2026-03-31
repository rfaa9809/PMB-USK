<?php

namespace App\Actions\Fortify;

use App\Models\User;
use App\Models\CalonMahasiswa;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Laravel\Fortify\Contracts\CreatesNewUsers;
use Laravel\Jetstream\Jetstream;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules;

    /**
     * Validate and create a newly registered user.
     *
     * @param  array<string, string>  $input
     */
    public function create(array $input): User
    {
        Validator::make($input, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => $this->passwordRules(),
            'terms' => Jetstream::hasTermsAndPrivacyPolicyFeature() ? ['accepted', 'required'] : '',
        ])->validate();

        $user = User::create([
            'name' => $input['name'],
            'email' => $input['email'],
            'password' => Hash::make($input['password']),
            'role' => 'user', // Auto role user
        ]);

        $nomerTest = CalonMahasiswa::generateNomerTest();

        CalonMahasiswa::create([
            'user_id' => $user->id,
            'nomer_test' => $nomerTest,
            'nama_lengkap' => $input['name'],
            'nik' => null,
            'jenis_kelamin' => 'L',
            'tempat_lahir' => null,
            'tanggal_lahir' => null,
            'alamat' => null,
            'no_hp'=> null,
            'asal_sekolah' => null,
            'jurusan_pilihan' => null,
        ]);

        return $user;
    }
}
