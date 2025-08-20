@extends('frontend.master')

@section('title', ___('Reset Password') . ' | ' . settings('name'))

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
 
                                <h3 class="font-600">  Reset Password</h3>
                                <span class="small">Please fill up the form with your new password that you want to set. </span>

                                <form class="w-100 " action="{{ route('password.reset') }}" method="POST">
                                    @csrf
                                    
                                    <input type="hidden" name="user_id" value="{{session('user_id')}}">
                                    <input type="hidden" name="token" value="{{session('token')}}">
                
                                    <div class="form-group mb-3">
                                        <label class="label-style-1 mb-3">{{ ___('label.New Password') }} <span class="text-danger"> *</span></label>
                                        <input type="password" name="new_password" id="new_password" class="form-control input-style-1 rounded-pill" value="{{ old('new_password') }}" placeholder="{{ ___('placeholder.Enter new password') }}" required autocomplete="off" autofocus>
                                        @error('new_password') <span class="text-danger small"> {{ $message }} </span> @enderror
                                    </div>
                
                                    <div class="form-group mb-3">
                                        <label class="label-style-1 mb-3">{{ ___('label.Confirm Password') }} <span class="text-danger"> *</span></label>
                                        <input type="password" name="confirm_password" id="confirm_password" class="form-control input-style-1 rounded-pill" value="{{ old('confirm_password') }}" placeholder="{{ ___('placeholder.Confirm new password') }}" required autocomplete="off" autofocus>
                                        @error('confirm_password') <span class="text-danger small"> {{ $message }} </span> @enderror
                                    </div>
                              
                                 <input class="submit rounded-pill w-100 font-md mb-4" type="submit" value="Submit">
                                </form>

                                <div class="text-center pt-3">
                                    <span>Know your password ? <a href="{{ route('customerloginForm') }}">Signin Here</a> </span> </p>
                                </div>
                         </div>
                     </div>
 
                 </div>
             </div>
         </section>
    </main>
@endsection
