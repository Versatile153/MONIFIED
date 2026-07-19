<?php
// database/migrations/xxxx_xx_xx_add_max_purchases_to_investment_packages_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('investment_packages', function (Blueprint $table) {
            $table->integer('max_purchases')->default(5)->after('sort_order');
        });
    }

    public function down()
    {
        Schema::table('investment_packages', function (Blueprint $table) {
            $table->dropColumn('max_purchases');
        });
    }
};