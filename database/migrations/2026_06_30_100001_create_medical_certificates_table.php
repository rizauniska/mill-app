<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('medical_certificates', function (Blueprint $table) {
            $table->id();
            $table->string('certificate_number', 50)->unique();
            $table->foreignId('patient_id')->nullable()->constrained('patients')->nullOnDelete();
            $table->string('patient_name', 100);
            $table->unsignedTinyInteger('patient_age')->nullable();
            $table->string('occupation', 100)->nullable();
            $table->text('address')->nullable();
            $table->date('certificate_date');
            $table->text('description'); // kalimat keterangan
            $table->string('signed_by', 100)->nullable(); // nama pejabat yang tanda tangan
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
            $table->softDeletes();
            $table->index(['certificate_date', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('medical_certificates');
    }
};
