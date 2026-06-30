<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class LabTestSeeder extends Seeder
{
    /**
     * Seed data pemeriksaan laboratorium umum.
     */
    public function run(): void
    {
        $now = Carbon::now();

        $labTests = [
            [
                'code'            => 'LAB001',
                'name'            => 'Hemoglobin (Hb)',
                'unit'            => 'g/dL',
                'normal_range' => '12-16',
                'price'           => 35000,
                'is_active'       => true,
                'created_at'      => $now,
                'updated_at'      => $now,
            ],
            [
                'code'            => 'LAB002',
                'name'            => 'Kolesterol Total',
                'unit'            => 'mg/dL',
                'normal_range' => '<200',
                'price'           => 45000,
                'is_active'       => true,
                'created_at'      => $now,
                'updated_at'      => $now,
            ],
            [
                'code'            => 'LAB003',
                'name'            => 'Asam Urat',
                'unit'            => 'mg/dL',
                'normal_range' => '3.5-7.0',
                'price'           => 35000,
                'is_active'       => true,
                'created_at'      => $now,
                'updated_at'      => $now,
            ],
            [
                'code'            => 'LAB004',
                'name'            => 'Gula Darah Sewaktu',
                'unit'            => 'mg/dL',
                'normal_range' => '70-200',
                'price'           => 35000,
                'is_active'       => true,
                'created_at'      => $now,
                'updated_at'      => $now,
            ],
            [
                'code'            => 'LAB005',
                'name'            => 'Gula Darah Puasa',
                'unit'            => 'mg/dL',
                'normal_range' => '70-110',
                'price'           => 35000,
                'is_active'       => true,
                'created_at'      => $now,
                'updated_at'      => $now,
            ],
            [
                'code'            => 'LAB006',
                'name'            => 'Trigliserida',
                'unit'            => 'mg/dL',
                'normal_range' => '<150',
                'price'           => 50000,
                'is_active'       => true,
                'created_at'      => $now,
                'updated_at'      => $now,
            ],
            [
                'code'            => 'LAB007',
                'name'            => 'HDL',
                'unit'            => 'mg/dL',
                'normal_range' => '>40',
                'price'           => 45000,
                'is_active'       => true,
                'created_at'      => $now,
                'updated_at'      => $now,
            ],
            [
                'code'            => 'LAB008',
                'name'            => 'LDL',
                'unit'            => 'mg/dL',
                'normal_range' => '<100',
                'price'           => 45000,
                'is_active'       => true,
                'created_at'      => $now,
                'updated_at'      => $now,
            ],
            [
                'code'            => 'LAB009',
                'name'            => 'SGOT',
                'unit'            => 'U/L',
                'normal_range' => '5-40',
                'price'           => 40000,
                'is_active'       => true,
                'created_at'      => $now,
                'updated_at'      => $now,
            ],
            [
                'code'            => 'LAB010',
                'name'            => 'SGPT',
                'unit'            => 'U/L',
                'normal_range' => '7-56',
                'price'           => 40000,
                'is_active'       => true,
                'created_at'      => $now,
                'updated_at'      => $now,
            ],
            [
                'code'            => 'LAB011',
                'name'            => 'Ureum',
                'unit'            => 'mg/dL',
                'normal_range' => '10-50',
                'price'           => 40000,
                'is_active'       => true,
                'created_at'      => $now,
                'updated_at'      => $now,
            ],
            [
                'code'            => 'LAB012',
                'name'            => 'Kreatinin',
                'unit'            => 'mg/dL',
                'normal_range' => '0.6-1.2',
                'price'           => 40000,
                'is_active'       => true,
                'created_at'      => $now,
                'updated_at'      => $now,
            ],
        ];

        DB::table('lab_tests')->insert($labTests);
    }
}
