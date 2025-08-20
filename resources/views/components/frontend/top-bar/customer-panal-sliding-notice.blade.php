
@if (count($slidingNotice) >0  )

    <div class="main-header mb-3">
        <div class="header-top rounded d-lg-block">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="dashboard-slider align-items-center">
                            <div class="swiper-wrapper justify-content-start">

                                @foreach($slidingNotice as $sliding_notice)

                                    <div class="swiper-slide" >
                                        <a href="{{ $sliding_notice->link }}" target="_blank">
                                            {{ $sliding_notice->title }} <i class="fas fa-arrow-right ms-1"></i>
                                        </a>
                                    </div>
                                    
                                @endforeach

                            </div>  
                        </div>  
                    </div>
                </div>
            </div>
        </div>
    </div>

@endif
