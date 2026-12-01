<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('negotiations', 'feedback')) {
            Schema::table('negotiations', function (Blueprint $table) {
                $table->text('feedback')->nullable();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('negotiations', 'feedback')) {
            Schema::table('negotiations', function (Blueprint $table) {
                $table->dropColumn('feedback');
            });
        }
    }
};
