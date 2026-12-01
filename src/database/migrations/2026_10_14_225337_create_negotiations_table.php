<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;


return new class extends Migration
{

    public function up(): void
    {
        Schema::create('negotiations', function (Blueprint $table) {

            $table->id();

            $table->foreignId('car_id')
                ->constrained()
                ->cascadeOnDelete();


            $table->string('customer_name');

            $table->string('phone');


            $table->decimal('offer_price',12,2);


            $table->text('reason')
                ->nullable();


            $table->enum('status',[
                'pending',
                'accepted',
                'rejected',
                'counter_offer'
            ])
            ->default('pending');


            $table->decimal('counter_price',12,2)
                ->nullable();


            $table->timestamps();

        });
    }


    public function down(): void
    {
        Schema::dropIfExists('negotiations');
    }

};