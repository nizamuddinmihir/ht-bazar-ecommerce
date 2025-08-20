
@if (count($slidingNotice) >0  )

    <div class="header-top">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8 col-md-6">
                    <div class="swiper-container" >
                        
                        <div class="swiper-wrapper justify-content-start">

                            @foreach($slidingNotice as $sliding_notice)

                                <div class="swiper-slide"> 
                                    <a href="{{ $sliding_notice->link }}" target="_blank">
                                        {{ $sliding_notice->title }} <i class="fas fa-arrow-right ms-1"></i>
                                    </a>
                                </div>
                                
                            @endforeach

                        </div>

                    </div>  
                </div>

                <div class="col-lg-4 col-md-6"></div>

            </div>
        </div>
    </div>

@endif


    