<!--**********************************            Nav header start        ***********************************-->
<div class="nav-header">
    <a href="{{ route('home') }}" class="brand-logo"> <img loading="lazy" src="{{ logo(settings('dark_logo')) }}" alt="Logo" class="w-100" /> </a>
    <a href="{{ route('home') }}" class="logo-icon"> <img loading="lazy" src="{{ favicon(settings('favicon')) }}" alt="Logo" class="w-100-old" /> </a>

    <div class="nav-control">
        <div class="hamburger ham-nav">
            <i class="ti-angle-double-left jjj-left"></i>
            <i class="ti-angle-double-right jjj-right"></i>
        </div>
    </div>

    <div class="nav-toggle">
        <div class=" ham-nav c-pointer">
            <!-- <i class="ti-angle-double-left jjj-left"></i> -->
            <i class="ti-angle-double-right jjj-right d-block"></i>
        </div>
    </div>
</div>



<!--**********************************            Nav header end        ***********************************-->

<!--**********************************            Header start        ***********************************-->

<div class="header">
    <div class="header-content">
        <nav class="navbar navbar-expand">
            <div class="collapse navbar-collapse justify-content-between">
                <div class="j-header-container">
                    <div class="j-header-content">

                        <div class="nav-lang d-none">
                            <div class="dropdown custom-dropdown">
                                <button type="button" class="btn-ami" data-toggle="dropdown">
                                    <span> <i class="{{ defaultLanguage()->icon_class }}"></i> {{ Str::upper(defaultLanguage()->code) }} <i class="fa fa-angle-down"></i> </span>
                                </button>

                                <div class="dropdown-menu dropdown-menu-right">
                                    @foreach ($languages as $lang)
                                    <a class="dropdown-item" href="{{ route('setLocalization', $lang->code) }}"> <span class="flg-lfex"> <i class="{{ @$lang->icon_class }}"></i> {{ @$lang->name }} </span> </a>
                                    @endforeach
                                </div>

                            </div>
                        </div>

                        <!-- Visit Website Button -->
                        <div class="web-visit" >
                            <a  href="{{route('home')}}" target="_blank" class="j-td-btn"> <i class="icon-globe"></i> <span class="d-none d-md-block">Website</span> </a>
                        </div>
                        {{-- <div class="web-visit" >
                            <a  href="{{route('cache.clear')}}" class="j-td-btn"> <i class="fa-solid fa-broom"></i> <span class="d-none d-md-block">{{ ___('label.Clear Cache') }}</span> </a>
                        </div> --}}
                        <!-- End Visit Website Button -->

                        <div class="day-night d-none">
                            <a class="j-nav-lk" href="#"> <i class="nav-bell"> <img loading="lazy" src="{{ asset('backend/icons/icon/d.png') }}" alt="no image" /> </i> </a>
                        </div>

                        {{-- <div class="dropdown notification_dropdown">
                            <a class="j-nav-lk" href="#" role="button" data-toggle="dropdown"> <i class="nav-bell"> <img loading="lazy" src="{{ asset('backend/icons/icon/bell.png') }}" alt="no image" /> </i> </a>

                            <div class="dropdown-menu dropdown-menu-right">
                                <ul class="list-unstyled" id="notification-list" style="max-height: 350px; overflow-y: auto;">

                                    @foreach($notifications as $notification)
                                        <li class="media dropdown-item {{ $notification->read_at ? 'text-muted' : 'font-bold' }}">
                                            <span class="action-badge badge-success"> <i class="fa-solid fa-bell"></i> </span>
                                            <div class="media-body notification-body">
                                                <a href="#" 
                                                onclick="markAsRead('{{ $notification->id }}')">
                                                    {{ $notification->data['message'] }}
                                                </a>
                                            </div>
                                            <span class="notify-time">{{ $notification->created_at->diffForHumans() }}</span>
                                        </li>
                                    @endforeach

                                </ul>
                                <a id="load-more-notifications" class="all-notification" href="javascript:void(0)">
                                    {{ ___('See more notifications') }} <i class="ti-arrow-right"></i>
                                </a>
                            </div>
                        </div> --}}


                        <div class="dropdown header-profile">
                            <a class="nav-np" href="#" role="button" data-toggle="dropdown"> <img loading="lazy" src="{{ getImage(auth()->user()->image, 'original', "backend/images/avatar/user_icon.png") }}" class="np" alt="" />
                                <h6 class="heading-6 mb-0"> {{ Auth::user()->name }} </h6>
                            </a>

                            <div class="dropdown-menu dropdown-menu-right">
                                @if (hasPermission('profile_read'))
                                <a href="{{ route('profile') }}" class="dropdown-item"> <i class="icon-user"></i>
                                    <span class="ml-2">{{ ___('menus.profile') }} </span> </a>
                                @endif
                                <a href="{{ route('password.update') }}" class="dropdown-item"> <i class=" icon-key"></i> <span class="ml-2">{{ ___('menus.change_password') }} </span> </a>


                                <a href="{{ route('logout') }}" class="dropdown-item mb-0" onclick="event.preventDefault();document.getElementById('logout-form').submit();">
                                    <i class="icon-logout"></i> <span class="ml-2">{{ ___('label.Logout') }} </span>
                                </a>


                                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                    @csrf
                                </form>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </nav>
    </div>
</div>


{{-- @include('backend.todo.to_do_list') --}}

@push('scripts')
<script src="{{ asset('backend/js/navber.js') }}"></script>
@endpush
