
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Hubungkan profil driver dengan akun User
        if (!Schema::hasColumn('towing_drivers', 'user_id')) {
            Schema::table('towing_drivers', function (Blueprint $table) {
                $table->foreignId('user_id')
                    ->nullable()
                    ->unique()
                    ->constrained('users')
                    ->nullOnDelete();
            });
        }

        // Hubungkan permintaan towing dengan akun Customer
        if (!Schema::hasColumn('towing_requests', 'user_id')) {
            Schema::table('towing_requests', function (Blueprint $table) {
                $table->foreignId('user_id')
                    ->nullable()
                    ->constrained('users')
                    ->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('towing_requests', 'user_id')) {
            Schema::table('towing_requests', function (Blueprint $table) {
                $table->dropConstrainedForeignId('user_id');
            });
        }

        if (Schema::hasColumn('towing_drivers', 'user_id')) {
            Schema::table('towing_drivers', function (Blueprint $table) {
                $table->dropUnique(['user_id']);
                $table->dropConstrainedForeignId('user_id');
            });
        }
    }
};
