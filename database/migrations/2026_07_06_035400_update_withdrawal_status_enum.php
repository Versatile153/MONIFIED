<?php
// database/migrations/2026_07_06_000000_update_withdrawal_status_enum.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        // If you need to modify the status column
        Schema::table('withdrawal_requests', function (Blueprint $table) {
            // If using enum, you may need to modify it
            // This is a safer approach - drop and recreate if needed
        });

        // Update existing records if needed
        DB::table('withdrawal_requests')
            ->where('status', 'completed')
            ->update(['status' => 'disbursed']);
    }

    public function down()
    {
        // Rollback changes
        DB::table('withdrawal_requests')
            ->where('status', 'disbursed')
            ->update(['status' => 'completed']);
    }
};