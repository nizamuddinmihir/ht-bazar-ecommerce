<?php

namespace App\View\Components\Frontend\Reviews;

use Closure;
use App\Enums\Status;
use Illuminate\View\Component;
use Illuminate\Contracts\View\View;
use App\Repositories\ReviewsCategory\ReviewsCategoryInterface;
use Illuminate\Support\Facades\Cache;

class Reviewpage extends Component
{
    /**
     * Create a new component instance.
     */
    protected $repo;

    public function __construct(ReviewsCategoryInterface $repo)
    {
        $this->repo = $repo;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        $reviewCategories = Cache::remember("review_categories", now()->addMinutes(10), fn() => $this->repo->all(orderBy: 'position', sortBy: 'asc'));

        // dd($reviewCategories);

        return view('components.frontend.reviews.reviewpage', compact('reviewCategories'));
    }
}
