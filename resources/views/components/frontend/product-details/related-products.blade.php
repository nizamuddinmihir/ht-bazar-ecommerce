<section class="best-selling-product section-padding">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="section-header text-start mb-40">
                    <div class="main-heading border-0">
                        <h4 class="border-0">Related Products</h4>
                    </div>
                </div>
            </div>
        </div>

        <!-- slider -->

        <div class="row">
            <div class="col-lg-12">
                <div class="product-selling-slider">
                    <div class="swiper premium-slider">
                        <div class="swiper-wrapper">

                            @foreach ($products as $product)
                            <x-frontend.product.card-three :product="$product" class="swiper-slide" />
                            @endforeach

                        </div>
                    </div>

                    <div class="slider-navigation">
                        <button type="button" class="swiper-button-next sell-prev"></button>
                        <button type="button" class="swiper-button-prev sell-next"></button>
                    </div>

                    <div class="swiper-pagination pr-sell-pagination"></div>
                </div>
            </div>
        </div>
</section>
