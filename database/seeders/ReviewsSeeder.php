<?php

namespace Database\Seeders;

use App\Models\User;
use App\Enums\ReviewRating;
use Illuminate\Support\Arr;
use App\Models\Backend\Reviews;
use Illuminate\Database\Seeder;
use App\Models\Backend\ReviewsCategory;
use App\Repositories\Upload\UploadInterface;

class ReviewsSeeder extends Seeder
{
    private UploadInterface $uploadRepo;

    public function __construct(UploadInterface $uploadRepo)
    {
        $this->uploadRepo = $uploadRepo;
    }

    public function run(): void
    {
        $categoryIds    = ReviewsCategory::pluck('id');
        $userIds        = User::where('status', true)->pluck('id');
        $ratings        = ReviewRating::cases();

        $fixedReviews = 5;

        for ($i = 0; $i < 30; $i++) {
            $ratingEnum = Arr::random($ratings);

            $title      = $this->generateTitle($ratingEnum);
            $remarks    = $this->generateRemarks($ratingEnum);

            // For first 5 fixed reviews, use fixed 3-line review text
            Reviews::create([
                'title'        => $title,
                'position'     => $i + 1,
                'status'       => $i < 35,
                'file_id'      => $this->uploadRepo->uploadByPath("backend/images/review/review-" . rand(1, 4) . ".png"),
                'category_id'  => $categoryIds->random(),
                'user'      => 'test user',
                'rating'       => $ratingEnum->value,
                'remarks'      => $remarks,
                'review'       => 'Amazing service. Highly satisfied. Will recommend. Amazing service. Highly satisfied.',
                'date'         => fake()->dateTimeBetween('-1 year', 'now')->format('Y-m-d'),
            ]);
        }
    }

    private function generateTitle(ReviewRating $ratingEnum): string
    {
        return match ($ratingEnum) {
            ReviewRating::FIVE_STAR,
            ReviewRating::FOUR_HALF       => 'Outstanding Experience',
            ReviewRating::FOUR_STAR,
            ReviewRating::THREE_HALF      => 'Great Quality',
            ReviewRating::THREE_STAR,
            ReviewRating::TWO_HALF        => 'Satisfactory Performance',
            ReviewRating::TWO_STAR,
            ReviewRating::ONE_HALF        => 'Needs Improvement',
            ReviewRating::ONE_STAR,       => 'Disappointing Experience',     
        };
    }

    private function generateRemarks(ReviewRating $ratingEnum): string
    {
        $base = match ($ratingEnum) {
            ReviewRating::FIVE_STAR,
            ReviewRating::FOUR_HALF       => 'Excellent',
            ReviewRating::FOUR_STAR,
            ReviewRating::THREE_HALF      => 'Very Good',
            ReviewRating::THREE_STAR,
            ReviewRating::TWO_HALF        => 'Average',
            ReviewRating::TWO_STAR,
            ReviewRating::ONE_HALF        => 'Below Average',
            ReviewRating::ONE_STAR,       => 'Poor',
        };

        return $base . ' — ' . $ratingEnum->label();
    }


}
