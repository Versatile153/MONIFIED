<?php
// database/migrations/2026_07_09_000002_add_refund_to_transactions_type_enum.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Add 'refund' to transaction type enum
        DB::statement("ALTER TABLE transactions MODIFY COLUMN type ENUM('deposit', 'withdrawal', 'investment', 'referral_bonus', 'welcome_bonus', 'team_bonus', 'daily_earning', 'investment_completed', 'refund') DEFAULT 'deposit'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert to original enum
        DB::statement("ALTER TABLE transactions MODIFY COLUMN type ENUM('deposit', 'withdrawal', 'investment', 'referral_bonus', 'welcome_bonus', 'team_bonus', 'daily_earning', 'investment_completed') DEFAULT 'deposit'");
    }
};