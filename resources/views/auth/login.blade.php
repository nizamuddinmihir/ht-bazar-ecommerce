@extends('auth.master')
@section('title')
{{ ___('menus.admin_login') }}
@endsection

@section('main')
<div class="row no-gutters">
    <div class="col-xl-12">
        <div class="auth-form">

            <div class="text-center mb-3">
                <a href="{{ route('home') }}"> <img loading="lazy" src="{{ logo(settings('dark_logo')) }}" alt="" class="rounded" height="40"></a>
            </div>

            <h4 class="text-center mb-4">Sign in your account</h4>
            <form action="{{ route('login') }}" method="POST">
                @csrf

                <input type="hidden" name="admin_login" value="{{ true }}">

                <div class="form-group">
                    <label class="label-style-1 mb-2">{{ ___('label.Email') }} </label>
                    <input type="email" name="email" class="form-control input-style-1" value="{{ old('email') }}" placeholder="{{ ___('placeholder.enter_email') }}">
                    @error('email') <span class="text-danger small"> {{ $message }} </span> @enderror
                </div>

                <div class="form-group">
                    <div class="d-flex justify-content-between">
                        <label class="label-style-1 mb-2">{{ ___('label.Password') }} </label>
                        <a class="small" href="{{ route('password.forgotForm') }}">{{ ___('label.Forgot Password') }} ?</a>
                    </div>

                    <input type="password" name="password" class="form-control input-style-1" placeholder="{{ ___('placeholder.enter_password') }}">
                    @error('password') <span class="text-danger small"> {{ $message }} </span> @enderror
                </div>

                <div class="form-check mb-3">
                    <input type="checkbox" name="remember" id="remember" value="{{ true }}" @checked(old('remember', true))>
                    <label for="remember" class=""> {{ ___('label.Remember Me') }} </label>
                </div>

                @if (settings('recaptcha_status') == App\Enums\Status::ACTIVE->value)
                <div class="mb-2">
                    <div class="g-recaptcha" data-sitekey="{{ settings('recaptcha_site_key') }}"></div>
                    @error('g-recaptcha-response') <small class="text-danger pt-2">{{ $message }}</small> @enderror
                </div>
                @endif

                <button type="submit" class="j-td-btn btn-sm w-100 d-block">{{ ___('label.signin') }}</button>

            </form>

            <div class="new-account mt-3">
                {{-- <p>Don't have an account? <a class="text-primary" href="{{route('registerForm')}}">{{ ___('label.Sign up') }}</a></p> --}}
            </div>

        </div>
    </div>
</div>
@endsection

@pushIf(settings('recaptcha_status') == App\Enums\Status::ACTIVE->value, 'scripts')
<script src="https://www.google.com/recaptcha/api.js" async defer></script>
@endPushIf