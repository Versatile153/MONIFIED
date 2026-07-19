<?php
// database/migrations/xxxx_xx_xx_add_task_reward_to_transactions_type_enum.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        // Get the current ENUM values
        $enumValues = [
            'deposit',
            'withdrawal',
            'investment',
            'daily_earning',
            'referral_bonus',
            'welcome_bonus',
            'team_bonus',
            'investment_completed',
            'refund',
            'adjustment',
            'task_reward'  // ADD THIS
        ];

        // Modify the ENUM column to include task_reward
        $enumString = "'" . implode("','", $enumValues) . "'";
        DB::statement("ALTER TABLE transactions MODIFY COLUMN type ENUM($enumString) NOT NULL");
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        // Remove task_reward from ENUM
        $enumValues = [
            'deposit',
            'withdrawal',
            'investment',
            'daily_earning',
            'referral_bonus',
            'welcome_bonus',
            'team_bonus',
            'investment_completed',
            'refund',
            'adjustment'
        ];

        $enumString = "'" . implode("','", $enumValues) . "'";
        DB::statement("ALTER TABLE transactions MODIFY COLUMN type ENUM($enumString) NOT NULL");
    }
};