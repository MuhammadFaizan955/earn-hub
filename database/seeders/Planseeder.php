<?php

namespace Database\Seeders;

use App\Models\Plan;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class PlanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
         $plans = [
            ['name' => "Basic Plan 1", 'price' => 250, 'duration' => 30, 'daily_earning' => 20, 'referral_bonus' => "15%", 'ads_per_day' => 1],
            ['name' => 'Basic Plan 2', 'price' => 500, 'duration' => 30, 'daily_earning' => 20, 'referral_bonus' => "15%", 'ads_per_day' => 45],
            ['name' => 'Basic Plan 3', 'price' => 1000, 'duration' => 30, 'daily_earning' => 92, 'referral_bonus' => "15%", 'ads_per_day' => 10],
            ['name' => 'Basic Plan 4', 'price' => 2500, 'duration' => 30, 'daily_earning' => 250, 'referral_bonus' => "15%", 'ads_per_day' => 15],
            ['name' => 'Standard Plan 1', 'price' => 5000, 'duration' => 30, 'daily_earning' => 625, 'referral_bonus' => "15%", 'ads_per_day' => 20],
            ['name' => 'Standard Plan 2', 'price' => 10000, 'duration' => 30, 'daily_earning' => 1250, 'referral_bonus' => "15%", 'ads_per_day' => 25],
            ['name' => 'Standard Plan 3', 'price' => 25000, 'duration' => 30, 'daily_earning' => 3125, 'referral_bonus' => "15%", 'ads_per_day' => 30],
            ['name' => 'Premium Plan', 'price' => 50000, 'duration' => 30, 'daily_earning' => 6250, 'referral_bonus' => "15%", 'ads_per_day' => 30],
            ['name' => 'Elite Plan', 'price' => 75000, 'duration' => 30, 'daily_earning' => 9375, 'referral_bonus' => "15%", 'ads_per_day' => 30],
            ['name' => 'Ultimate Plan', 'price' => 100000, 'duration' => 30, 'daily_earning' => 12500, 'referral_bonus' => "15%", 'ads_per_day' => 35],
            ['name' => 'VIP Plan', 'price' => 120000, 'duration' => 30, 'daily_earning' => 12500, 'referral_bonus' => "15%", 'ads_per_day' => 35],
            ['name' =>'Executive Plan', 'price' => 250000, 'duration' => 30, 'daily_earning' => 25000, 'referral_bonus' => "15%", 'ads_per_day' => 40],
            ['name'=> 'Premium Plan', 'price' => 500000, 'duration' => 30, 'daily_earning' => 50000, 'referral_bonus' => "15%", 'ads_per_day' => 50],

            // add all other plans here...
        ];
        foreach ($plans as $plan) {
            Plan::create($plan);
        }
    }
}
