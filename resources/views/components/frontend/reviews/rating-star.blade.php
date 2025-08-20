

                   

                    @if ($rating == App\Enums\ReviewRating::ONE_STAR)
                         <img loading="lazy"  src="{{ asset('backend/images/review/1.png') }}" class="rating-img" alt="">
                         @elseif ($rating == App\Enums\ReviewRating::ONE_HALF || $rating == App\Enums\ReviewRating::ONE_HALF->value)
                         <img loading="lazy"  src="{{ asset('backend/images/review/2.png') }}" class="rating-img" alt="">
                         @elseif ($rating == App\Enums\ReviewRating::TWO_STAR || $rating == App\Enums\ReviewRating::TWO_STAR->value)
                         <img loading="lazy"  src="{{ asset('backend/images/review/3.png') }}" class="rating-img" alt="">
                         @elseif ($rating == App\Enums\ReviewRating::TWO_HALF || $rating == App\Enums\ReviewRating::TWO_HALF->value)
                         <img loading="lazy"  src="{{ asset('backend/images/review/4.png') }}" class="rating-img" alt="">
                         @elseif ($rating == App\Enums\ReviewRating::THREE_STAR || $rating == App\Enums\ReviewRating::THREE_STAR->value)
                         <img loading="lazy"  src="{{ asset('backend/images/review/5.png') }}" class="rating-img" alt="">
                         @elseif ($rating == App\Enums\ReviewRating::THREE_HALF || $rating == App\Enums\ReviewRating::THREE_HALF->value)
                         <img loading="lazy"  src="{{ asset('backend/images/review/6.png') }}" class="rating-img" alt="">
                         @elseif ($rating == App\Enums\ReviewRating::FOUR_STAR || $rating == App\Enums\ReviewRating::FOUR_STAR->value)
                         <img loading="lazy"  src="{{ asset('backend/images/review/7.png') }}" class="rating-img" alt="">
                         @elseif ($rating == App\Enums\ReviewRating::FOUR_HALF || $rating == App\Enums\ReviewRating::FOUR_HALF->value)
                         <img loading="lazy"  src="{{ asset('backend/images/review/8.png') }}" class="rating-img" alt="">
                         @elseif ($rating == App\Enums\ReviewRating::FIVE_STAR || $rating == App\Enums\ReviewRating::FIVE_STAR->value)
                         <img loading="lazy"  src="{{ asset('backend/images/review/9.png') }}" class="rating-img" alt="">
                    @endif
