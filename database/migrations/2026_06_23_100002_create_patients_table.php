<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('patients', function (Blueprint $table) {
            $table->id();
            $table->string('medical_record_number', 20)->unique();
            $table->string('old_medical_record_number', 50)->nullable();
            $table->string('nik', 16)->nullable();
            $table->string('name', 100);
            $table->string('birth_place', 100)->nullable();
            $table->date('birth_date')->nullable();
            $table->enum('gender', ['L', 'P']);
            $table->text('address')->nullable();
            $table->string('phone', 20)->nullable();
            $table->string('occupation', 100)->nullable();
            $table->enum('blood_type', ['A', 'B', 'AB', 'O', 'TIDAK_TAHU'])->nullable();
            $table->boolean('is_registered')->default(false);
            $table->date('registration_date')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('name');
            $table->index('nik');
            $table->index('phone');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('patients');
    }
};
