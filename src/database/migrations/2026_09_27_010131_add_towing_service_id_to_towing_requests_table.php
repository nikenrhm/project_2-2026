<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;


return new class extends Migration
{

    public function up(): void
    {

        Schema::table('towing_requests', function (Blueprint $table) {

            $table->foreignId('towing_service_id')
                ->nullable()
                ->after('towing_driver_id')
                ->constrained('towing_services')
                ->nullOnDelete();

        });

    }



    public function down(): void
    {

        Schema::table('towing_requests', function (Blueprint $table) {

            $table->dropForeign([
                'towing_service_id'
            ]);

            $table->dropColumn(
                'towing_service_id'
            );

        });

    }

};