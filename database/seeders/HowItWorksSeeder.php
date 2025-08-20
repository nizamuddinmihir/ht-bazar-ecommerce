<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Backend\HowItWork;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class HowItWorksSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $steps = [
            [
                'title' => 'Browse Our Services',
                'description' => 'Explore a wide range of digital subscription services from entertainment to productivity tools.',
                'position' => 1,
                'status' => true,
            ],
            [
                'title' => 'Select Your Plan',
                'description' => 'Choose the subscription plan that fits your needs and budget best.',
                'position' => 2,
                'status' => true,
            ],
            [
                'title' => 'Secure Payment',
                'description' => 'Pay using trusted and secure payment gateways like SSLcommerz and bKash.',
                'position' => 3,
                'status' => true,
            ],
            [
                'title' => 'Get Instant Access',
                'description' => 'Receive your subscription details instantly via email or dashboard after payment.',
                'position' => 4,
                'status' => true,
            ],
            [
                'title' => 'Track Your Orders',
                'description' => 'Easily monitor your orders and subscription status from your user dashboard.',
                'position' => 5,
                'status' => true,
            ],
            [
                'title' => '24/7 Customer Support',
                'description' => 'Contact our support team anytime for assistance with your subscriptions.',
                'position' => 6,
                'status' => true,
            ],
        ];

        foreach ($steps as $step) {
            HowItWork::create($step);
        }
    }
}
