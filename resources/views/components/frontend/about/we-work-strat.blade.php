    
@if (count($howWeWorks) >0)
    <section class="we-work section-padding pt-0">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="section-header text-center mb-50" data-aos="zoom-in">
                        <div class="sub-heading">
                            <span class="badge rounded-pill text-bg-secondary "> <i class=" badge-dot me-2"></i> 
                                {{ customSection(\Modules\Section\Enums\Type::HOW_WE_WORK, 'section_name') }}
                            </span>
                        </div>
                        <div class="main-heading border-0">
                            <h2 class="border-0">
                                {{ customSection(\Modules\Section\Enums\Type::HOW_WE_WORK, 'title') }}
                            </h2>
                        </div>

                        <div class="sub-title">
                            <p>
                                {{ customSection(\Modules\Section\Enums\Type::HOW_WE_WORK, 'short_description') }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row row-cols-xl-3 row-cols-lg-3 row-cols-md-2 row-cols-sm-2 row-cols-1 g-4">
                @forelse($howWeWorks as $howitwork)
                    <div class="col mb-lg-0 mb-4" data-aos="fade-up" data-aos-delay="200">
                        <div class="work-container d-flex gap-4 align-items-start">
                            <div class="work-number">
                                <h2>{{ $loop->iteration }}.</h2>
                            </div>

                            <div class="work-content">
                                <h4 class="mb-3">{{$howitwork->title}}</h4>
                                <p>{{$howitwork->description}}</p>

                                <button type="button" class=" text-start p-0 ">Read More</button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

@endif