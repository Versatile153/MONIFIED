<?php
// database/migrations/2026_07_09_000003_add_disbursed_to_withdrawal_requests_status_enum.php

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
        // Add 'disbursed' to withdrawal requests status enum
        DB::statement("ALTER TABLE withdrawal_requests MODIFY COLUMN status ENUM('pending', 'processing', 'disbursed', 'failed') DEFAULT 'pending'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert to original enum
        DB::statement("ALTER TABLE withdrawal_requests MODIFY COLUMN status ENUM('pending', 'processing', 'completed', 'failed') DEFAULT 'pending'");
    }
};