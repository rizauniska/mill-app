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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('visit_id')->nullable()->constrained('visits');
            $table->foreignId('otc_sale_id')->nullable()->constrained('otc_sales');
            $table->foreignId('patient_id')->nullable()->constrained('patients');
            $table->string('payment_number', 30)->unique();
            $table->enum('payment_type', ['registration', 'laboratory', 'physiotherapy', 'pharmacy']);
            $table->enum('cashier_type', ['registration', 'pharmacy']);
            $table->decimal('total_amount', 12, 2);
            $table->enum('payment_method', ['cash', 'transfer']);
            $table->decimal('paid_amount', 12, 2);
            $table->decimal('change_amount', 12, 2);
            $table->dateTime('payment_date');
            $table->foreignId('cashier_id')->constrained('users');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index('payment_date');
            $table->index('payment_type');
            $table->index('cashier_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
