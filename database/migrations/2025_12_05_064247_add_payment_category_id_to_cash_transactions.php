<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cash_transactions', function (Blueprint $table) {
            $table->foreignId('payment_category_id')
                  ->nullable()
                  ->after('id') // opsional, cuma posisi kolom
                  ->constrained('payment_categories')
                  ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('cash_transactions', function (Blueprint $table) {
            $table->dropForeign(['payment_category_id']);
            $table->dropColumn('payment_category_id');
        });
    }
};

