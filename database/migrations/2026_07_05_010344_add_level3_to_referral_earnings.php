<?php
// database/migrations/YYYY_MM_DD_HHMMSS_add_level3_to_referral_earnings.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        // Modify the level column to include 'level3'
        DB::statement("ALTER TABLE referral_earnings MODIFY level ENUM('level1', 'level2', 'level3') NOT NULL");
    }

    public function down()
    {
        DB::statement("ALTER TABLE referral_earnings MODIFY level ENUM('level1', 'level2') NOT NULL");
    }
};