
@extends('backend.settings.index')
 
@section('title', ___('menus.payment_gateway_setting'))

@section('settingsContent')

<div class="card">
    <div class="card-body">
        <div class=" text-center">
            <h4 class="title-site"> {{ ___('paymentgateway.payment_gateway_setting') }} </h4>
        </div>
    </div>
</div>

<div class="row">

    {{-- Only SSL Gateway --}}
    {{-- <div class="col-md-6">
        <div class="card">
            <div class="card-body">

                <div class="form-input-header">
                    <h4 class="title-site"> {{ ___('paymentgateway.sslcommerz') }} </h4>
                </div>

                <form action="{{route('settings.update')}}" method="post">
                    @csrf
                    @method('put')

                    <div class="form-row">

                        <div class="col-md-12 form-group ">
                            <label class="label-style-1">{{ ___('paymentgateway.sslcz_store_id') }}</label>
                            <input type="text" name="sslcz_store_id" value="{{ old('sslcz_store_id',settings('sslcz_store_id')) }}" placeholder="{{ ___('paymentgateway.enter_sslcz_store_id') }}" class="form-control input-style-1" @if(!hasPermission('payment_gateway_setting_update')) disabled @endif>
                            @error('sslcz_store_id') <small class="text-danger mt-1">{{ $message }}</small> @enderror
                        </div>

                        <div class="col-md-12 form-group ">
                            <label class="label-style-1">{{ ___('paymentgateway.sslcz_store_password') }}</label>
                            <input type="text" name="sslcz_store_password" value="{{ old('sslcz_store_password',settings('sslcz_store_password')) }}" placeholder="{{ ___('paymentgateway.enter_sslcz_store_password') }}" class="form-control input-style-1" @if(!hasPermission('payment_gateway_setting_update')) disabled @endif>
                            @error('sslcz_store_password') <small class="text-danger mt-1">{{ $message }}</small> @enderror
                        </div>

                        <div class="col-md-12 form-group ">
                            <label class="label-style-1">{{ ___('paymentgateway.sslcz_api_url') }}</label>
                            <input type="text" name="sslcz_api_url" value="{{ old('sslcz_api_url',settings('sslcz_api_url')) }}" placeholder="{{ ___('paymentgateway.enter_sslcz_api_url') }}" class="form-control input-style-1" @if(!hasPermission('payment_gateway_setting_update')) disabled @endif>
                            @error('sslcz_api_url') <small class="text-danger mt-1">{{ $message }}</small> @enderror
                        </div>

                        <div class="col-md-12 form-group ">
                            <label class="label-style-1">{{ ___('paymentgateway.sslcz_validate_url') }}</label>
                            <input type="text" name="sslcz_validate_url" value="{{ old('sslcz_validate_url',settings('sslcz_validate_url')) }}" placeholder="{{ ___('paymentgateway.enter_sslcz_validate_url') }}" class="form-control input-style-1" @if(!hasPermission('payment_gateway_setting_update')) disabled @endif>
                            @error('sslcz_validate_url') <small class="text-danger mt-1">{{ $message }}</small> @enderror
                        </div>

                        <div class="col-md-12 form-group ">
                            <label class="label-style-1">{{ ___('paymentgateway.sslcz_callback_base_url') }}</label>
                            <input type="text" name="sslcz_callback_base_url" value="{{ old('sslcz_callback_base_url',settings('sslcz_callback_base_url')) }}" placeholder="{{ ___('paymentgateway.enter_sslcz_callback_base_url') }}" class="form-control input-style-1" @if(!hasPermission('payment_gateway_setting_update')) disabled @endif>
                            @error('sslcz_callback_base_url') <small class="text-danger mt-1">{{ $message }}</small> @enderror
                        </div>

                        <div class="form-group form-check col-md-12">
                            <input type="hidden" name="sslcz_checkout_status" value="0">
                            <input type="checkbox" id="sslcz_checkout_status" name="sslcz_checkout_status" value="1" @checked(settings('sslcz_checkout_status'))>
                            <label for="sslcz_checkout_status" class="c-pointer">{{ ___("label.Active") }}</label>
                            @error('sslcz_checkout_status') <small class="text-danger mt-1">{{ $message }}</small> @enderror
                        </div>


                        @if(hasPermission('payment_gateway_setting_update'))
                            <div class="drp-btns">
                                <button type="submit" class="j-td-btn  pl-3 pr-3">{{ ___('label.save') }}</button>
                            </div>
                        @endif
                    </div>
                </form>

            </div>
        </div>
    </div> --}}

    {{-- Bikash Gateway --}}
    {{-- <div class="col-md-6">
        <div class="card">
            <div class="card-body">

                <div class="form-input-header">
                    <h4 class="title-site"> {{ ___('paymentgateway.Bkash') }} </h4>
                </div>

                <form action="{{route('settings.update')}}" method="post">
                    @csrf
                    @method('put')

                    <div class="form-row">

                        <div class="col-md-12 form-group ">
                            <label class="label-style-1">{{ ___('paymentgateway.bkash_checkout_app_key') }}</label>
                            <input type="text" name="bkash_checkout_app_key" value="{{ old('bkash_checkout_app_key',settings('bkash_checkout_app_key')) }}" placeholder="{{ ___('paymentgateway.enter_bkash_checkout_app_key') }}" class="form-control input-style-1" @if(!hasPermission('payment_gateway_setting_update')) disabled @endif>
                            @error('bkash_checkout_app_key') <small class="text-danger mt-1">{{ $message }}</small> @enderror
                        </div>

                        <div class="col-md-12 form-group ">
                            <label class="label-style-1">{{ ___('paymentgateway.bkash_checkout_secret_key') }}</label>
                            <input type="text" name="bkash_checkout_secret_key" value="{{ old('bkash_checkout_secret_key',settings('bkash_checkout_secret_key')) }}" placeholder="{{ ___('paymentgateway.enter_bkash_checkout_secret_key') }}" class="form-control input-style-1" @if(!hasPermission('payment_gateway_setting_update')) disabled @endif>
                            @error('bkash_checkout_secret_key') <small class="text-danger mt-1">{{ $message }}</small> @enderror
                        </div>

                        <div class="col-md-6 form-group ">
                            <label class="label-style-1">{{ ___('paymentgateway.bkash_checkout_user_name') }}</label>
                            <input type="text" name="bkash_checkout_user_name" value="{{ old('bkash_checkout_user_name',settings('bkash_checkout_user_name')) }}" placeholder="{{ ___('paymentgateway.enter_bkash_checkout_user_name') }}" class="form-control input-style-1" @if(!hasPermission('payment_gateway_setting_update')) disabled @endif>
                            @error('bkash_checkout_user_name') <small class="text-danger mt-1">{{ $message }}</small> @enderror
                        </div>

                        <div class="col-md-6 form-group ">
                            <label class="label-style-1">{{ ___('paymentgateway.bkash_checkout_password') }}</label>
                            <input type="text" name="bkash_checkout_password" value="{{ old('bkash_checkout_password',settings('bkash_checkout_password')) }}" placeholder="{{ ___('paymentgateway.enter_bkash_checkout_password') }}" class="form-control input-style-1" @if(!hasPermission('payment_gateway_setting_update')) disabled @endif>
                            @error('bkash_checkout_password') <small class="text-danger mt-1">{{ $message }}</small> @enderror
                        </div>


                        <div class="col-md-12 form-group ">
                            <label class="label-style-1">{{ ___('paymentgateway.bkash_checkout_base_url') }}</label>
                            <input type="text" name="bkash_checkout_base_url" value="{{ old('bkash_checkout_base_url',settings('bkash_checkout_base_url')) }}" placeholder="{{ ___('paymentgateway.enter_bkash_checkout_base_url') }}" class="form-control input-style-1" @if(!hasPermission('payment_gateway_setting_update')) disabled @endif>
                            @error('bkash_checkout_base_url') <small class="text-danger mt-1">{{ $message }}</small> @enderror
                        </div>

                        <div class="col-md-12 form-group ">
                            <label class="label-style-1">{{ ___('paymentgateway.bkash_checkout_callback_url') }}</label>
                            <input type="text" name="bkash_checkout_callback_url" value="{{ old('bkash_checkout_callback_url',settings('bkash_checkout_callback_url')) }}" placeholder="{{ ___('paymentgateway.enter_bkash_checkout_callback_url') }}" class="form-control input-style-1" @if(!hasPermission('payment_gateway_setting_update')) disabled @endif>
                            @error('bkash_checkout_callback_url') <small class="text-danger mt-1">{{ $message }}</small> @enderror
                        </div>

                        <div class="form-group form-check col-md-12">
                            <input type="hidden" name="bkash_checkout_status" value="0">
                            <input type="checkbox" id="bkash_checkout_status" name="bkash_checkout_status" value="1" @checked(settings('bkash_checkout_status'))>
                            <label for="bkash_checkout_status" class="c-pointer">{{ ___("label.Active") }}</label>
                            @error('bkash_checkout_status') <small class="text-danger mt-1">{{ $message }}</small> @enderror
                        </div>


                        @if(hasPermission('payment_gateway_setting_update'))
                            <div class="drp-btns">
                                <button type="submit" class="j-td-btn pl-3 pr-3">{{ ___('label.save') }}</button>
                            </div>
                        @endif
                    </div>
                </form>

            </div>
        </div>
    </div>
</div> --}}

{{-- <div class="card">
    <div class="card-body">
        <div class="text-center">
            <h4 class="title-site"> {{ ___('paymentgateway.offline_payment_gateway_setting') }} </h4>
        </div>
    </div>
</div> --}}

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">

                <div class="form-input-header">
                    <h4 class="title-site"> {{ ___('paymentgateway.Roket send money') }} </h4>
                </div>

                <form action="{{route('settings.update')}}" method="post">
                    @csrf
                    @method('put')

                    <div class="form-row">
                        <div class="col-md-12 form-group ">
                            <label class="label-style-1">{{ ___('paymentgateway.nagad_send_money_number') }}</label>
                            <input type="text" name="nagad_send_money_number" value="{{ old('nagad_send_money_number',settings('nagad_send_money_number')) }}" placeholder="{{ ___('paymentgateway.enter_nagad_send_money_number') }}" class="form-control input-style-1" @if(!hasPermission('payment_gateway_setting_update')) disabled @endif>
                            @error('nagad_send_money_number') <small class="text-danger mt-1">{{ $message }}</small> @enderror
                        </div>

                        <div class="form-group form-check col-md-12">
                            <input type="hidden" name="nagad_send_money_status" value="0">
                            <input type="checkbox" id="nagad_send_money_status" name="nagad_send_money_status" value="1" @checked(settings('nagad_send_money_status'))>
                            <label for="nagad_send_money_status" class="c-pointer">{{ ___("label.Active") }}</label>
                            @error('nagad_send_money_status') <small class="text-danger mt-1">{{ $message }}</small> @enderror
                        </div>

                        @if(hasPermission('payment_gateway_setting_update'))
                            <div class="drp-btns">
                                <button type="submit" class="j-td-btn  pl-3 pr-3">{{ ___('label.save') }}</button>
                            </div>
                        @endif
                    </div>
                </form>

            </div>
        </div>
    </div>

    {{-- Bikash Gateway --}}
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">

                <div class="form-input-header">
                    <h4 class="title-site"> {{ ___('paymentgateway.Bkash send money') }} </h4>
                </div>

                <form action="{{route('settings.update')}}" method="post">
                    @csrf
                    @method('put')

                    <div class="form-row">
                        <div class="col-md-12 form-group ">
                            <label class="label-style-1">{{ ___('paymentgateway.bkash_send_money_number') }}</label>
                            <input type="text" name="bkash_send_money_number" value="{{ old('bkash_send_money_number',settings('bkash_send_money_number')) }}" placeholder="{{ ___('paymentgateway.enter_bkash_send_money_number') }}" class="form-control input-style-1" @if(!hasPermission('payment_gateway_setting_update')) disabled @endif>
                            @error('bkash_send_money_number') <small class="text-danger mt-1">{{ $message }}</small> @enderror
                        </div>

                        <div class="form-group form-check col-md-12">
                            <input type="hidden" name="bkash_send_money_status" value="0">
                            <input type="checkbox" id="bkash_send_money_status" name="bkash_send_money_status" value="1" @checked(settings('bkash_send_money_status'))>
                            <label for="bkash_send_money_status" class="c-pointer">{{ ___("label.Active") }}</label>
                            @error('bkash_send_money_status') <small class="text-danger mt-1">{{ $message }}</small> @enderror
                        </div>

                        @if(hasPermission('payment_gateway_setting_update'))
                            <div class="drp-btns">
                                <button type="submit" class="j-td-btn  pl-3 pr-3">{{ ___('label.save') }}</button>
                            </div>
                        @endif
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>


@endsection
