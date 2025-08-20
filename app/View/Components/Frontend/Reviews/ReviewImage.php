<?php

namespace App\View\Components\Frontend\Reviews;

use Closure;
use App\Enums\Status;
use Illuminate\View\Component;
use Illuminate\Contracts\View\View;
use App\Repositories\Reviews\ReviewsInterface;

class ReviewImage extends Component
{
    /**
    * Create a new component instance.
    */
    protected $repo;

    public function __construct(ReviewsInterface $repo)
    {
        $this->repo = $repo;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        $paginate   =  (ceil(settings('paginate_value') / 3) * 3);

        $reviews = $this->repo->all(paginate: $paginate, status: Status::ACTIVE->value, orderBy: 'position', sortBy: 'desc');

        return view('components.frontend.reviews.review-image', compact('reviews'));
    }
}
