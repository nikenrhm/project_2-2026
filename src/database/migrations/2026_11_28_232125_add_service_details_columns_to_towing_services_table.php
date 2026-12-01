
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('towing_services', function (Blueprint $table) {

            if (!Schema::hasColumn('towing_services', 'name')) {
                $table->string('name')->nullable();
            }

            if (!Schema::hasColumn('towing_services', 'description')) {
                $table->text('description')->nullable();
            }

            if (!Schema::hasColumn('towing_services', 'price')) {
                $table->decimal('price', 12, 2)->default(0);
            }

        });
    }

    public function down(): void
    {
        Schema::table('towing_services', function (Blueprint $table) {

            $columns = [];

            foreach (['name', 'description', 'price'] as $column) {
                if (Schema::hasColumn('towing_services', $column)) {
                    $columns[] = $column;
                }
            }

            if (!empty($columns)) {
                $table->dropColumn($columns);
            }

        });
    }
};
