<section class="shop-grid-banner">
    <div class="shop-grid-banner-container d-flex align-items-center">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">

                    <div class="shop-grid-banner-item py-4">
                        <h2 class="d-flex align-items-center gap-3 justify-content-start mb-4"><i class="fa-solid fa-arrow-left-long d-none"></i> <span>{{ $title }}</span></h2>

                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb justify-content-start m-0">
                                <li class="breadcrumb-item"><a href="{{route('home')}}">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">{{ $title }}</li>
                            </ol>
                        </nav>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="banner-thumb text-center text-md-end">
                        <img loading="lazy" class="img-fluid" src="{{ $iamgeUrl }}" alt="Banner">
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
