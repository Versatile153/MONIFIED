<?php
// database/migrations/YYYY_MM_DD_HHMMSS_update_transactions_table_add_missing_columns.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        Schema::table('transactions', function (Blueprint $table) {
            // Check if transaction_id column exists
            if (!Schema::hasColumn('transactions', 'transaction_id')) {
                $table->string('transaction_id')->unique()->after('id');
            }

            // Check if user_id column exists
            if (!Schema::hasColumn('transactions', 'user_id')) {
                $table->foreignId('user_id')->after('id')->constrained('users')->onDelete('cascade');
            }

            // Check if type column exists
            if (!Schema::hasColumn('transactions', 'type')) {
                $table->enum('type', ['deposit', 'withdrawal', 'investment', 'referral_bonus', 'welcome_bonus', 'team_bonus', 'daily_earning'])->after('transaction_id');
            }

            // Check if status column exists
            if (!Schema::hasColumn('transactions', 'status')) {
                $table->enum('status', ['pending', 'processing', 'completed', 'failed', 'cancelled'])->default('pending')->after('type');
            }

            // Check if amount column exists
            if (!Schema::hasColumn('transactions', 'amount')) {
                $table->decimal('amount', 15, 2)->after('status');
            }

            // Check if charge column exists
            if (!Schema::hasColumn('transactions', 'charge')) {
                $table->decimal('charge', 15, 2)->default(0)->after('amount');
            }

            // Check if net_amount column exists
            if (!Schema::hasColumn('transactions', 'net_amount')) {
                $table->decimal('net_amount', 15, 2)->after('charge');
            }

            // Check if payment_method column exists
            if (!Schema::hasColumn('transactions', 'payment_method')) {
                $table->string('payment_method')->nullable()->after('net_amount');
            }

            // Check if reference column exists
            if (!Schema::hasColumn('transactions', 'reference')) {
                $table->string('reference')->nullable()->after('payment_method');
            }

            // Check if description column exists
            if (!Schema::hasColumn('transactions', 'description')) {
                $table->text('description')->nullable()->after('reference');
            }

            // Check if metadata column exists
            if (!Schema::hasColumn('transactions', 'metadata')) {
                $table->json('metadata')->nullable()->after('description');
            }

            // Check if completed_at column exists
            if (!Schema::hasColumn('transactions', 'completed_at')) {
                $table->timestamp('completed_at')->nullable()->after('metadata');
            }

            // Add indexes
            if (!Schema::hasIndex('transactions', 'transactions_user_id_type_index')) {
                $table->index(['user_id', 'type']);
            }
            if (!Schema::hasIndex('transactions', 'transactions_status_index')) {
                $table->index('status');
            }
            if (!Schema::hasIndex('transactions', 'transactions_transaction_id_index')) {
                $table->index('transaction_id');
            }
        });
    }

    public function down()
    {
        Schema::table('transactions', function (Blueprint $table) {
            // Drop columns if they exist
            $columns = [
                'transaction_id',
                'user_id',
                'type',
                'status',
                'amount',
                'charge',
                'net_amount',
                'payment_method',
                'reference',
                'description',
                'metadata',
                'completed_at'
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('transactions', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};