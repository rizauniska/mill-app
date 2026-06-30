<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed seluruh data awal aplikasi SIKA.
     */
    public function run(): void
    {
        $this->call([
            RolePermissionSeeder::class,
            UserSeeder::class,
            LabTestSeeder::class,
            PhysiotherapySeeder::class,
            SettingSeeder::class,
        ]);
    }
}
