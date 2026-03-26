<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Plan;

class PlanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Plan::create([
            'name' => 'Free',
            'price' => 0.00,
            'locator_limit' => 5,
            'duration_days' => 30,
            'is_active' => true,
        ]);

        Plan::create([
            'name' => 'Pro',
            'price' => 19.00,
            'locator_limit' => 50,
            'duration_days' => 30,
            'is_active' => true,
        ]);

        Plan::create([
            'name' => 'Enterprise',
            'price' => 49.00,
            'locator_limit' => 999,
            'duration_days' => 30,
            'is_active' => true,
        ]);
    }
}
