<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminUserSeeder extends Seeder
{
    public function run()
    {
        // Crear usuario administrador por defecto
        User::firstOrCreate(
            ['email' => 'admin@sirdah.gob.pe'],
            [
                'name' => 'Administrador SIRDAH',
                'password' => Hash::make('admin123456'),
                'email_verified_at' => now(),
            ]
        );

        $this->command->info('Usuario administrador creado:');
        $this->command->info('Email: admin@sirdah.gob.pe');
        $this->command->info('Password: admin123456');
    }
}
