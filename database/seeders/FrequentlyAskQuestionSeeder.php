<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FrequentlyAskQuestionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('frequently_ask_questions')->insert([
            [
                'question' => 'HTBazar.com কী?',
                'answer' => "HTBazar.com হল বাংলাদেশের একটি বিশ্বস্ত অনলাইন হাইপারমার্কেট, যেখানে আপনি সাশ্রয়ী মূল্যে অরিজিনাল প্রোডাক্ট পাবেন। আমরা Fast Cash on Delivery (COD) সহ সেরা শপিং এক্সপেরিয়েন্স নিশ্চিত করি।\n<br>\n<br>✔️ 100% Original Products\n<br>✔️ Reliable Customer Support\n<br>✔️ Secure Packaging\n<br>✔️ Fast & Safe Delivery",
                'position' => 1,
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'question' => 'কিভাবে Order দিবো & Payment Options কী?',
                'answer' => "🛒 Order Process:\n<br><br>1️⃣ Product Select করে Cart-এ Add করুন।\n<br>2️⃣ Checkout-এ গিয়ে Shipping Details দিন।\n<br>3️⃣ Payment Method সিলেক্ট করুন: COD, bKash, Nagad, Rocket, SSLCommerz।\n<br>4️⃣ 7 AM - 1 AM এর মধ্যে আমাদের টিম Order Confirm করবে।\n<br>5️⃣ 11 AM - 11 PM এর মধ্যে ডেলিভারি প্রসেস করা হবে।\n<br>\n<br>💰 Payment Methods:\n<br>✔️ Cash on Delivery (COD) – পণ্য হাতে পাওয়ার পর পেমেন্ট করুন।\n<br>✔️ bKash, Nagad, Rocket – Mobile Banking Secure Payment।\n<br>✔️ Debit/Credit Cards (SSLCommerz) – Visa, MasterCard, American Express সহ সব ধরনের কার্ড গ্রহণযোগ্য।",
                'position' => 2,
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'question' => 'Delivery & Packaging Details',
                'answer' => "🚚 Delivery Time:\n<br>\n<br>Inside Dhaka: 1-3 দিন\n<br>Outside Dhaka: 2-5 দিন\n<br>\n<br>💵 Delivery Charge:\n<br>\n<br>Inside Dhaka: 65 BDT\n<br>Outside Dhaka: 110 BDT\n<br>\n<br>📦 Secure Packaging:\n<br>\n<br>Quality Check: প্রতিটি প্রোডাক্ট Inspection এর পর শিপ করা হয়।\n<br>Protective Packaging: Bubble Wrap & Cardboard Box ব্যবহার করা হয়।\n<br>Trusted Delivery Partners: Pathao & Steadfast এর মাধ্যমে নিরাপদ ডেলিভারি।",
                'position' => 3,
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'question' => 'Return, Refund & Fraud Alert!',
                'answer' => "🔄 Return & Refund Policy:\n<br>\n<br>Damaged বা Missing Products? 24 Hours এর মধ্যে WhatsApp (+8801870-391330) এ Unboxing Video সহ রিপোর্ট করুন।\n<br>Defective Product? Clear Photo/Video পাঠিয়ে রিপোর্ট করুন।\n<br>Wrong Product? ডেলিভারি ম্যান-এর সামনে চেক করুন।\n<br>⚠️ Once Order Confirm, Cancellation Possible না!\n<br>\n<br>🚫 Fraud Alert!\n<br>\n<br>HTBazar-এর Official Payment Number ছাড়া অন্য কোথাও Payment করবেন না!\n<br>📞 bKash Personal: 01870391330\n<br>📞 bKash Payment: 01977391330\n<br>📞 bKash, Nagad, Rocket Personal: 01741634111\n<br>✔️ আমরা সম্পূর্ণ অগ্রিম পেমেন্ট নেই না, ডেলিভারি চার্জ ছাড়া!\n<br>📢 Need Help? Contact Us!\n<br>📞 Hotline: +880 9639-279006\n<br>📩 Email: info@htbazar.com\n<br>💬 Facebook Messenger & WhatsApp\n<br>\n<br>🔗 বিস্তারিত জানতে ভিজিট করুন: www.htbazar.com\n<br>\n<br>HTBazar – আপনার বিশ্বস্ত অনলাইন শপিং পার্টনার!",
                'position' => 4,
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
