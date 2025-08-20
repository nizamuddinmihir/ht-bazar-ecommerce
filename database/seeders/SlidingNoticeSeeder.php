<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Backend\SlidingNotice;

class SlidingNoticeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $notice = new SlidingNotice();
        $notice->notice = '🛍️ Big Sale Alert! Up to 50% off on all items! 🕒 Limited time offer – Shop Now! 🚚 Free shipping on orders over $50! 💳 Secure Checkout Guaranteed! 🛍️ Big Sale Alert! Up to 50% off on all items! 🕒 Limited time offer – Shop Now! 🚚 Free shipping on orders over $50! 💳 Secure Checkout Guaranteed!';
        $notice->status = true;
        $notice->save();
    }
}
