<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sales_invoices', function (Blueprint $table) {
            $table->foreignId('negotiation_id')
                ->nullable()
                ->unique()
                ->after('id')
                ->constrained('negotiations')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('sales_invoices', function (Blueprint $table) {
            $table->dropForeign([
                'negotiation_id',
            ]);

            $table->dropUnique([
                'sales_invoices_negotiation_id_unique',
            ]);

            $table->dropColumn('negotiation_id');
        });
    }
};