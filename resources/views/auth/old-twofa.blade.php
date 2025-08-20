@extends('frontend.master')

@section('title', ___('Two FA Verification') . ' | ' . settings('name'))

@section('maincontent')
<main id="maincontent">

    {{-- main section  --}}
    <section class="signin-page section-padding position-relative mb-20">
        <div class="container">
            <div class="form-style container rounded-4 overflow-hidden">
                <div class="sign-content">
                    <div class="d-flex flex-column justify-content-center align-items-center gap-4">

                        <h3 class="font-600"> Confirm Verification Code </h3>
                        <span class="small">We have sent you a verification Code to {{session('email')}}. Please confirm that code to verify your login. </span>

                        <form class="w-100" action="{{ route('login.verifyToken') }}" method="POST">
                            @csrf

                            <input type="hidden" name="user_id" value="{{ session('user_id',old('user_id')) }}">
                            <input type="hidden" name="remember" value="{{ session('remember',old('remember')) }}">

                            <div class="mb-3">
                                <label class="label-style-1 mb-3">{{ ___('label.verification_Code') }} <span class="text-danger"> *</span></label>
                                <input type="text" name="token" id="token" class="form-control input-style-1 rounded-pill" value="{{ old('token') }}" placeholder="Enter Verification Code" required autocomplete="off" autofocus>
                                @error('token') <span class="text-danger small"> {{ $message }} </span> @enderror
                                @if (session()->has('danger')) <span class="text-danger small">{{ session('danger') }}</span> @endif
                            </div>

                            <input class="submit rounded-pill w-100 font-md mb-4" type="submit" value="Verify">
                        </form>
                        <div class="text-center pt-3">
                            <p>Didn't get code ? <a id="resendToken" href="{{ route('token.resend') }}" class="text-primary" onclick="resendToken(event)">{{ ___('label.Resend Code') }}!</a></p>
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

        const userIdElement = document.querySelector('[name="user_id"]');
        const token = "{{ csrf_token() }}";

        $.ajax({
            type: "POST"
            , url: btn.href || btn.dataset.url
            , data: {
                _token: token
                , user_id: userIdElement.value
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
                setTimeout(() => (parentP.innerHTML = originalHtml, parentP.classList.remove(
                    'text-success')), 5000);
            }
        });
    }

</script>
@endpush
