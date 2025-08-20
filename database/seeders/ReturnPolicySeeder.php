<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Enums\Status;

class ReturnPolicySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('return_policies')->insert([
            [
                'description' => '🔄 Easy Returns – পণ্যটি আপনার প্রত্যাশা অনুযায়ী না হলে ৭ দিনের মধ্যে সহজে রিটার্ন করুন।',
                'status' => Status::ACTIVE->value,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'description' => '📅 Return Window – পণ্যটি পেয়ে ৭ দিনের মধ্যে রিটার্ন রিকোয়েস্ট করতে হবে।',
                'status' => Status::ACTIVE->value,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'description' => '🛡️ Condition of Product – পণ্য অবশ্যই unused এবং original packaging-এ থাকতে হবে।',
                'status' => Status::ACTIVE->value,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'description' => '💸 Refund Process – রিটার্ন অনুমোদনের পর ৫-৭ কার্যদিবসের মধ্যে রিফান্ড প্রক্রিয়া সম্পন্ন হবে।',
                'status' => Status::ACTIVE->value,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'description' => '🚚 Return Shipping – কিছু ক্ষেত্রে ফ্রি রিটার্ন শিপিং সুবিধা দেওয়া হবে।',
                'status' => Status::ACTIVE->value,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'description' => '📞 Customer Support – রিটার্ন বা এক্সচেঞ্জ সম্পর্কে যেকোনো প্রশ্নের জন্য আমাদের support টিম প্রস্তুত।',
                'status' => Status::ACTIVE->value,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
