@extends('frontend.master')

@section('title', ___('Forgot Password') . ' | ' . settings('name'))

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
 
                             <h3 class="font-600">Forgot Your Password ? </h3>
                             <span class="small">Not to worry, we got you! Let’s get you a new password.</span>

                                <form class="w-100 " action="{{ route('customer.password.verify.email') }}" method="POST">
                                    @csrf
                                    <div class="mb-3">
                                        <label class="label-style-1 mb-3">{{ ___('label.Email') }} <span class="text-danger"> *</span></label>
                                        <input type="email" name="email" id="email" class="form-control input-style-1 rounded-pill" value="{{ old('email') }}" placeholder="{{ ___('placeholder.enter_email') }}" required autocomplete="off" autofocus>
                                        @error('email')
                                            <span class="text-danger small"> {{ $message }} </span>
                                        @enderror
                                    </div>
                              
                                 <input class="submit rounded-pill w-100 font-md mb-4" type="submit" value="Verify Email">
                                </form>
                                <div class="text-center mt-3">
                                    <p>Know your password ? <a class="text-primary fw-semibold" href="{{ route('customerloginForm') }}">Sign In Here</a></p>
                                </div>
                         </div>
                     </div>
 
                 </div>
             </div>
         </section>
    </main>
@endsection
