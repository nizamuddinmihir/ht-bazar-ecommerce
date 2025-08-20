
@props(['item', 'category' => null])

 <div class="swiper-slide">
     <div class=" review-card rounded shadow-sm">
          <div class=" d-flex align-items-center gap-2 justify-content-between mb-3">

               @if($item->rating)
               <div class="trusted-rating d-flex gap-2 align-items-center">

                    @include('components.frontend.reviews.rating-star', ['rating' => $item->rating])


               </div>
               @endif

               <span class="review-date">{{ \Carbon\Carbon::parse($item->date)->diffForHumans() }}</span>
          </div>
          <a href="{{$item->link}}" target="_blank"><h6 class="heading2 mb-3">{{ $item->title }}</h6></a>
          <a href="{{$item->link}}" target="_blank"><p class="mb-3">{{ $item->review }}</p></a>
          <div class=" d-flex align-items-center gap-2 justify-content-between">
               <a href="#" class="rv-btn">{{ @$item->user }}</a>
               <img loading="lazy" src="{{ getImage($item->category->icon_image_id, 'image_one') }}" class="img-fluid img-thumbnail" alt="" width="30" height="30"> 
          </div>
     </div>
</div>