@if($reviewCategories->count() > 0)
<div class="card review-tab-2 shadow-sm border-0">
    <div class="card-header border-bottom border-secondary bg-transparent px-4 py-3">
        <ul class="nav nav-pills gap-3 gap-lg-4" id="pills-tab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#all-reviews" type="button" role="tab" onclick="showRating('all-rating')"> All reviews </button> </li>

            @foreach ($reviewCategories as $item)

            <li class="nav-item" role="presentation">
                <button class="nav-link category-tab" data-bs-toggle="pill" data-bs-target="#category-{{ $item->id }}" type="button" role="tab" onclick="showRating('category-rating-{{ $item->id }}')">
                    <img loading="lazy" src="{{ getImage($item->icon_image_id, 'image_one') }}" class="img-fluid" alt="">
                    {{ $item->title }}
                </button>
            </li>
            @endforeach

        </ul>
    </div>



    <div class="card-body px-4 py-3 d-flex justify-content-between align-items-center gap-3 flex-wrap">
        <div class="align-items-center rating" id="all-rating">
            <span><strong>

                    @if (roundDownToHalf($averageRating) == 0 )
                    {{ 'No reviews' }}
                    @elseif (roundDownToHalf($averageRating) == 1.0 || roundDownToHalf($averageRating) == 1.5)
                    {{ 'Very Bad' }}
                    @elseif (roundDownToHalf($averageRating) == 2.0 || roundDownToHalf($averageRating) == 2.5)
                    {{ 'Bad' }}
                    @elseif (roundDownToHalf($averageRating) == 3.0 || roundDownToHalf($averageRating) == 3.5)
                    {{ 'Average' }}
                    @elseif (roundDownToHalf($averageRating) == 4.0 || roundDownToHalf($averageRating) == 4.5)
                    {{ 'Good' }}
                    @elseif (roundDownToHalf($averageRating) == 5.0 || roundDownToHalf($averageRating) == 5.5)
                    {{ 'Excellent' }}
                    @endif

                    {{-- {{ 'Excellent' }} --}}
                </strong></span>
            <span><strong>
                    @include('components.frontend.reviews.rating-star', ['rating' => roundDownToHalf($averageRating)])

                </strong></span>
            <span class="rating-review"><strong>{{ $totalReviews }} {{ ___('label.reviews') }}</strong></span>
        </div>
        @foreach ($reviewCategories as $category)

        <div class="align-items-center rating d-none" id="category-rating-{{ $category->id }}">
            <span><strong>{{ $category->remarks }}</strong></span>
            <span><strong>

                    @if($category->rating)
                    @include('components.frontend.reviews.rating-star', ['rating' => $category->rating])
                    @endif
                </strong></span>
            <span class="rating-review"><strong>{{ @$category->reviews_count }} {{ ___('label.reviews') }}</strong></span>
            {{-- <span class="rating-review"><strong>{{ @$category->total_reviews }} {{ ___('label.reviews') }}</strong></span> --}}
        </div>
        @endforeach
        {{-- <a href="#" class="review-write btn-1 rounded">Write a review</a> --}}
    </div>

</div>

<div class="tab-content" id="pills-tabContent">
    <div class="tab-pane fade show active" id="all-reviews" role="tabpanel" aria-labelledby="pills-home-tab" tabindex="0">

        <div class="swiper swiper-margin px-3 pt-3 pb-3 position-relative people-reviews">
            <div class="swiper-wrapper">

                <!-- Slide 1 -->
                @forelse ($reviews as $item)

                <x-frontend.reviews.rating-card :item="$item" />

                @empty
                <div class="p-4">{{ ___('label.No reviews found for this category') }}</div>
                @endforelse

            </div>

            <!-- Pagination -->
            <div class="swiper-pagination d-lg-none mt-4"></div>

            <!-- Swiper Navigation Arrows -->
            <div class="swiper-nav d-flex justify-content-between align-items-center mt-3">
                <div class="swiper-button-prev shadow"></div>
                <div class="swiper-button-next shadow"></div>
            </div>

        </div>

    </div>


    {{-- Category-wise Tabs --}}
    @foreach ($reviewCategories as $category)
    <div class="tab-pane fade" id="category-{{ $category->id }}" role="tabpanel" aria-labelledby="pills-profile-tab" tabindex="0">
        <div class="swiper pt-3 px-3 pb-3 swiper-margin people-reviews">

            <div class="swiper-wrapper">

                @forelse ($category->reviews as $item)

                <x-frontend.reviews.rating-card :item="$item" />

                @empty
                <div class="p-4">{{ ___('label.No reviews found for this category') }}</div>
                @endforelse

            </div>

            <!-- Pagination -->
            <div class="swiper-pagination mt-4 d-lg-none"></div>

            <!-- Swiper Navigation Arrows -->
            <div class=" swiper-nav d-flex justify-content-between align-items-center mt-3">
                <div class="swiper-button-prev shadow-sm"></div>
                <div class="swiper-button-next shadow-sm"></div>
            </div>
        </div>
    </div>
    @endforeach

</div>

@endif

@push('scripts')
<script src="{{asset('/frontend/assets/js/slider.init.js')}}"></script>

<script>
    function showRating(targetId) {

        document.querySelectorAll('.rating').forEach(function(el) {
            el.classList.add('d-none');
        });

        const target = document.getElementById(targetId);
        if (target) {
            target.classList.remove('d-none');
        }
    }

</script>


@endpush
