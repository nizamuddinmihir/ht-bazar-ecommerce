<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use Illuminate\Database\Seeder;
use Database\Seeders\RoleSeeder;
use Database\Seeders\UserSeeder;
use Database\Seeders\PermissionSeeder;
use Database\Seeders\SubCategorySeeder;
use Illuminate\Support\Facades\Artisan;
use Database\Seeders\ReturnPolicySeeder;
use Database\Seeders\SocialIconsTableSeeder;
use Database\Seeders\FrequentlyAskQuestionSeeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RouteListSeeder::class,
            CurrencySeeder::class,
            LanguageSeeder::class,
            FlagIconSeeder::class,

            SettingSeeder::class,
            PermissionSeeder::class,
            RoleSeeder::class,
            UserSeeder::class,

            FrequentlyAskQuestionSeeder::class,
            // BlogCategorySeeder::class,
            // BlogSeeder::class,

            // SliderSeeder::class,
            CategorySeeder::class,
            SubCategorySeeder::class,
            // ReviewsSeeder::class,

            ProductSeeder::class,

            ReturnPolicySeeder::class,
            WhyChooseUsSeeder::class,

            // CartSeeder::class,
            // SectionTableSeeder::class,
            SocialIconsTableSeeder::class,

            SlidingNoticeSeeder::class,
            // CounterSeeder::class,
            // HowItWorksSeeder::class
        ]);

        // $this->call(TodoSeeder::class);


        Artisan::call('optimize:clear');
    }
}
