<?php

namespace Database\Seeders;

use App\Enums\Status;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class WhyChooseUsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('how_it_works')->insert([
            [
                'description' => '🚚 **Fast & Reliable Delivery** – অর্ডার দ্রুত এবং নিরাপদে আপনার কাছে পৌঁছায়।',
                'status' => Status::ACTIVE->value,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'description' => '💳 **Secure Payment Options** – Cash on Delivery এবং Online Payment উভয়ই সহজ ও নিরাপদ।',
                'status' => Status::ACTIVE->value,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'description' => '🛒 **Huge Product Selection** – হাজার হাজার পণ্য এক ছাদের নিচে।',
                'status' => Status::ACTIVE->value,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'description' => '⭐ **Trusted by Thousands** – আমাদের সন্তুষ্ট গ্রাহকের সংখ্যা প্রমাণ করে আমাদের বিশ্বাসযোগ্যতা।',
                'status' => Status::ACTIVE->value,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'description' => '🎁 **Exciting Offers & Discounts** – নিয়মিত ডিল এবং বিশেষ ছাড়ে শপিং আরও সাশ্রয়ী।',
                'status' => Status::ACTIVE->value,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'description' => '📞 **24/7 Customer Support** – যেকোনো সমস্যা বা প্রশ্নের জন্য dedicated support।',
                'status' => Status::ACTIVE->value,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
