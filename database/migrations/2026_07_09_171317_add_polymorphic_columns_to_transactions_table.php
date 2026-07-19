<?php
// database/migrations/2026_07_09_000001_add_polymorphic_columns_to_transactions_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            // Add polymorphic columns
            $table->nullableMorphs('transactionable');
            
            // Add investment_id column as alternative
            $table->unsignedBigInteger('investment_id')->nullable()->after('user_id');
            $table->foreign('investment_id')->references('id')->on('user_investments')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropMorphs('transactionable');
            $table->dropForeign(['investment_id']);
            $table->dropColumn('investment_id');
        });
    }
};