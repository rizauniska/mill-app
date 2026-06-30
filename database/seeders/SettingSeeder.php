<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class SettingSeeder extends Seeder
{
    /**
     * Seed pengaturan default aplikasi SIKA.
     */
    public function run(): void
    {
        $now = Carbon::now();

        $settings = [
            [
                'key'         => 'clinic_name',
                'value'       => 'Klinik Sehat Sentosa',
                'description'       => 'Nama Klinik',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'key'         => 'clinic_address',
                'value'       => 'Jl. Kesehatan No. 1',
                'description'       => 'Alamat Klinik',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'key'         => 'clinic_phone',
                'value'       => '021-12345678',
                'description'       => 'Telepon Klinik',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'key'         => 'registration_fee',
                'value'       => '15000',
                'description'       => 'Biaya Pendaftaran Pasien Baru',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'key'         => 'lab_validity_days',
                'value'       => '30',
                'description'       => 'Masa Berlaku Hasil Lab (hari)',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'key'         => 'low_stock_threshold',
                'value'       => '20',
                'description'       => 'Batas Stok Minimum',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'key'         => 'expiry_warning_days',
                'value'       => '90',
                'description'       => 'Peringatan Expired (hari)',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'key'         => 'clinic_logo',
                'value'       => '',
                'description'       => 'Logo Klinik',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
        ];

        DB::table('settings')->insert($settings);
    }
}
