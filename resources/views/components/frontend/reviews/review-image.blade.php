<div class="row row-cols-lg-3 row-cols-md-2 row-cols-sm-2 row-cols-1 g-4 mb-50 justify-content-center">

    @forelse($reviews as $review)
    <div class="col">
        <div class="review-thumb rounded-3">
            <img loading="lazy"  src="{{ getImage($review->image,'image_one') }}" alt="user" class="img-fluid rounded-3">
        </div>
    </div>
    @empty
        <div class="col">
            <x-no-data-found message="No Reviews Available"/>
        </div>
    @endforelse

</div>

<!-- pagination -->
@if(count($reviews))
<x-frontend.pagination :paginator="$reviews" />
@endif
