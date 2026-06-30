<?php

namespace App\Console\Commands;

use App\Models\Patient;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

/**
 * Import data pasien lama dari file pasien_export.csv (hasil extract dari DB.iAbu)
 * ke tabel patients sistem klinik Millennia.
 *
 * Cara pakai:
 *   1. Letakkan pasien_export.csv di storage/app/imports/pasien_export.csv
 *   2. Jalankan: php artisan import:legacy-pasien
 *
 * Catatan:
 *   - province & city diisi langsung sebagai teks (sesuai struktur Patient model,
 *     tidak ada FK ke tabel wilayah).
 *   - keterangan dari data lama dimasukkan ke medical_history_notes.
 *   - nomor rekam medis dibuat otomatis pakai Patient::generateMedicalRecordNumber()
 *     (format KLM-000001).
 */
class ImportLegacyPasien extends Command
{
    protected $signature = 'import:legacy-pasien {--file=pasien_export.csv}';
    protected $description = 'Import data pasien lama dari CSV (hasil extract DB.iAbu / tbl_supel) ke tabel patients';

    private $imported = 0;
    private $skipped = 0;

    public function handle()
    {
        $path = storage_path('app/imports/' . $this->option('file'));

        if (!file_exists($path)) {
            $this->error("File tidak ditemukan: {$path}");
            $this->line("Letakkan pasien_export.csv di storage/app/imports/ terlebih dahulu.");
            return 1;
        }

        $handle = fopen($path, 'r');
        $header = fgetcsv($handle);
        $header = array_map('trim', $header);

        $this->info("Mulai import data pasien...");
        $bar = $this->output->createProgressBar();
        $bar->start();

        while (($row = fgetcsv($handle)) !== false) {
            $data = array_combine($header, $row);
            $this->importRow($data);
            $bar->advance();
        }

        $bar->finish();
        fclose($handle);

        $this->newLine(2);
        $this->info("Selesai!");
        $this->line("Berhasil diimport      : {$this->imported}");
        $this->line("Dilewati (duplikat/invalid) : {$this->skipped}");

        return 0;
    }

    private function importRow(array $data)
    {
        $nama = trim($data['nama'] ?? '');
        if ($nama === '') {
            $this->skipped++;
            return;
        }

        // Cek duplikat berdasarkan NIK (kalau ada datanya)
        $nik = trim($data['nik'] ?? '') ?: null;
        if ($nik && Patient::where('nik', $nik)->exists()) {
            $this->skipped++;
            return;
        }

        // Normalisasi jenis kelamin: data lama bisa macam-macam (L/P, Laki-laki, dst)
        $genderRaw = strtoupper(trim($data['jeniskelamin'] ?? ''));
        $gender = match (true) {
            Str::startsWith($genderRaw, 'L') => 'L',
            Str::startsWith($genderRaw, 'P') => 'P',
            default => null,
        };

        $birthDate = trim($data['tgl_lahir'] ?? '') ?: null;
        // Jaga-jaga kalau ada nilai aneh (misal sisa 'infinity'/'-infinity' dari Postgres)
        if ($birthDate && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $birthDate)) {
            $birthDate = null;
        }

        Patient::create([
            'medical_record_number'     => Patient::generateMedicalRecordNumber(),
            'old_medical_record_number' => trim($data['kode'] ?? '') ?: null,
            'nik'                       => $nik,
            'name'                      => $nama,
            'gender'                    => $gender,
            'birth_date'                => $birthDate, // dari kolom tgllahir data lama
            'address'                   => trim($data['alamat'] ?? '') ?: null,
            'province'                  => trim($data['provinsi'] ?? '') ?: null,
            'city'                      => trim($data['kota'] ?? '') ?: null,
            'phone'                     => trim($data['telepon'] ?? '') ?: null,
            'email'                     => trim($data['email'] ?? '') ?: null,
            'notes'                     => trim($data['keterangan'] ?? '') ?: null,
            'legacy_code'               => trim($data['kode'] ?? '') ?: null,
            'is_registered'             => true,
        ]);

        $this->imported++;
    }
}
