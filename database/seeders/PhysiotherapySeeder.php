<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class PhysiotherapySeeder extends Seeder
{
    /**
     * Seed data layanan fisioterapi.
     */
    public function run(): void
    {
        $now = Carbon::now();

        $services = [
            [
                'name'       => 'Fisioterapi Riyo',
                'price'      => 120000,
                'is_active'  => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name'       => 'Fisio tDCS Leony',
                'price'      => 90000,
                'is_active'  => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        DB::table('physiotherapy_services')->insert($services);
    }
}
