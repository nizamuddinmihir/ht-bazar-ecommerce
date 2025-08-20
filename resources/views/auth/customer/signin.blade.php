@extends('frontend.master')

@section('title', ___('Sign In') . ' | ' . settings('name'))

@section('mainContent')



    <section class="signin-page section-padding position-relative mb-20">
        <div class="container">
            <div class="form-style container rounded-3 overflow-hidden col-md-5 p- mx-auto">
                <div class="sign-img d-none">
                    <img loading="lazy" class="w-100" src="{{ asset('frontend/assets/img/signin.png') }}" alt="...">
                </div>
                <div class="sign-content">
                    <div class="d-flex flex-column justify-content-center align-items-center gap-4">

                        <h3 class="font-600">Login to your account</h3>
                        
                        <a class="google-signup  d-none" href="#"> <img loading="lazy" src="{{ asset('frontend/assets/img/google-icon.png') }}" alt=""> Sign in with Google </a>

                        <div class="d-flex justify-content-between align-items-center w-100 d-none">
                            <div class="or-sign-email"></div>
                            <p class="mb-0">Or sign in with email</p>
                            <div class="or-sign-email"></div>
                        </div>

                        <form class="w-100" action="{{ route('login') }}" method="POST">
                            @csrf

                            <div class="mb-3">
                                <label class="label-style-1 mb-2">{{ ___('label.Email') }} </label>
                                <input type="email" name="email" class="form-control input-style-1" value="{{ old('email') }}" placeholder="{{ ___('placeholder.enter_email') }}">
                                @error('email') <span class="text-danger small"> {{ $message }} </span> @enderror
                            </div>

                            <div class="mb-3 input-password">
                                <label class="label-style-1 mb-1" for="password">{{ ___('label.password') }} <span class="text-danger"> *</span></label>
                                <div class="password-container position-relative">
                                    <input type="password" name="password" class="form-control input-style-1 password-input" placeholder="{{ ___('placeholder.enter_password') }}">
                                    <span class="password-toggle-icon position-absolute end-0 top-50 translate-middle c-pointer me-1" onclick="togglePassword(this)"><i class="fa-regular fa-eye"></i></span>
                                </div>
                                @error('password') <span class="text-danger small"> {{ $message }} </span> @enderror
                            </div>

                            <div class="mb-3 d-flex justify-content-between">
                                <label class="checkbox" for="remember">
                                    <input type="checkbox" checked="checked" name="remember" value="{{true}}" id="remember">
                                    <span class="checkmark"></span> Remember me
                                </label>
                                <span class="psw"><a class="text-decoration-none  fn-14" href="{{ route('customer.password.forgotForm') }}">Forgot password?</a></span>
                            </div>
                            
                            @if (settings('recaptcha_status') == App\Enums\Status::ACTIVE->value)
                            <div class="mb-2">
                                <div class="g-recaptcha" data-sitekey="{{ settings('recaptcha_site_key') }}"></div>
                                @error('g-recaptcha-response') <small class="text-danger pt-2">{{ $message }}</small> @enderror
                            </div>
                            @endif

                            <input class="rounded-pill w-100 animated-btn" type="submit" value="Login">
                        </form>
                        <p class="form-end">Don’t have an account? <a class="text-decoration-none font-md" href="{{ route('signup') }}">Sign up</a></p>
                    </div>
                </div>

            </div>
        </div>
    </section>









@endsection

@push('scripts')

<script src="{{asset('frontend/assets/js/password-toggle.js')}}"></script>

@endpush


@pushIf(settings('recaptcha_status') == App\Enums\Status::ACTIVE->value, 'scripts')
<script src="https://www.google.com/recaptcha/api.js" async defer></script>
@endPushIf

@push('scripts')

<script src="{{asset('frontend/assets/js/password-toggle.js')}}"></script>

@endpush