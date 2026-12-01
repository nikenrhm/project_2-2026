<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;


return new class extends Migration
{
    public function up(): void
    {
        Schema::create('towing_drivers', function (Blueprint $table) {

            $table->id();


            $table->string('name');


            $table->string('phone')
                ->nullable();


            $table->string('vehicle_number')
                ->nullable();


            $table->string('vehicle_type')
                ->nullable();


            $table->enum('status', [
                'available',
                'busy',
                'inactive'
            ])
            ->default('available');


            $table->text('notes')
                ->nullable();


            $table->timestamps();

        });
    }


    public function down(): void
    {
        Schema::dropIfExists('towing_drivers');
    }
};