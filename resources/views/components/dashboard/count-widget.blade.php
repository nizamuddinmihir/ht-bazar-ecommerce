<div class="j-data-box" data-bg-color="{{ $data['bg_color'] ?? '' }}"> 
    <div class="j-box-left">
        <div class="j-box-icon flex-row">
            <i> <img loading="lazy" src="{{ $data['icon_image_url'] }}" alt="" class="w-100"> </i>
            <div class="j-box-txt">
                <h6 class="heading-6 mb-3 text-truncate">{{ $data['title'] }}</h6>
                <span>{{ $data['value'] }}</span>
            </div>
        </div>
    </div>
    @isset($data['wave_image_url'])
    <div class="j-box-right">
        <img loading="lazy" src="{{  $data['wave_image_url'] }}" alt="no image">
    </div>
    @endisset
</div>
