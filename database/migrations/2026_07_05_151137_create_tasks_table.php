<?php
// database/migrations/2026_07_05_000002_create_tasks_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('type')->default('referral');
            $table->integer('target_count');
            $table->decimal('reward_amount', 15, 2);
            $table->string('icon')->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('user_tasks', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('task_id');
            $table->enum('status', ['pending', 'completed', 'claimed'])->default('pending');
            $table->timestamp('claimed_at')->nullable();
            $table->integer('progress')->default(0);
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('task_id')->references('id')->on('tasks')->onDelete('cascade');
            $table->unique(['user_id', 'task_id']);
        });

        // Seed default tasks
        $tasks = [
            ['name' => 'Invite 2 Persons', 'description' => 'Refer 2 people to join Monnified', 'target_count' => 2, 'reward_amount' => 500, 'icon' => '👥', 'sort_order' => 1],
            ['name' => 'Invite 5 Persons', 'description' => 'Refer 5 people to join Monnified', 'target_count' => 5, 'reward_amount' => 3000, 'icon' => '👥', 'sort_order' => 2],
            ['name' => 'Invite 10 Persons', 'description' => 'Refer 10 people to join Monnified', 'target_count' => 10, 'reward_amount' => 8000, 'icon' => '👥', 'sort_order' => 3],
            ['name' => 'Invite 20 Persons', 'description' => 'Refer 20 people to join Monnified', 'target_count' => 20, 'reward_amount' => 15000, 'icon' => '👥', 'sort_order' => 4],
            ['name' => 'Invite 30 Persons', 'description' => 'Refer 30 people to join Monnified', 'target_count' => 30, 'reward_amount' => 25000, 'icon' => '👥', 'sort_order' => 5],
            ['name' => 'Invite 40 Persons', 'description' => 'Refer 40 people to join Monnified', 'target_count' => 40, 'reward_amount' => 35000, 'icon' => '👥', 'sort_order' => 6],
        ];

        DB::table('tasks')->insert($tasks);
    }

    public function down()
    {
        Schema::dropIfExists('user_tasks');
        Schema::dropIfExists('tasks');
    }
};