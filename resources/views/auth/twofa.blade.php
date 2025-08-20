@extends('auth.master')

@section('title', ___('Two FA Verification') . ' | ' . settings('name'))


@section('main')
<div class="row no-gutters">
    <div class="col-xl-12">
        <div class="auth-form">

            <div class="text-center mb-3">
                <a href="{{ route('home') }}"> <img loading="lazy" src="{{ logo(settings('dark_logo')) }}" alt="" class="rounded" height="40"></a>
            </div>

            <h4 class="text-center mb-4"> Confirm Verification Code </h4>
            {{-- <p class="small mb-3">We have sent you a verification Code to your email/phone. Please confirm that code to verify your login. </p> --}}
            <span class="small">A verification code has been sent. Please check your SMS, WhatsApp, or email.</span>

            <form action="{{ route('login.verifyToken') }}" method="POST">
                @csrf

                <input type="hidden" name="user_id" value="{{ session('user_id',old('user_id')) }}">
                <input type="hidden" name="remember" value="{{ session('remember',old('remember')) }}">

                <div class="mb-3">
                    <label class="label-style-1 mb-2">{{ ___('label.verification_Code') }} </label>
                    <input type="text" name="token" id="token" class="form-control input-style-1" value="{{ old('token') }}" placeholder="Enter Verification Code" required autocomplete="off" autofocus>
                    @error('token') <span class="text-danger small"> {{ $message }} </span> @enderror
                    @if (session()->has('danger')) <span class="text-danger small">{{ session('danger') }}</span> @endif
                </div>

                <button type="submit" class="j-td-btn btn-sm w-100 d-block">{{ ___('label.Verify') }}</button>

            </form>

            <div class="text-center pt-3">
                <p>Didn't get code ? <a id="resendToken" href="{{ route('token.resend', ['event' => App\Enums\AppEvent::SEND_TWO_FA_TOKEN->value]) }}" class="text-primary" onclick="resendToken(event)">{{ ___('label.Resend Code') }}!</a></p>
            </div>

        </div>
    </div>
</div>
@endsection


@push('scripts')

<script>
    function resendToken(event) {
        event.preventDefault();
        const btn = event.target;
        const parentP = btn.closest('p');
        const originalHtml = parentP.innerHTML;

        parentP.innerHTML = `Sending ... <i class="fa fa-spinner fa-spin"></i>`;

        const userIdElement = document.querySelector('[name="user_id"]');
        const token = "{{ csrf_token() }}";

        $.ajax({
            type: "POST"
            , url: btn.href || btn.dataset.url
            , data: {
                _token: token
                , user_id: userIdElement.value
                , is_twofa: true
            }
            , dataType: "json"
            , success: function(response) {
                parentP.innerHTML = response.message;
                parentP.classList.add('text-success')
            }
            , error: function(jqXHR, textStatus, errorThrown) {
                parentP.innerHTML = 'Error occurred while resending token.';
                window.location.href = "{{ route('loginForm') }}";
            }
            , complete: function() {
                setTimeout(() => (parentP.innerHTML = originalHtml, parentP.classList.remove(
                    'text-success')), 5000);
            }
        });
    }

</script>
@endpush
