<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            TPLinkSeeder::class,
            DemoSeeder::class,
            RolePermissionSeeder::class,
            SystemLogsSeeder::class,
            ReportTemplatesSeeder::class,
            BackupSeeder::class,
        ]);
    }
}
