<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Faker\Factory as Faker;
use App\Models\Backend\Category;
use App\Repositories\Upload\UploadInterface;

class CategorySeeder extends Seeder
{
    private $uploadRepo;

    public function __construct(UploadInterface $uploadRepo)
    {
        $this->uploadRepo = $uploadRepo;
    }

    public function run()
    {
        $faker = Faker::create();

        $i = 1;

        foreach ($this->categories() as $title => $icon) {
            // upload different image for each category
            $imagePath = "backend/images/category/category-{$i}.jpg";
            $imageId   = $this->uploadRepo->uploadByPath($imagePath);

            Category::create([
                'title' => $title,
                'slug' => Str::slug($title),
                'icon' => $icon,
                'image_id' => $imageId,
                'position' => $i,
                'status' => true,

                'meta_title' => $faker->sentence(),
                'meta_tags' => implode(',', $faker->words(4)),
                'seo_keywords' => implode(',', $faker->words(4)),
                'meta_description' => $faker->sentence(),

                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $i++;
        }
    }

    private function categories(): array
    {
        return [
            'Trending'           => 'bi bi-graph-up-arrow',
            'Gadget'             => 'bi bi-headphones',
            'Books'              => 'bi bi-book',
            'Fashion'            => 'bi bi-person-lines-fill',
            'Mom & Baby'         => 'bi bi-person-bounding-box',
            'Home & Kitchen'     => 'bi bi-cup-straw',
            'Health & Beauty'    => 'bi bi-bag-plus',
            'Organic'            => 'bi bi-flower2',
            'Accessories'        => 'bi bi-gear',
            'Sunglass'           => 'bi bi-eyeglasses',
            'Bag'                => 'bi bi-briefcase',
            'Home & Lifestyle'   => 'bi bi-tools',
        ];
    }
}
