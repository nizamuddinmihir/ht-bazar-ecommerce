@if (count($counters) >0)

<div class="countdown-item text-center">
    <div class="countdown-item-box border-0">
        <div class="row g-4">
            @forelse($counters as $counter)
            <div class="col-6">
                <div @class(['countdown-item-inner rounded-3 px-2 border-0 shadow-sm',])>
                    <h3 class="counter-one">{{$counter->number}}</h3>
                    <h4>{{$counter->title}}</h4>
                </div>
            </div>

            @endforeach
        </div>
    </div>
</div>


{{-- <div class="about-countdown text-center mb-5">
    <div class="container">



        <div class="row align-items-center">
            <div class="col-lg-12" data-aos="fade-right" data-aos-delay="200">


            </div>


            <div class="col-lg-6" data-aos="fade-left" data-aos-delay="400">
                <div class="count-item-right text-start">
                    <h3>We will make your digital purchase convenient.</h3>
                    <p>
                        <p>-SUBSCRIPTIONS BD</p>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div> --}}

@endif
