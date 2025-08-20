@extends('frontend.master')

@section('title', ___("menus.Orders") . ' | ' . settings('name'))

@section('maincontent')

<section class="user-dashboard mt-30 pb-80">
    <div class="container">

        {{-- Customer Sliding Notice --}}

        <x-frontend.top-bar.customer-panal-sliding-notice/>

        {{-- End Customer Sliding Notice --}}

        <div class="row">
            <div class="col-12 d-lg-none mb-20">
                <button class="btn btn-primary dashboard-tools" type="button" data-bs-toggle="offcanvas" data-bs-target="#userdashboard" aria-controls="offcanvasExample">
                    <i class="ti-angle-double-right"></i>
                </button>
            </div>

            <div class="col-lg-3">

                @include('customer.sidebar')

            </div>

            <div class="col-lg-9">
                <div class="dashboard-right-container">
                    <div class="dashboard-right-table-top rounded-3">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h4 class="ps-0">Change Password</h4>
                        </div>
                   
                        <div class="change-password">
                            

                            <div class="form-container mt-4">
                                <form action="{{route('password.update')}}" method="POST">
                                    @csrf
                                    @method('put')
                                    
                                    <div class="mb-3">
                                        <label for="oldPassword" class="form-label">Old Password <span class="text-danger">*</span></label>
                                        <input type="password" name="old_password" class="form-control" id="oldPassword" placeholder="Enter Old Password">
                                        @error('old_password') <small class="text-danger mt-1">{{ $message }}</small> @enderror
                                    </div>
                                    <div class="mb-3">
                                        <label for="newPassword" class="form-label">New Password <span class="text-danger">*</span></label>
                                        <input type="password" name="new_password" class="form-control" id="newPassword" placeholder="Enter New Password">
                                        @error('new_password') <small class=" text-danger mt-2">{{ $message }}</small> @enderror
                                    </div>
                                    <div class="mb-3">
                                        <label for="confirmPassword" class="form-label">Confirm Password <span class="text-danger">*</span></label>
                                        <input type="password" name="confirm_password" class="form-control" id="confirmPassword" placeholder="Enter Confirm Password">
                                        @error('confirm_password') <small class=" text-danger mt-2">{{ $message }}</small> @enderror
                                    </div>
                                    <div class="d-flex gap-3 up-pass-btn">
                                        <button type="submit" class="btn btn-submit fw-normal">Submit</button>
                                        <a href="{{ route('dashboard') }}">
                                            <button type="button" class="btn btn-cancel fw-normal ">Cancel</button>
                                        </a>
                                    </div>
                                </form>
                            </div>
                        </div>


                    </div>

                </div>
            </div>

        </div>
    </div>
</section>


@endsection
