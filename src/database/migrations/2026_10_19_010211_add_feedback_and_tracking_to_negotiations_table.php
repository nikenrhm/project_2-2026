
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('negotiations', function (Blueprint $table) {
            $table->string('tracking_code')
                ->nullable()
                ->unique();

            $table->text('admin_feedback')->nullable();

            $table->timestamp('responded_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('negotiations', function (Blueprint $table) {
            $table->dropUnique(['tracking_code']);

            $table->dropColumn([
                'tracking_code',
                'admin_feedback',
                'responded_at',
            ]);
        });
    }
};
