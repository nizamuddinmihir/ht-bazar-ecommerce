<section class="about-images section-padding-top pb-4">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-6">
                <div class="about-img-content mb-4">
                    <h1 class="about-img-heading ">
                        {{ customSection(\Modules\Section\Enums\Type::ABOUT_US, 'title') }}
                    </h1>
                </div>

                <P>
                    {!! customSection(\Modules\Section\Enums\Type::ABOUT_US, 'description') !!}
                </P>
            </div>

            <div class="col-lg-6">
                <div class="about-images mb-4">
                    <img loading="lazy"  class="img-fluid rounded-3" src="{{ settingImage(customSection(\Modules\Section\Enums\Type::ABOUT_US, 'about_image')) }}" alt="Image">
                </div>

                <x-frontend.about.about-countdown />
                
            </div>
        </div>
    </div>
</section>
