<?php

namespace Database\Seeders;

use Faker\Factory as Faker;
use Illuminate\Support\Str;
use App\Models\Backend\Product;
use Illuminate\Database\Seeder;
use App\Models\Backend\Category;
use Illuminate\Support\Facades\Storage;

class ProductSeeder extends Seeder
{
    public function run()
    {
        $faker = Faker::create();

        $categories = Category::with('subCategories')->get();

        // All image paths from product-1.jpg to product-25.jpg
        $allImages = [];
        for ($i = 1; $i <= 25; $i++) {
            $allImages[] = "backend/images/product/product-{$i}.jpg";
        }

        for ($i = 1; $i <= 50; $i++) {
            $category = $categories->random();

            $sellingPrice = $faker->numberBetween(100, 1000);
            $discountPrice = $faker->numberBetween(50, $sellingPrice - 1);

            // Pick 4 random images (1 main + 3 gallery)
            $picked = collect($allImages)->random(4)->values();

            $galleryPaths = [];

            foreach ($picked as $key => $imagePath) {
                // Copy images from "backend/images/product" to storage/app/public/products
                $filename = basename($imagePath);
                $storagePath = 'products/' . $faker->unique()->numerify('image###_') . $filename;
                Storage::disk('public')->put($storagePath, file_get_contents(public_path($imagePath)));

                if ($key === 0) {
                    $mainImage = $storagePath; // Main image
                } else {
                    $galleryPaths[] = $storagePath; // Gallery images
                }
            }

            // Create product
            $product = Product::create([
                'name' => $productName = $faker->words(3, true),
                'permalink' => Str::slug($productName),
                'image' => $mainImage,
                'gallery' => $galleryPaths,
                'category_id' => $category->id,
                'sub_category_id' => $category->subCategories->isNotEmpty()
                    ? $category->subCategories->random()->id
                    : null,
                'quantity' => $faker->numberBetween(50, 300),
                'description' => $faker->paragraph(),
                'selling_price' => $sellingPrice,
                'discount_price' => $discountPrice,
                'position' => $faker->numberBetween(1, 100),
                'status' => $faker->boolean(50) ? 1 : 0,
                'meta_title' => $faker->sentence(),
                'meta_tags' => implode(',', $faker->words(5)),
                'seo_keywords' => implode(',', $faker->words(6)),
                'meta_description' => $faker->sentence(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
