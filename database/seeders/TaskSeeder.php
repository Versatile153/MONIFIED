<?php
// database/seeders/TaskSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class TaskSeeder extends Seeder
{
    public function run()
    {
        Schema::disableForeignKeyConstraints();
        DB::table('tasks')->truncate();
        Schema::enableForeignKeyConstraints();

        $tasks = [
            [
                'name' => 'Invite 2 Persons',
                'description' => 'Get 2 referrals to make their first deposit',
                'type' => 'referral',
                'target_count' => 2,
                'reward_amount' => 500,
                'icon' => '👥',
                'is_active' => true,
                'sort_order' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Invite 5 Persons',
                'description' => 'Get 5 referrals to make their first deposit',
                'type' => 'referral',
                'target_count' => 5,
                'reward_amount' => 3000,
                'icon' => '👥',
                'is_active' => true,
                'sort_order' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Invite 10 Persons',
                'description' => 'Get 10 referrals to make their first deposit',
                'type' => 'referral',
                'target_count' => 10,
                'reward_amount' => 8000,
                'icon' => '👥',
                'is_active' => true,
                'sort_order' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Invite 30 Persons',
                'description' => 'Get 30 referrals to make their first deposit',
                'type' => 'referral',
                'target_count' => 30,
                'reward_amount' => 12000,
                'icon' => '👥',
                'is_active' => true,
                'sort_order' => 4,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Invite 45 Persons',
                'description' => 'Get 45 referrals to make their first deposit',
                'type' => 'referral',
                'target_count' => 45,
                'reward_amount' => 20000,
                'icon' => '👥',
                'is_active' => true,
                'sort_order' => 5,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Invite 60 Persons',
                'description' => 'Get 60 referrals to make their first deposit',
                'type' => 'referral',
                'target_count' => 60,
                'reward_amount' => 28000,
                'icon' => '👥',
                'is_active' => true,
                'sort_order' => 6,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Invite 80 Persons',
                'description' => 'Get 80 referrals to make their first deposit',
                'type' => 'referral',
                'target_count' => 80,
                'reward_amount' => 40000,
                'icon' => '👥',
                'is_active' => true,
                'sort_order' => 7,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('tasks')->insert($tasks);

        $this->command->info('✅ Tasks seeded successfully!');
        $this->command->info('📊 Total tasks: ' . count($tasks));
        
        $this->command->info("\n📋 Task Summary:");
        $this->command->table(
            ['Task', 'Target', 'Reward (₦)'],
            array_map(function($task) {
                return [
                    $task['name'],
                    $task['target_count'] . ' referrals with deposit',
                    number_format($task['reward_amount']),
                ];
            }, $tasks)
        );
    }
}