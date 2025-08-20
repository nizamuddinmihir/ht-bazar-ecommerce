<div class="col">
    <div class="dashboard-box-item rounded-3 d-flex align-items-center gap-3">
        {{-- <i class="ti-bag rounded-3"></i> --}}
        <i> <img loading="lazy" src="{{ $data['icon_image_url'] }}" alt="no image"> </i>
        <div>
            <h4>{{ $data['value'] }}</h4>
            <!-- <a href="#">{{ $data['title'] }}</a> -->
            <h5 class=" fw-normal">{{ $data['title'] }}</h5>
        </div>
    </div>
</div>
