@extends('frontend.master')

@section('title', ___('Sign Up') . ' | ' . settings('name'))

@section('maincontent')

<main id="maincontent">

    {{-- main section  --}}
    <section class="section-padding position-relative mb-20">
        <div class="container">
            <div class="form-style container  rounded-3">
                <div class="sign-img d-none d-lg-block">
                    {{-- <img loading="lazy" class="w-100" src="{{asset('frontend')}}/assets/img/signin.png" alt="..." /> --}}
                </div>
                <div class="sign-content">
                    <div class="d-flex flex-column justify-content-center align-items-center gap-4">

                        <h3 class="font-600">Create account to {{ settings('name') }}</h3>

                        <form action="{{route('signup')}}" method="post" class="w-100">
                            @csrf

                            <div class="mb-3">
                                <label class="label-style-1 mb-1">{{ ___('label.Name') }} <span class="text-danger"> *</span></label>
                                <input type="text" name="name" class="form-control input-style-1  " value="{{ old('name') }}" placeholder="{{ ___('placeholder.enter_name')}}">
                                @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>

                            <div class="mb-3">
                                <label class="label-style-1 mb-1">{{ ___('label.Email') }} <span class="text-danger"> *</span></label>
                                <input type="email" class="form-control input-style-1 " name="email" value="{{ old('email') }}" placeholder="{{ ___('placeholder.enter_email')}}">
                                @error('email') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>

                            <div class="mb-3">
                                <label class="label-style-1 mb-1" for="phone-international">{{ ___('label.Phone') }}(Whatsapp Number) <span class="text-danger"> *</span></label>
                                <input type="tel" class="form-control input-style-1 " name="phone" id="phone-international" value="{{ old('phone') }}" placeholder="{{ ___('placeholder.enter_whatsapp_number')}}">
                                <input type="hidden" name="country_code" id="country-code" value="{{ old('country_code') }}">
                                @error('phone') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>

                            <div class="mb-3 input-password">
                                <label class="label-style-1 mb-1" for="password">{{ ___('label.password') }} <span class="text-danger"> *</span></label>

                                <div class="password-container position-relative">
                                    <input type="password" name="password" class="form-control input-style-1  password-input" value="{{ old('password') }}" placeholder="{{ ___('placeholder.enter_password')}}">
                                    <span class="password-toggle-icon position-absolute end-0 top-50 me-1 translate-middle c-pointer" onclick="togglePassword(this)"><i class="fa-regular fa-eye"></i></span>
                                </div>
                                @error('password') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>

                            <div class="mb-3 input-password">
                                <label class="label-style-1 mb-1" for="confirm_password">{{ ___('label.confirm_password') }} <span class="text-danger"> *</span></label>
                                <div class="password-container position-relative">
                                    <input type="password" name="confirm_password" class="form-control input-style-1  password-input" value="{{ old('confirm_password') }}" placeholder="{{ ___('placeholder.enter_confirm_password')}}">
                                    <span class="password-toggle-icon position-absolute end-0 top-50 me-1 translate-middle c-pointer" onclick="togglePassword(this)"><i class="fa-regular fa-eye"></i></span>
                                </div>
                                @error('confirm_password') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>

                            @if (settings('recaptcha_status') == App\Enums\Status::ACTIVE->value)
                            <div class="mb-2">
                                <div class="g-recaptcha" data-sitekey="{{ settings('recaptcha_site_key') }}"></div>
                                @error('g-recaptcha-response') <small class="text-danger pt-2">{{ $message }}</small> @enderror
                            </div>
                            @endif

                            <input class="submit rounded-pill w-100 font-md mb-2" type="submit" value="{{ ___('label.signup') }}" />
                        </form>
                        <p class="form-end"> Already Have An Account? <a class="text-decoration-none font-md" href="{{route('customerloginForm')}}">Login </a> </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

</main>

@endsection


@push('scripts')

<script src="{{asset('frontend/assets/js/password-toggle.js')}}"></script>

@endpush

@pushIf(settings('recaptcha_status') == App\Enums\Status::ACTIVE->value, 'scripts')
<script src="https://www.google.com/recaptcha/api.js" async defer></script>
@endPushIf
