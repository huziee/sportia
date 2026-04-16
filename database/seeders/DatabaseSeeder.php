<?php

namespace Database\Seeders;

use App\Models\Plan;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'is_admin' => true,
        ]);

        Setting::set('amount_per_game', '10.00');
        Setting::set('paid_games_limit', '3');
        Setting::set('minimum_withdraw_amount', '50');
        Setting::set('easy_paisa_number', '0300-0000000');

        Plan::create([
            'name' => 'Starter Plan',
            'price' => 20.00,
            'number_of_games_per_day' => 3,
            'monthly_earning' => 90.00,
            'is_active' => true,
        ]);

        Plan::create([
            'name' => 'Pro Plan',
            'price' => 40.00,
            'number_of_games_per_day' => 7,
            'monthly_earning' => 210.00,
            'is_active' => true,
        ]);
    }
}
