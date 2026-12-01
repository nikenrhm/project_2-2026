<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (
            Schema::hasTable('towing_services') &&
            !Schema::hasColumn('towing_services', 'status')
        ) {
            Schema::table('towing_services', function (Blueprint $table) {
                $table->string('status')
                    ->default('active');
            });
        }
    }

    public function down(): void
    {
        if (
            Schema::hasTable('towing_services') &&
            Schema::hasColumn('towing_services', 'status')
        ) {
            Schema::table('towing_services', function (Blueprint $table) {
                $table->dropColumn('status');
            });
        }
    }
};