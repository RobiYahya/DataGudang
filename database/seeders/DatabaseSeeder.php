<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $defaultPassword = Hash::make('Admin@1234');

        $users = [
            ['nama' => 'Super Admin', 'email' => 'superadmin@magura.com', 'role' => 'super_admin'],
            ['nama' => 'Shofi',       'email' => 'shofi@magura.com',       'role' => 'admin'],
            ['nama' => 'Cahya',       'email' => 'cahya@magura.com',       'role' => 'admin'],
            ['nama' => 'Robi',        'email' => 'robi@magura.com',        'role' => 'manager'],
        ];

        foreach ($users as $data) {
            // Skip if email already exists
            if (User::where('email', $data['email'])->exists()) {
                continue;
            }

            // Create without id_pegawai first (same as UserController::store)
            $user = User::create([
                'nama'     => $data['nama'],
                'email'    => $data['email'],
                'role'     => $data['role'],
                'password' => $defaultPassword,
            ]);

            // Auto-generate id_pegawai: EMP0001, EMP0002, etc.
            $user->id_pegawai = 'EMP' . str_pad($user->id_user, 4, '0', STR_PAD_LEFT);
            $user->save();
        }
    }
}
