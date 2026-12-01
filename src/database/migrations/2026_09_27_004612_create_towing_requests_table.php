<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;


return new class extends Migration
{
    public function up(): void
    {
        Schema::create('towing_requests', function (Blueprint $table) {

            $table->id();


            // Customer Information
            $table->string('customer_name');

            $table->string('phone');



            // Vehicle
            $table->foreignId('car_id')
                ->nullable()
                ->constrained('cars')
                ->nullOnDelete();



            // Driver Towing
            $table->foreignId('towing_driver_id')
                ->nullable()
                ->constrained('towing_drivers')
                ->nullOnDelete();



            // Request Detail
            $table->string('service_type');


            $table->text('location');


            $table->text('destination')
                ->nullable();



            $table->text('description')
                ->nullable();



            // Status
            $table->enum('status', [

                'pending',

                'assigned',

                'on_the_way',

                'arrived',

                'completed',

                'cancelled',

            ])
            ->default('pending');



            $table->decimal('price',12,2)
                ->default(0);



            $table->timestamps();

        });
    }


    public function down(): void
    {
        Schema::dropIfExists('towing_requests');
    }
};