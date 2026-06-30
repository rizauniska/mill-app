<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Tambah kolom-kolom untuk mendukung fitur obat racikan (compounded medicine).
     */
    public function up(): void
    {
        Schema::table('prescription_items', function (Blueprint $table) {
            // Jadikan medicine_id nullable untuk baris racikan_group
            $table->foreignId('medicine_id')->nullable()->change();

            // Tipe baris: obat jadi, header kelompok racikan, atau komponen bahan racikan
            $table->enum('item_type', ['regular', 'racikan_group', 'racikan_item'])
                  ->default('regular')
                  ->after('prescription_id');

            // Nama label racikan (diisi pada baris racikan_group)
            $table->string('racikan_name', 100)->nullable()->after('item_type');

            // FK ke baris racikan_group induk (diisi pada baris racikan_item)
            $table->unsignedBigInteger('racikan_group_id')->nullable()->after('racikan_name');

            // Qty komponen per 1 kapsul racikan (jika dihitung per kapsul)
            $table->decimal('qty_per_racikan', 8, 2)->nullable()->after('racikan_group_id');

            // Jumlah total kapsul yang diterima pasien
            $table->integer('racikan_count')->nullable()->after('qty_per_racikan');

            // Aturan pakai & keterangan pindah agar nullable (sudah nullable di migration asal, tapi perlu konsisten)
            // Index untuk relasi self-join
            $table->index('racikan_group_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('prescription_items', function (Blueprint $table) {
            $table->foreignId('medicine_id')->nullable(false)->change();
            $table->dropIndex(['racikan_group_id']);
            $table->dropColumn(['item_type', 'racikan_name', 'racikan_group_id', 'qty_per_racikan', 'racikan_count']);
        });
    }
};
