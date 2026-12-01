<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('towing_tracking_locations', function (Blueprint $table) {

            $table->foreignId('towing_request_id')
                ->constrained('towing_requests')
                ->cascadeOnDelete();

            $table->foreignId('towing_driver_id')
                ->constrained('towing_drivers')
                ->cascadeOnDelete();

            $table->decimal('latitude', 10, 7);

            $table->decimal('longitude', 10, 7);

            $table->decimal('accuracy', 10, 2)
                ->nullable();

            $table->decimal('speed', 8, 2)
                ->nullable();

            $table->decimal('heading', 6, 2)
                ->nullable();

            $table->timestamp('recorded_at')
                ->useCurrent();

            $table->index(
                ['towing_request_id', 'recorded_at'],
                'tracking_request_recorded_idx'
            );

            $table->index(
                ['towing_driver_id', 'recorded_at'],
                'tracking_driver_recorded_idx'
            );
        });
    }

    public function down(): void
    {
        Schema::table('towing_tracking_locations', function (Blueprint $table) {

            $table->dropIndex('tracking_request_recorded_idx');

            $table->dropIndex('tracking_driver_recorded_idx');

            $table->dropForeign(['towing_request_id']);

            $table->dropForeign(['towing_driver_id']);

            $table->dropColumn([
                'towing_request_id',
                'towing_driver_id',
                'latitude',
                'longitude',
                'accuracy',
                'speed',
                'heading',
                'recorded_at',
            ]);
        });
    }
};
