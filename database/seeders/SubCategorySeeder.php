<?php

namespace Database\Seeders;

use Faker\Factory as Faker;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use App\Models\Backend\Category;
use App\Models\Backend\SubCategory;

class SubCategorySeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create();

        // সব category নাও
        $categories = Category::all();

        foreach ($categories as $category) {
            for ($i = 0; $i < 5; $i++) {
                $title = $faker->words(2, true);

                SubCategory::create([
                    'title' => $title,
                    'slug' => Str::slug($title),
                    'category_id' => $category->id,
                    'position' => $faker->numberBetween(1, 100),
                    'status' => true, // চাইলে random দিতে পারো: $faker->boolean(80) ? 1 : 0

                    // SEO fields
                    'meta_title' => $faker->sentence,
                    'meta_tags' => implode(',', $faker->words(5)),
                    'seo_keywords' => implode(',', $faker->words(5)),
                    'meta_description' => $faker->paragraph,
                ]);
            }
        }
    }
}
