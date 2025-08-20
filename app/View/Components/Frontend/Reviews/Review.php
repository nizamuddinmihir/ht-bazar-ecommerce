<?php

namespace App\View\Components\Frontend\Reviews;

use Closure;
use App\Enums\Status;
use Illuminate\View\Component;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Cache;
use App\Repositories\ReviewsCategory\ReviewsCategoryInterface;

class Review extends Component
{
    protected $categoryRepo;

    public function __construct(ReviewsCategoryInterface $categoryRepo)
    {
        $this->categoryRepo = $categoryRepo;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        $isReviewPage   = request()->routeIs('review');
        $categoryLimit  = $isReviewPage ? 40 : 15;
        $reviewLimit    = $isReviewPage ? 60 : 30;
        $cacheTtl       = now()->addMinutes(10);
        $page           = $isReviewPage ? 'review' : 'other';


        // Cache categories with pagination and ordering by position
        $reviewCategories   = Cache::remember("review_categories_page_{$page}_limit_{$categoryLimit}", $cacheTtl, fn() => $this->categoryRepo->all(paginate: $categoryLimit, orderBy: 'position', sortBy: 'asc'));

        // For each category, cache its active reviews (limited and ordered) 
        $reviewCategories->each(function ($category) use ($reviewLimit, $cacheTtl, $page) {
            $cacheKey   = "category_{$category->id}_reviews_limit_{$reviewLimit}_page_{$page}";

            $reviews    = Cache::remember($cacheKey, $cacheTtl, fn() => $category->reviews()->with('category')->where('status', Status::ACTIVE)->limit($reviewLimit)->orderBy('position')->orderBy('id','desc')->get());

            $category->setRelation('reviews', $reviews);    // Attach the loaded reviews collection to the category model

            $category->reviews_count = $category->total_reviews;    // Set the reviews count from manual input property (total_reviews)

            // $category->reviews_count ??= $category->reviews->count();    // Alternative fallback: count the loaded reviews collection if reviews_count not set for dynamic totals
        });

        $reviews        = $reviewCategories->flatMap(fn($category) => $category->reviews)->sortBy([['position', 'asc'], ['id', 'desc'],]);   // Combine all reviews from all categories into a single collection and sort by position then id

        $averageRating  = $reviewCategories->avg(fn($category) => (float) ($category->rating?->value ?? 0)) ?? 0.0; // Calculate the average rating across all categories, defaulting to 0.0 if none

        $totalReviews   = $reviewCategories->sum(fn($category) => $category->total_reviews);    // Sum total reviews across all categories, using the manual input property total_reviews

        // $totalReviews   = $reviewCategories->sum(fn($category) => $category->reviews_count ?? $category->reviews->count());  // Alternative fallback: sum reviews_count or loaded reviews count for dynamic totals

        return view('components.frontend.reviews.review', compact('reviewCategories', 'reviews', 'averageRating', 'totalReviews'));
    }
}
