<!-- We Work secttion Start -->


<div class="row" id="reviews">
    <div class="col-lg-12">

        <div class="section-header text-center mb-50" data-aos="zoom-in">
            <div class="sub-heading">
                <span class="badge rounded-pill text-bg-secondary "> <i class=" badge-dot me-2"></i>
                    {{ customSection(\Modules\Section\Enums\Type::REVIEWS, 'section_name') }}
                </span>
            </div>
            <div class="main-heading border-0">
                <h2 class="border-0">{{ customSection(\Modules\Section\Enums\Type::REVIEWS, 'title') }}</h2>
            </div>

            <div class="sub-title">
                <p>{{ customSection(\Modules\Section\Enums\Type::REVIEWS, 'short_description') }}</p>
            </div>
        </div>
    </div>
</div>


{{-- <div class="row">
    <div class="col-lg-12">
        <div class="filter-menu text-center mb-40" data-aos="fade-up" data-aos-delay="300">
            <ul class="filter-list d-inline-flex align-items-center justify-content-center gap-3 flex-wrap rounded-pill">

                <li><a href="{{ route('review') }}#reviews" @class(['btn btn-primary rounded-pill', 'active'=> !request('category_id')]) >All</a></li>

                @foreach ($reviewCategories as $category)

                    @if ($category->reviews()->where('status', \App\Enums\Status::ACTIVE)->count() > 0)
                    
                        <li><a href="{{ route('review',['category_id' => $category->id]) }}#reviews" @class(['btn btn-primary rounded-pill', 'active'=> request('category_id') == $category->id])>{{ $category->title }}</a></li>

                    @endif

                @endforeach

            </ul>
        </div>
    </div>
</div> --}}

<x-frontend.reviews.review />