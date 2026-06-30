<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    /**
     * Seed permissions dan roles untuk SIKA.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // ──────────────────────────────────────────────
        // Definisi seluruh permissions
        // ──────────────────────────────────────────────
        $permissions = [
            // Pasien
            'patients.view',
            'patients.create',
            'patients.edit',
            'patients.delete',

            // Reservasi
            'reservations.view',
            'reservations.create',
            'reservations.edit',
            'reservations.delete',

            // Kunjungan
            'visits.view',
            'visits.create',
            'visits.edit',
            'visits.manage_queue',

            // Laboratorium
            'lab.view',
            'lab.create',
            'lab.edit',

            // Fisioterapi
            'physiotherapy.view',
            'physiotherapy.create',

            // Obat
            'medicines.view',
            'medicines.create',
            'medicines.edit',
            'medicines.delete',

            // Stok
            'stock.view',
            'stock.create',
            'stock.adjust',

            // Resep
            'prescriptions.view',
            'prescriptions.create',
            'prescriptions.dispense',

            // OTC (Obat Bebas)
            'otc.view',
            'otc.create',

            // Pembayaran
            'payments.view',
            'payments.create',
            'payments.print',

            // Laporan
            'reports.view',
            'reports.export',

            // Pengaturan
            'settings.view',
            'settings.edit',

            // Pengguna
            'users.view',
            'users.create',
            'users.edit',
            'users.delete',

            // Permintaan Obat
            'medication_requests.view',
            'medication_requests.create',
            'medication_requests.decide',

            // Dashboard
            'dashboard.view',

            // Backup
            'backup.manage',
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // ──────────────────────────────────────────────
        // Definisi roles dan mapping permissions
        // ──────────────────────────────────────────────

        // 1. Administrator — semua permissions
        $administrator = Role::create(['name' => 'administrator']);
        $administrator->givePermissionTo(Permission::all());

        // 2. Pendaftaran — kasir pendaftaran
        $pendaftaran = Role::create(['name' => 'pendaftaran']);
        $pendaftaran->givePermissionTo([
            'patients.view',
            'patients.create',
            'patients.edit',
            'patients.delete',

            'reservations.view',
            'reservations.create',
            'reservations.edit',
            'reservations.delete',

            'visits.view',
            'visits.create',
            'visits.edit',
            'visits.manage_queue',

            'lab.view',

            'physiotherapy.view',
            'physiotherapy.create',

            'payments.view',   // cashier_type = registration
            'payments.create', // cashier_type = registration
            'payments.print',  // cashier_type = registration

            'medication_requests.view',
            'medication_requests.create',

            'dashboard.view',
        ]);

        // 3. Laboratorium — petugas lab
        $laboratorium = Role::create(['name' => 'laboratorium']);
        $laboratorium->givePermissionTo([
            'patients.view',

            'lab.view',
            'lab.create',
            'lab.edit',

            'visits.view',

            'dashboard.view',
        ]);

        // 4. Apotek — kasir apotek
        $apotek = Role::create(['name' => 'apotek']);
        $apotek->givePermissionTo([
            'medicines.view',
            'medicines.create',
            'medicines.edit',

            'stock.view',
            'stock.create',
            'stock.adjust',

            'prescriptions.view',
            'prescriptions.create',
            'prescriptions.dispense',

            'otc.view',
            'otc.create',

            'payments.view',   // cashier_type = pharmacy
            'payments.create', // cashier_type = pharmacy
            'payments.print',  // cashier_type = pharmacy

            'patients.view',

            'visits.view',

            'dashboard.view',
        ]);
    }
}
