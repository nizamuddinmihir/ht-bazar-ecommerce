<div class="quixnav j-custom-style">
    <div class="quixnav-scroll">
        <ul class="metismenu" id="menu">

            <li> <a href="{{ route('dashboard') }}" aria-expanded="true"> <i class="icon-chart"></i> <span class="nav-text">{{ ___('menus.dashboard') }}</span></a> </li>
            
            

            <li @class(['mm-active'=> request()->is('order*') ])>
                <a href="{{ route('order.index') }}" aria-expanded="true"> <i class="icon-basket"></i> <span class="nav-text"> {{ ___('menus.orders') }} </span> </a>
            </li>


            @if (hasPermission('customer_inquiry_read'))
            <li @class(['mm-active'=> request()->is('inquires-customer*') ])> <a href="{{ route('customerInquiry.index') }}"> <i class="icon-envelope"></i> <span class="nav-text">{{ ___('menus.Customer inquiry') }} </span>  @if( @$newCustomerInquiriesCount > 0) <span class="action-badge badge-danger py-0 rounded-circle">{{ @$newCustomerInquiriesCount }}</span> @endif</a> </li>
            @endif

            {{-- Website Menu --}}
            <li @class(['mm-active'=> request()->is('widget*','howitwork*','counter*','socialicon*','website-setup/section/*','faqs*', 'sliding-notice*' ) ])>
                <a class="has-arrow" href="javascript:void()" aria-expanded="false"><i class="icon-globe"></i> <span class="nav-text">{{ ___('menus.website') }}</span> </a>

                <ul aria-expanded="false">
                    {{-- @if (hasPermission('widget_read')) --}}
                    <li> <a href="{{ route('widget.index') }}" @class(['mm-active'=> request()->is('*widget*') ]) >{{ ___('menus.widget') }}</a></li>
                    {{-- @endif --}}
                    
                    {{-- 
                    @if (hasPermission('section_read'))
                    <li> <a href="{{ route('section.index') }}" @class(['mm-active'=> request()->is('*section/*') ])> {{ ___('menus.sections') }} </a> </li>
                    @endif --}}

                    @if (hasPermission('heading_notice_read'))
                    <li> <a href="{{ route('header.notice.index') }}" @class(['mm-active'=> request()->is('heading-notice*') ])> {{ ___('menus.heading_notice') }} </a> </li>
                    @endif

                    @if (hasPermission('why_choose_us_read'))
                    <li> <a href="{{ route('choose_us.index') }}" @class(['mm-active'=> request()->is('why-choose-us/*') ])> {{ ___('menus.why_choose_us') }} </a> </li>
                    @endif
                    
                    @if (hasPermission('return_policy_read'))
                    <li> <a href="{{ route('return_policy.index') }}" @class(['mm-active'=> request()->is('return-policy/*') ])> {{ ___('menus.return_policy') }} </a> </li>
                    @endif

                    @if (hasPermission('socialicon_read'))
                    <li> <a href="{{ route('socialicon.index') }}" @class(['mm-active'=> request()->is('socialicon/*') ])> {{ ___('menus.social_links') }} </a> </li>
                    @endif

                    @if (hasPermission('faqs_read'))
                    <li> <a href="{{ route('faqs.index') }}" @class(['mm-active'=> request()->is('faqs/*') ])> {{ ___('menus.faqs') }} </a> </li>
                    @endif 
                </ul>
            </li>

            {{-- Product Menu --}}
            <li @class(['mm-active'=> request()->is( 'product/update*', 'products*', 'product-faq*', 'category*', 'subcategory*' ) ])>

                <a class="has-arrow" href="javascript:void()" aria-expanded="false"><i class="icon-basket-loaded"></i> <span class="nav-text">{{ ___('menus.products') }}</span> </a>
                <ul aria-expanded="false">

                    @if (hasPermission('category_read'))
                    <li> <a href="{{ route('category.index') }}" @class(['mm-active'=> request()->is('category*') ]) >{{ ___('menus.category') }}</a> </li>
                    @endif

                    @if (hasPermission('subcategory_read'))
                    <li> <a href="{{ route('subcategory.index') }}" @class(['mm-active'=> request()->is('subcategory*') ]) >{{ ___('menus.subcategory') }}</a> </li>
                    @endif

                    @if (hasPermission('product_read'))
                    <li> <a href="{{ route('product.index') }}" @class(['mm-active'=> request()->is('products*','product/update*') ])>{{ ___('menus.products') }}</a> </li>
                    @endif

                </ul>
            </li>

            {{-- Reviews Menu --}}
            {{-- <li @class(['mm-active'=> request()->is('reviews*' ) ])>
                <a class="has-arrow" href="javascript:void()" aria-expanded="false"><i class="icon-star"></i><span class="nav-text">{{ ___('menus.reviews') }}</span></a>
                <ul aria-expanded="false">
                    @if (hasPermission('reviews_read'))
                    <li> <a href="{{ route('reviews.index') }}" @class(['mm-active'=> request()->is('reviews*') ])>{{ ___('menus.reviews') }}</a> </li>
                    @endif

                </ul>
            </li> --}}

            

            @if (hasPermission('customer_read'))
            <li @class(['mm-active'=> request()->is('customer*') ]) > <a href="{{ route('customer.index') }}" aria-expanded="true"> <i class="icon-people"></i> <span class="nav-text"> {{ ___('menus.customers') }} </span> </a> </li>
            @endif

            {{-- User menu --}}
            <li class="{{ request()->is('*user*', '*role*') ? 'mm-active' : '' }}">
                <a class="has-arrow" href="javascript:void()" aria-expanded="true"> <i class="icon-user-following"></i> <span class="nav-text">{{ ___('menus.user_&_roles') }}</span> </a>
                <ul aria-expanded="false">

                    @if (hasPermission('user_read'))
                    <li> <a href="{{ route('user.index') }}" class="{{ request()->is('*user*') ? 'mm-active' : '' }}">{{ ___('menus.users') }}</a> </li>
                    @endif

                    @if (hasPermission('role_read'))
                    <li> <a href="{{ route('role.index') }}" class="{{ request()->is('*role*') ? 'mm-active' : '' }}">{{ ___('menus.roles') }}</a> </li>
                    @endif
                </ul>
            </li>

            

            {{-- @if (hasPermission('login_activity_read'))
                    <li> <a href="{{ route('login.activity.index') }}" aria-expanded="false"> <i class="icon-list"></i>
            <span class="nav-text">{{ ___('menus.login_activity') }}</span> </a> </li>
            @endif --}}

            {{-- @if (hasPermission('todo_read'))
                    <li> <a href="{{ route('todo.index') }}" aria-expanded="true"> <i class="icon-notebook"></i> <span class="nav-text">{{ ___('menus.todo_list') }}</span> </a> </li>
            @endif --}}

            {{-- @if (hasPermission('language_read'))
                <li> <a href="{{ route('language.index') }}" aria-expanded="true"> <i class="icon-flag"></i> <span class="nav-text">{{ ___('menus.language') }}</span> </a> </li>
            @endif --}}




            @if (hasPermission('activity_logs_read'))
            <li> <a href="{{ route('activity.logs.index') }}" aria-expanded="true"> <i class="icon-list"></i> <span class="nav-text">{{ ___('menus.activity_logs') }}</span> </a> </li>
            @endif

            @if (hasPermission('general_settings_read') || hasPermission('mail_settings_read') || hasPermission('recaptcha_settings_read') || hasPermission('payment_gateway_setting_read') || hasPermission('sms_setting_read') || hasPermission('database_backup_read') )
            <li @class(['mm-active'=> request()->is('admin/settings*' ) ])>
                <a href="{{ route('settings.general.index') }}" aria-expanded="true"> <i class="icon-settings"></i> <span class="nav-text">{{ ___('menus.settings') }}</span> </a>
            </li>
            @endif

        </ul>
    </div>
</div>
