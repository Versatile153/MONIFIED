<?php
// database/seeders/InvestmentPackageSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\InvestmentPackage;
use Illuminate\Support\Facades\Schema;

class InvestmentPackageSeeder extends Seeder
{
    public function run()
    {
        // Clear existing packages
        Schema::disableForeignKeyConstraints();
        InvestmentPackage::truncate();
        Schema::enableForeignKeyConstraints();

        $packages = [
            // Entry Level
            [
                'name' => 'Monni Starter',
                'slug' => 'monni-starter',
                'price' => 3000,
                'daily_return' => 1050,
                'duration_days' => 60,
                'total_return' => 63000,
                'min_deposit' => 3000,
                'min_withdrawal' => 1000,
                'withdrawal_charge' => 15,
                'welcome_bonus' => 1000,
                'is_active' => true,
                'sort_order' => 1,
                'max_purchases' => 3,  // Can buy 3 times
            ],
            [
                'name' => 'Monni Basic',
                'slug' => 'monni-basic',
                'price' => 5000,
                'daily_return' => 1750,
                'duration_days' => 60,
                'total_return' => 105000,
                'min_deposit' => 5000,
                'min_withdrawal' => 1000,
                'withdrawal_charge' => 15,
                'welcome_bonus' => 1000,
                'is_active' => true,
                'sort_order' => 2,
                'max_purchases' => 5,  // Can buy 5 times
            ],
            [
                'name' => 'Monni Silver',
                'slug' => 'monni-silver',
                'price' => 10000,
                'daily_return' => 3500,
                'duration_days' => 60,
                'total_return' => 210000,
                'min_deposit' => 10000,
                'min_withdrawal' => 1000,
                'withdrawal_charge' => 15,
                'welcome_bonus' => 1000,
                'is_active' => true,
                'sort_order' => 3,
                'max_purchases' => 5,
            ],
            
            // Mid Level
            [
                'name' => 'Monni Gold',
                'slug' => 'monni-gold',
                'price' => 15000,
                'daily_return' => 5250,
                'duration_days' => 60,
                'total_return' => 315000,
                'min_deposit' => 15000,
                'min_withdrawal' => 1000,
                'withdrawal_charge' => 15,
                'welcome_bonus' => 1000,
                'is_active' => true,
                'sort_order' => 4,
                'max_purchases' => 5,
            ],
            [
                'name' => 'Monni Platinum',
                'slug' => 'monni-platinum',
                'price' => 20000,
                'daily_return' => 7000,
                'duration_days' => 60,
                'total_return' => 420000,
                'min_deposit' => 20000,
                'min_withdrawal' => 1000,
                'withdrawal_charge' => 15,
                'welcome_bonus' => 1000,
                'is_active' => true,
                'sort_order' => 5,
                'max_purchases' => 5,
            ],
            [
                'name' => 'Monni Diamond',
                'slug' => 'monni-diamond',
                'price' => 30000,
                'daily_return' => 10500,
                'duration_days' => 60,
                'total_return' => 630000,
                'min_deposit' => 30000,
                'min_withdrawal' => 1000,
                'withdrawal_charge' => 15,
                'welcome_bonus' => 1000,
                'is_active' => true,
                'sort_order' => 6,
                'max_purchases' => 5,
            ],
            
            // Premium
            [
                'name' => 'Monni Premium',
                'slug' => 'monni-premium',
                'price' => 50000,
                'daily_return' => 17500,
                'duration_days' => 60,
                'total_return' => 1050000,
                'min_deposit' => 50000,
                'min_withdrawal' => 1000,
                'withdrawal_charge' => 15,
                'welcome_bonus' => 1000,
                'is_active' => true,
                'sort_order' => 7,
                'max_purchases' => 5,
            ],
            [
                'name' => 'Monni Executive',
                'slug' => 'monni-executive',
                'price' => 80000,
                'daily_return' => 28000,
                'duration_days' => 60,
                'total_return' => 1680000,
                'min_deposit' => 80000,
                'min_withdrawal' => 1000,
                'withdrawal_charge' => 15,
                'welcome_bonus' => 1000,
                'is_active' => true,
                'sort_order' => 8,
                'max_purchases' => 5,
            ],
            [
                'name' => 'Monni Elite',
                'slug' => 'monni-elite',
                'price' => 100000,
                'daily_return' => 35000,
                'duration_days' => 60,
                'total_return' => 2100000,
                'min_deposit' => 100000,
                'min_withdrawal' => 1000,
                'withdrawal_charge' => 15,
                'welcome_bonus' => 1000,
                'is_active' => true,
                'sort_order' => 9,
                'max_purchases' => 5,
            ],
            
            // Investor
            [
                'name' => 'Monni Investor',
                'slug' => 'monni-investor',
                'price' => 200000,
                'daily_return' => 70000,
                'duration_days' => 60,
                'total_return' => 4200000,
                'min_deposit' => 200000,
                'min_withdrawal' => 1000,
                'withdrawal_charge' => 15,
                'welcome_bonus' => 1000,
                'is_active' => true,
                'sort_order' => 10,
                'max_purchases' => 5,
            ],
            [
                'name' => 'Monni Wealth Builder',
                'slug' => 'monni-wealth-builder',
                'price' => 500000,
                'daily_return' => 105000,
                'duration_days' => 60,
                'total_return' => 6300000,
                'min_deposit' => 500000,
                'min_withdrawal' => 1000,
                'withdrawal_charge' => 15,
                'welcome_bonus' => 1000,
                'is_active' => true,
                'sort_order' => 11,
                'max_purchases' => 5,
            ],
            
            // Legacy
            [
                'name' => 'Monni Wealth Creator',
                'slug' => 'monni-wealth-creator',
                'price' => 500000,
                'daily_return' => 175000,
                'duration_days' => 60,
                'total_return' => 10500000,
                'min_deposit' => 500000,
                'min_withdrawal' => 1000,
                'withdrawal_charge' => 15,
                'welcome_bonus' => 1000,
                'is_active' => true,
                'sort_order' => 12,
                'max_purchases' => 5,
            ],
            [
                'name' => 'Monni Legacy',
                'slug' => 'monni-legacy',
                'price' => 1000000,
                'daily_return' => 350000,
                'duration_days' => 60,
                'total_return' => 21000000,
                'min_deposit' => 1000000,
                'min_withdrawal' => 1000,
                'withdrawal_charge' => 15,
                'welcome_bonus' => 1000,
                'is_active' => true,
                'sort_order' => 13,
                'max_purchases' => 5,
            ],
        ];

        foreach ($packages as $package) {
            InvestmentPackage::create($package);
        }

        $this->command->info('✅ Monnified investment packages seeded successfully!');
        
        // Display summary
        $this->command->info("\n📊 Package Summary:");
        $this->command->table(
            ['Package', 'Price (₦)', 'Daily Return (₦)', 'Total Return (₦)', 'Duration', 'Max Purchases'],
            array_map(function($pkg) {
                return [
                    $pkg['name'],
                    number_format($pkg['price']),
                    number_format($pkg['daily_return']),
                    number_format($pkg['total_return']),
                    $pkg['duration_days'] . ' days',
                    $pkg['max_purchases'] . 'x',
                ];
            }, $packages)
        );
        
        $this->command->info("\n📋 Purchase Limits:");
        $this->command->line('  • ₦3,000 (Monni Starter): ' . $packages[0]['max_purchases'] . ' times');
        $this->command->line('  • ₦5,000 (Monni Basic): ' . $packages[1]['max_purchases'] . ' times');
        $this->command->line('  • All other packages: 5 times');
        $this->command->line('  • Duration: 60 days for ALL packages');
        
        $this->command->info("\n📈 Referral Commissions:");
        $this->command->line('  • Level 1: 20% of investment amount');
        $this->command->line('  • Level 2: 2% of investment amount');
        $this->command->line('  • Level 3: 1% of investment amount');
    }
}