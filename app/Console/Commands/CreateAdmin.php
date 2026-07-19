<?php
// app/Console/Commands/CreateAdmin.php

namespace App\Console\Commands;

use App\Models\Admin;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

class CreateAdmin extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'admin:create
                            {--email= : Admin email address}
                            {--name= : Admin full name}
                            {--password= : Admin password}
                            {--role=admin : Admin role (super_admin, admin, manager)}
                            {--force : Force create without confirmation}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a new admin user';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🛡️  Admin Creation Tool');
        $this->info('═══════════════════════════════════');

        // Get input
        $name = $this->option('name') ?? $this->ask('Enter admin full name');
        $email = $this->option('email') ?? $this->ask('Enter admin email address');
        $password = $this->option('password') ?? $this->secret('Enter admin password (min 8 characters)');
        $role = $this->option('role') ?? $this->choice('Select admin role', ['super_admin', 'admin', 'manager'], 1);
        $force = $this->option('force');

        // Validate input
        $validator = Validator::make([
            'name' => $name,
            'email' => $email,
            'password' => $password,
            'role' => $role,
        ], [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:admins,email',
            'password' => 'required|string|min:8',
            'role' => 'required|in:super_admin,admin,manager',
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error('❌ ' . $error);
            }
            return 1;
        }

        // Confirm creation
        if (!$force) {
            $this->info("\n📋 Admin Details:");
            $this->line("  • Name: <fg=cyan>{$name}</>");
            $this->line("  • Email: <fg=cyan>{$email}</>");
            $this->line("  • Role: <fg=cyan>" . ucfirst(str_replace('_', ' ', $role)) . "</>");
            $this->line("  • Password: <fg=cyan>********</>");

            if (!$this->confirm("\n⚠️  Create this admin user?", true)) {
                $this->info('❌ Admin creation cancelled.');
                return 0;
            }
        }

        // Create admin
        try {
            $admin = Admin::create([
                'name' => $name,
                'email' => $email,
                'password' => $password,
                'role' => $role,
                'is_active' => true,
            ]);

            $this->info("\n✅ Admin created successfully!");
            $this->info("═══════════════════════════════════");
            $this->line("  🆔 ID: <fg=cyan>{$admin->id}</>");
            $this->line("  👤 Name: <fg=cyan>{$admin->name}</>");
            $this->line("  📧 Email: <fg=cyan>{$admin->email}</>");
            $this->line("  🎯 Role: <fg=cyan>" . ucfirst(str_replace('_', ' ', $admin->role)) . "</>");
            $this->line("  🔑 Password: <fg=cyan>******** (use the one you provided)</>");
            $this->info("═══════════════════════════════════");
            $this->info("\n🔗 Login URL: " . route('admin.login'));

            return 0;

        } catch (\Exception $e) {
            $this->error('❌ Failed to create admin: ' . $e->getMessage());
            return 1;
        }
    }
}