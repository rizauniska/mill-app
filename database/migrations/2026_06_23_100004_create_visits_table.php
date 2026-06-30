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
        Schema::create('visits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained('patients');
            $table->foreignId('reservation_id')->nullable()->constrained('reservations')->nullOnDelete();
            $table->date('visit_date');
            $table->enum('visit_type', ['examination', 'medication_request']);
            $table->integer('queue_number')->nullable();
            $table->enum('status', [
                'registered',
                'waiting_lab',
                'lab_done',
                'waiting_doctor',
                'with_doctor',
                'doctor_done',
                'waiting_pharmacy',
                'at_pharmacy',
                'completed',
                'cancelled',
            ])->default('registered');
            $table->text('doctor_notes')->nullable();
            $table->boolean('registration_fee_paid')->default(false);
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();

            $table->index('visit_date');
            $table->index('status');
            $table->index('visit_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('visits');
    }
};
