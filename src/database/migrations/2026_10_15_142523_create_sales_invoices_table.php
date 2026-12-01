<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sales_invoices', function (Blueprint $table) {
            $table->id();

            $table->string('invoice_number')->unique();

            $table->foreignId('car_id')
                ->constrained('cars')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->string('customer_name');
            $table->string('customer_email')->nullable();
            $table->string('customer_phone', 30)->nullable();

            $table->date('invoice_date');
            $table->date('due_date')->nullable();

            $table->decimal('vehicle_price', 15, 2)->default(0);
            $table->decimal('discount', 15, 2)->default(0);
            $table->decimal('total', 15, 2)->default(0);

            $table->enum('payment_method', [
                'cash',
                'bank_transfer',
                'leasing',
                'credit_financing',
            ])->default('cash');

            $table->enum('status', [
                'draft',
                'negotiation_approved',
                'invoice_issued',
                'waiting_payment',
                'dp_paid',
                'fully_paid',
                'completed',
                'cancelled',
            ])->default('draft');

            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sales_invoices');
    }
};