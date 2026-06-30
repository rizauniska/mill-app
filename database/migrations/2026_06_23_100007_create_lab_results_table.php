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
        Schema::create('lab_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('visit_id')->constrained('visits');
            $table->foreignId('patient_id')->constrained('patients');
            $table->foreignId('lab_test_id')->constrained('lab_tests');
            $table->string('result_value', 100)->nullable();
            $table->enum('result_status', ['normal', 'abnormal', 'critical'])->nullable();
            $table->timestamp('examined_at')->nullable();
            $table->foreignId('examined_by')->nullable()->constrained('users');
            $table->text('notes')->nullable();
            $table->date('valid_until')->nullable();
            $table->timestamps();

            $table->index('patient_id');
            $table->index('valid_until');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lab_results');
    }
};
