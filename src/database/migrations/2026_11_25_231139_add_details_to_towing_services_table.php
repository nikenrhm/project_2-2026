
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('towing_services', 'name')) {
            Schema::table('towing_services', function (Blueprint $table) {
                $table->string('name')->nullable();
            });
        }

        if (!Schema::hasColumn('towing_services', 'description')) {
            Schema::table('towing_services', function (Blueprint $table) {
                $table->text('description')->nullable();
            });
        }

        if (!Schema::hasColumn('towing_services', 'price')) {
            Schema::table('towing_services', function (Blueprint $table) {
                $table->decimal('price', 12, 2)->default(0);
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('towing_services', 'name')) {
            Schema::table('towing_services', function (Blueprint $table) {
                $table->dropColumn('name');
            });
        }

        if (Schema::hasColumn('towing_services', 'description')) {
            Schema::table('towing_services', function (Blueprint $table) {
                $table->dropColumn('description');
            });
        }

        if (Schema::hasColumn('towing_services', 'price')) {
            Schema::table('towing_services', function (Blueprint $table) {
                $table->dropColumn('price');
            });
        }
    }
};
