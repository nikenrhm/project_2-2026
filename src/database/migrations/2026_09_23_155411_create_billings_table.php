<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;


return new class extends Migration
{
    public function up(): void
    {
        Schema::create('billings', function (Blueprint $table) {

            $table->id();

            $table->string('billing_number')
                ->unique();


            // sumber transaksi
            $table->foreignId('sell_car_request_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();


            $table->foreignId('service_appointment_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();



            // snapshot customer
            $table->string('customer_name');

            $table->string('customer_email')
                ->nullable();

            $table->string('customer_phone')
                ->nullable();



            $table->date('billing_date');

            $table->date('due_date')
                ->nullable();



            $table->enum('type', [
                'car_sale',
                'service'
            ]);


            $table->enum('status', [
                'draft',
                'unpaid',
                'paid',
                'cancelled'
            ])
            ->default('draft');



            $table->decimal('subtotal',12,2)
                ->default(0);


            $table->decimal('discount',12,2)
                ->default(0);


            $table->decimal('tax',12,2)
                ->default(0);


            $table->decimal('grand_total',12,2)
                ->default(0);



            $table->text('notes')
                ->nullable();


            $table->timestamps();

        });
    }



    public function down(): void
    {
        Schema::dropIfExists('billings');
    }
};