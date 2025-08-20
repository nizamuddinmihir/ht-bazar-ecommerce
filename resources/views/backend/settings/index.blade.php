@extends('backend.partials.master')

@section('maincontent')

<div class="container-fluid  dashboard-content">

    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{route('dashboard')}}" class="breadcrumb-link">{{ ___('menus.dashboard') }}</a></li>
            <li class="breadcrumb-item"><a href="#" class="breadcrumb-link">{{ ___('menus.settings') }}</a></li>
            <li class="breadcrumb-item"><a href="" class="breadcrumb-link active">@yield('title', 'form')</a></li>
        </ol>
    </nav>

    <div class="row">

        <div class="col-lg-3">

            <div class="card settings-sidebar p-3">
                <ul aria-expanded="false">

                    @if (hasPermission('general_settings_read'))
                    <li> <a href="{{ route('settings.general.index') }}" @class(['active'=> request()->is('*general-settings' ) ])><i class="ti-settings"></i> {{ ___('menus.general') }}</a> </li>
                    @endif

                    {{-- @if (hasPermission('mail_settings_read'))
                    <li> <a href="{{ route('settings.mail') }}" @class(['active'=> request()->is('*mail' ) ]) ><i class="ti-email"></i> {{ ___('menus.mail') }}</a> </li>
                    @endif --}}

                    {{-- @if (hasPermission('recaptcha_settings_read'))
                    <li> <a href="{{ route('settings.recaptcha.index') }}" @class(['active'=> request()->is('*recaptcha' ) ])><i class="ti-smallcap"></i> {{ ___('menus.recaptcha') }}</a> </li>
                    @endif --}}

                    @if (hasPermission('payment_gateway_setting_read') == true)
                    <li> <a href="{{ route('paymentgateway.settings.index') }}" @class(['active'=> request()->is('*payment-gateway' ) ])><i class="ti-credit-card"></i> {{ ___('paymentgateway.payment_gateway') }}</a> </li>
                    @endif
{{-- 
                    @if (hasPermission('sms_setting_read') == true)
                    <li> <a href="{{ route('sms.settings.index') }} " @class(['active'=> request()->is('*sms-setting' ) ])><i class="ti-comment-alt"></i> {{ ___('menus.sms_&_whatsapp') }}</a> </li>
                    @endif --}}

                    @if (hasPermission('seo_setting_read') == true)
                    <li> <a href="{{ route('seo.settings.index') }} " @class(['active'=> request()->is('*seo-setting' ) ])><i class="ti-image"></i> {{ ___('menus.seo') }}</a> </li>
                    @endif

                    {{-- @if (hasPermission('notification_channel_setting_read'))
                    <li> <a href="{{ route('settings.notification-channels.index') }}" @class(['active'=> request()->is('*notification*')])> <i class="ti-bell"></i> {{ ___('menus.notification_channels') }} </a> </li>
                    @endif --}}


                    {{-- @if (hasPermission('database_backup_read'))
                        <li> <a href="{{ route('database.backup.index') }}">{{ ___('menus.database_backup') }}</a> </li>
                    @endif --}}

                </ul>
            </div>

        </div>

        <!-- basic form -->
        <div class="col-lg-9">
            @yield('settingsContent')
        </div>
        <!-- end basic form -->
    </div>
</div>

@endsection()
