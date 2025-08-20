@extends('frontend.master')

@section('title', ___('Token Verification') . ' | ' . settings('name'))

@section('maincontent')

<main id="maincontent">
    {{-- main section  --}}
    <section class="signin-page section-padding position-relative mb-20">
        <div class="container">
            <div class="form-style container rounded-4 overflow-hidden">
                <div class="sign-img d-none">
                    <img loading="lazy" class="w-100" src="{{ asset('frontend') }}/assets/img/signin.png" alt="...">
                </div>
                <div class="sign-content">
                    <div class="d-flex flex-column justify-content-center align-items-center gap-4">

                        <h3 class="font-600"> Confirm Verification Code </h3>
                        <span class="small">A verification code has been sent. Please check your SMS, WhatsApp, or email.</span>
                        {{-- <span class="small">We have sent you a verification Code to {{session('email')}}. Please confirm that code to verify your password reset request. </span> --}}

                        <form class="w-100 " action="{{ route('customer.password.verifyToken') }}" method="POST">
                            @csrf
                            <input type="hidden" name="user_id" value="{{session('user_id')}}">
                            <div class="mb-3">
                                <label class="label-style-1 mb-3">{{ ___('label.verification_Code') }} <span class="text-danger"> *</span></label>
                                <input type="text" name="token" id="token" class="form-control input-style-1 rounded-pill" value="{{ old('token') }}" placeholder="Enter Verification Code" required autocomplete="off" autofocus>
                                @error('token') <span class="text-danger small"> {{ $message }} </span> @enderror
                                @if(session()->has('danger')) <span class="text-danger small">{{ session('danger') }}</span> @endif
                            </div>

                            <input class="submit rounded-pill w-100 font-md mb-4" type="submit" value="Verify">
                        </form>
                        <div class="text-center mt-3">
                            <p>Didn't get code ? <a href="{{ route('token.resend', ['event' => App\Enums\AppEvent::PASSWORD_RESET->value]) }}" class="text-primary mb-2" onclick="resendToken(event)">Resend Code!</a></p>
                            <p>Know your password ? <a class="text-primary mt-2" href="{{ route('customerloginForm') }}">Sign in here</a></p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>
</main>
@endsection

@push('scripts')
{{-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script> --}}

<script>
    function resendToken(event) {
        event.preventDefault();
        const btn = event.target;
        const parentP = btn.closest('p');
        const originalHtml = parentP.innerHTML;

        parentP.innerHTML = `Sending ... <i class="fa fa-spinner fa-spin"></i>`;

        const uid = "{{ session('user_id') }}";
        const token = "{{ csrf_token() }}";

        $.ajax({
            type: "POST"
            , url: btn.href || btn.dataset.url
            , data: {
                _token: token
                , user_id: uid
            }
            , dataType: "json"
            , success: function(response) {
                parentP.innerHTML = response.message;
                parentP.classList.add('text-success')
            }
            , error: function(jqXHR, textStatus, errorThrown) {
                parentP.innerHTML = 'Error occurred while resending token.';
            }
            , complete: function() {
                setTimeout(() => (parentP.innerHTML = originalHtml, parentP.classList.remove('text-success')), 5000);
            }
        });
    }

</script>


@endpush
