<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class CreateAdminUser extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'admin:create';

    /**
     * The console command description.
     */
    protected $description = 'Create admin user for the system';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Creating admin user...');

        try {
            $user = User::updateOrCreate(
                ['email' => 'admin@wispnett.com'],
                [
                    'name' => 'Administrador Sistema',
                    'email' => 'admin@wispnett.com',
                    'password' => Hash::make('admin123'),
                    'rol' => 'admin',
                    'email_verified_at' => now(),
                ]
            );

            $this->info('Admin user created successfully!');
            $this->info('Email: admin@wispnett.com');
            $this->info('Password: admin123');
            
            return 0;
        } catch (\Exception $e) {
            $this->error('Error creating admin user: ' . $e->getMessage());
            return 1;
        }
    }
}
