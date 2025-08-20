@extends('frontend.master')

@section('title', ___('menus.Contact Us') . ' | ' . settings('name'))

@section('maincontent')

<main id="maincontent">

    <x-frontend.page-banner title="Contact Us" :iamgeUrl="asset('frontend/assets/img/beadcrumbBanner2.png')" />


    <div class="contact-section section-padding">
        <div class="container">

            <div class="row">
                <div class="col-lg-12">
                    <div class="section-header text-center mb-50">
                        <div class="sub-heading">
                            <span class="badge rounded-pill text-bg-secondary "> <i class=" badge-dot me-2"></i> Contact Us</span>
                        </div>
                        <div class="main-heading border-0">
                            <h2 class="border-0">Let Us Help You</h2>
                        </div>
                        <div class="sub-title">
                            <p class="text-warning">For support, existing customers are kindly requested to contact us via WhatsApp instead of this form.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="contact-form-container ">
                <div class="row g-4">
                    <div class="col-md-4">
                        <div class="row g-4">
                            <div class="col-12">
                                <div class="contact-container d-flex  align-items-start gap-3 rounded-3">
                                    <div class="icon">
                                        <span class="fa-solid fa-location-dot rounded-circle"></span>
                                    </div>
                                    <div>
                                        <h4 class="mb-3">Address</h4>
                                        <p>{{ settings('address') }}</p>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="contact-container d-flex  align-items-start gap-3 rounded-3">
                                    <div class="icon">
                                        <span class="fa-regular fa-envelope-open rounded-circle"></span>
                                    </div>
                                    <div>
                                        <h4 class="mb-3">Email Address</h4>
                                        <p>{{ settings('email') }}</p>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="contact-container d-flex  align-items-start gap-3 rounded-3">
                                    <div class="icon">
                                        <span class="fa-solid fa-phone-volume rounded-circle"></span>
                                    </div>
                                    <div>
                                        <h4 class="mb-3">Phone Number</h4>
                                        <p>{{ settings('phone') }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="col-md-8">
                        <form action="{{ route('customerInquiry.store') }}" class="checkout-form-container contact-form rounded-3 overflow-hidden" onsubmit="submitForm(event)">
                            @csrf

                            <div class="form-container-left">
                                <h4 class="mb-4 billing-details">Get In Touch</h4>
                                <div class="row g-3">
                                    <div class="col-md-6 mb-2">
                                        <label for="first_name" class="form-label">First Name</label>
                                        <input type="text" name="first_name" id="first_name" class="form-control " placeholder="Enter your first name">
                                        <small class="text-danger d-none mt-2" data-error-for="first_name"></small>
                                    </div>

                                    <div class="col-md-6 mb-2">
                                        <label for="last_name" class="form-label">Last Name</label>
                                        <input type="text" name="last_name" id="last_name" class="form-control " placeholder="Enter your last name">
                                        <small class="text-danger d-none mt-2" data-error-for="last_name"></small>
                                    </div>

                                    <div class="col-md-6 mb-2">
                                        <label for="email" class="form-label">Email Address</label>
                                        <input type="email" name="email" id="email" class="form-control " placeholder="Enter your email">
                                        <small class="text-danger d-none mt-2" data-error-for="email"></small>
                                    </div>

                                    <div class="col-md-6 mb-2">
                                        <label for="phone_number" class="form-label">Whatsapp Number</label>
                                        <input type="text" name="phone_number" id="phone_number" class="form-control " placeholder="Enter your phone/whatsapp number">
                                        <small class="text-danger d-none mt-2" data-error-for="phone_number"></small>
                                    </div>

                                    <div class="col-12 mb-2">
                                        <label for="message" class="form-label">Enter Message</label>
                                        <textarea name="message" id="message" class="form-control h-auto " rows="6" cols="5" placeholder="Write your message here"></textarea>
                                        <small class="text-danger d-none mt-2" data-error-for="message"></small>
                                    </div>


                                    <div class="col-12">
                                        <button type="submit" class="btn btn-primary contact-btn rounded-pill" data-loading-text="Sending...">Send Message</button>
                                    </div>

                                </div>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

</main>

@endsection


@push('scripts')
<script src="{{asset('backend/js/custom/submit_form.js')}}"></script>
@endpush
