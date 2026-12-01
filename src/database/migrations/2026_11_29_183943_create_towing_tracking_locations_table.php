
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('towing_tracking_locations', function (Blueprint $table) {

            $table->id();

            // Relasi permintaan towing
            $table->foreignId('towing_request_id')
                ->constrained('towing_requests')
                ->cascadeOnDelete();

            // Relasi Driver
            $table->foreignId('towing_driver_id')
                ->constrained('towing_drivers')
                ->cascadeOnDelete();

            // Koordinat GPS
            $table->decimal('latitude', 10, 7);

            $table->decimal('longitude', 10, 7);

            // Informasi GPS tambahan
            $table->decimal('accuracy', 10, 2)
                ->nullable();

            $table->decimal('speed', 8, 2)
                ->nullable();

            $table->decimal('heading', 6, 2)
                ->nullable();

            // Waktu pengambilan koordinat
            $table->timestamp('recorded_at')
                ->useCurrent();

            $table->timestamps();

            // Index pencarian lokasi berdasarkan request
            $table->index([
                'towing_request_id',
                'recorded_at'
            ]);

            // Index pencarian lokasi berdasarkan Driver
            $table->index([
                'towing_driver_id',
                'recorded_at'
            ]);

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('towing_tracking_locations');
    }
};
