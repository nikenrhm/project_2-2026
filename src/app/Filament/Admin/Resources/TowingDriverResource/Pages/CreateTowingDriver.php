<?php

namespace App\Filament\Admin\Resources\TowingDriverResource\Pages;

use App\Filament\Admin\Resources\TowingDriverResource;
use App\Models\TowingDriver;
use App\Models\User;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class CreateTowingDriver extends CreateRecord
{
    protected static string $resource = TowingDriverResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        return DB::transaction(function () use ($data) {

            // Ambil data akun login
            $email = $data['account_email'];
            $password = $data['account_password'];

            // Hapus field khusus akun dari data profil
            unset(
                $data['account_email'],
                $data['account_password'],
                $data['account_password_confirmation']
            );

            // Buat akun User
            $user = User::create([

                'name' => $data['name'],

                'email' => $email,

                'password' => Hash::make($password),

            ]);

            // Pastikan role driver tersedia
            $role = Role::findOrCreate('driver', 'web');

            // Berikan role Driver
            $user->assignRole($role);

            // Hubungkan akun User dengan profil Driver
            $data['user_id'] = $user->id;

            // Buat profil Driver
            return TowingDriver::create($data);

        });
    }
}
