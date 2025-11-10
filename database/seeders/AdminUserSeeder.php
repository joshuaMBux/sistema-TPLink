<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Crear usuario administrador principal
        User::updateOrCreate(
            ['email' => 'admin@wispnett.com'],
            [
                'name' => 'Administrador Sistema',
                'email' => 'admin@wispnett.com',
                'password' => Hash::make('admin123'),
                'rol' => 'admin',
                'email_verified_at' => now(),
            ]
        );

        // Crear usuario de respaldo
        User::updateOrCreate(
            ['email' => 'admin@tplink.bo'],
            [
                'name' => 'Admin TPLink',
                'email' => 'admin@tplink.bo',
                'password' => Hash::make('admin123'),
                'rol' => 'admin',
                'email_verified_at' => now(),
            ]
        );

        $this->command->info('Usuario administrador creado:');
        $this->command->info('Email: admin@wispnett.com');
        $this->command->info('Contraseña: admin123');
        $this->command->info('');
        $this->command->info('Usuario de respaldo:');
        $this->command->info('Email: admin@tplink.bo');
        $this->command->info('Contraseña: admin123');
    }
}
