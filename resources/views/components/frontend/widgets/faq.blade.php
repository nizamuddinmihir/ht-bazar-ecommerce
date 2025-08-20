@php
$data = (object) $widget->data;
$settings = (object) $widget->settings;

$dataSettings = [
'pt' => $settings->padding_top ?? 0,
'pb' => $settings->padding_bottom ?? 0,
'bg' => $settings->background ?? null,
'bg_color' => $settings->bg_color ?? null,
'bg_image' => getImage($settings->bg_image ?? null),
];
@endphp

<section class="faq-section position-relative" data-settings='@json($dataSettings)'>
    <div class="{{ $settings->container ?? '' }}">
        <div class="row">
            <div class="col-lg-12">
                <div class="section-header text-center mb-lg-5 mb-4" data-aos="zoom-out-down">
                    <div class="sub-heading">
                        <span class="badge rounded-pill text-bg-secondary"> <i class=" badge-dot me-2"></i> {{ $widget->title }} </span>
                    </div>
                    <div class="main-heading border-0">
                        <h2 class="border-0">{{ $data->heading }}</h2>
                    </div>

                    <div class="sub-title">
                        <p>{{ $data->description }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="row row-cols-lg-2 row-cols-1 g-0">

            @if (count($most_faqs) >0 )
            <div class="col mb-4 mb-lg-0">
                <div class="faq-container" data-aos="fade-right" data-aos-delay="400">
                    <div class="faq-item faq-item-left border-end h-auto ">
                        <div class="faq-heading">
                            <h4>Most Frequently Searched Term</h4>
                        </div>
                        @forelse($most_faqs as $key => $faq)
                        <div class="accordion" id="accordionExample-{{$faq->id}}">
                            <div class="accordion-item">

                                <h2 class="accordion-header">
                                    <button class="accordion-button {{$key==0? '': 'collapsed'}}" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne-{{$faq->id}}" aria-expanded="{{$key==0? 'true': 'false'}}" aria-controls="collapseOne">
                                        {{$faq->title}}?
                                    </button>
                                </h2>
                                <div id="collapseOne-{{$faq->id}}" class="accordion-collapse collapse {{$key==0? 'show': 'hide'}}" data-bs-parent="#accordionExample-{{$faq->id}}">
                                    <div class="accordion-body">
                                        <p>{{$faq->description}}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif

            @if (count($best_faqs) >0 )
            <div class="col">
                <div class="faq-container" data-aos="zoom-in" data-aos-delay="600">
                    <div class="faq-item faq-item-right">
                        <div class="faq-heading">
                            <h4>Why Subscription BD Best For You</h4>
                        </div>
                        @forelse($best_faqs as $key=>$faq)
                        <div class="accordion" id="accordionExample-{{$faq->id}}">
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button {{$key==0? '': 'collapsed'}}" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFive-{{$faq->id}}" aria-expanded="{{$key==0? 'true': 'false'}}" aria-controls="collapseFive">
                                        {{$faq->title}}?
                                    </button>
                                </h2>
                                <div id="collapseFive-{{$faq->id}}" class="accordion-collapse collapse {{$key==0? 'show': 'hide'}}" data-bs-parent="#accordionExample-{{$faq->id}}">
                                    <div class="accordion-body">
                                        <p>{{$faq->description}}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif

        </div>
    </div>
</section>
