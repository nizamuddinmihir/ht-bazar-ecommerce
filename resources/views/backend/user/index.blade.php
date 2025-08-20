@extends('backend.partials.master')
@section('title')
{{ ___('label.user') }} {{ ___('label.list') }}
@endsection
@section('maincontent')
<!-- wrapper  -->
<div class="container-fluid  dashboard-content">
    <!-- pageheader -->
    <div class="row">
        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
            <div class="page-header">
                <div class="page-breadcrumb">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{route('dashboard')}}" class="breadcrumb-link">{{ ___('label.dashboard') }}</a></li>
                            <li class="breadcrumb-item"><a href="#" class="breadcrumb-link">{{___('menus.user_role')}}</a></li>
                            <li class="breadcrumb-item"><a href="" class="breadcrumb-link">{{ ___('label.user') }}</a></li>
                            <li class="breadcrumb-item"><a href="" class="breadcrumb-link active">{{ ___('label.list') }}</a></li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
            <div class="card">
                <div class="card-header mb-3">
                    <h4 class="title-site">{{ ___('label.user') }}</h4>
                    <div class="d-flex gap-3 align-items-center">
                        <button class="custom-btn-outline" type="button" data-toggle="collapse" data-target="#collapseFilter" aria-expanded="false" aria-controls="collapseFilter"><i class="fa-solid fa-filter"></i> Filter <i class="fa-solid fa-chevron-down"></i></button>
                    
                        @if (hasPermission('user_create'))
                        <a href="{{ route('user.create') }}" class="j-td-btn"> <i class="icon-plus"></i> <span>{{ ___('label.add') }}</span> </a>
                        @endif
                    </div>
                </div>

                <div class="card-body">

                      <!-- filtering -->
                      <div id="collapseFilter" @class(['collapse mb-3', 'show' => request()->hasAny(['name','email','phone','role'])])>
                        <form action="{{ url()->current() }}" method="GET">
                            <div class="form-row">
                                <x-form.input name="name" :value="request('name',old('name'))" />
        
                                <x-form.input name="email" type="email" :value="request('email',old('email'))" />

                                <x-form.input name="phone" type="tel" :value="request('phone',old('phone'))" />
        
                                <x-form.select name="role" :data="$roles->pluck('name','id')->toArray()" :selected="request('role',old('role'))" />
                            </div>
        
                            <x-form.buttons :filter="true" cancelUrl="{{ url()->current() }}" />
                        </form>
                    </div>

                    <div class="table-responsive">
                        <table class="table ">
                            <thead class="bg">
                                <tr class="text-center">
                                    <th>{{ ___('label.id') }}</th>
                                    <th>{{ ___('label.details') }}</th>
                                    <th>{{ ___('label.role') }}</th>
                                    <th>{{ ___('label.permissions') }}</th>
                                    <th>{{ ___('label.status') }}</th>
                                    @if( hasPermission('permission_update') || hasPermission('user_update') || hasPermission('user_delete') )
                                    <th>{{ ___('label.actions') }}</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody>
                                @php $i=1; @endphp
                                @forelse($users as $user)
                                <tr id="row_{{ $user->id }}">
                                    <td>{{$i++}}</td>
                                    <td>
                                        <div class="row align-items-center">
                                            <div class="pl-2 pr-3">
                                                <img loading="lazy" src="{{ getImage($user->image,'original') }}" alt="user" class="rounded" width="40" height="40">
                                            </div>
                                            <div>
                                                <strong>{{$user->name}}</strong>
                                                <p class="mb-0">{{$user->email}}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{@$user->role->name}}</td>
                                    <td>
                                        @if(!empty($user->permissions) )
                                        <label class="bullet-badge bullet-badge-primary">{{ count($user->permissions) }}</label>
                                        @endif
                                        @if(empty($user->permissions) )
                                        <label class="bullet-badge bullet-badge-primary">{{ count($user->permissions) }}</label>
                                        @endif
                                    </td>

                                    <td>
                                        <div class="d-flex gap-3 justify-content-around align-items-baseline">
                                            {!! @$user->my_user_status !!}

                                            <div class="form-group form-check">
                                                <input type="checkbox" class="notice" id="order_notice-{{$user->id}}" name="order_notice" value="1" @checked($user->order_notice) data-url="{{ route('user.notice.update') }}" data-id="{{$user->id}}">
                                                <label for="order_notice-{{$user->id}}" class="c-pointer">{{ ___("label.notice") }} </label>
                                            </div>
                                        </div>
                                    </td>



                                    @if( hasPermission('permission_update') || hasPermission('user_update') || hasPermission('user_delete') )
                                    <td>
                                        <div class="d-inline-flex gap-2">
                                            @if($user->id != 1 && $user->id != @auth()->id && hasPermission('permission_update') )
                                            <a href="{{route('user.permission',$user->id)}}" title="{{ ___('permissions.permissions') }}" class="action-badge badge-success"><i class="icon-support"></i> </a>                                           
                                            @endif

                                            @if($user->id != 1 && $user->id != @auth()->id && hasPermission('user_update') )
                                            <a href="{{route('user.edit',$user->id)}}" title="{{ ___('label.edit') }}" class="action-badge badge-success"><i class="fa fa-edit" aria-hidden="true"></i> </a>
                                            @endif

                                            @if($user->id != 1 && $user->id != @auth()->id && hasPermission('user_delete') )
                                            <a class="action-badge badge-danger" title="{{ ___('label.delete') }} " href="{{ route('user.delete', $user->id) }}" onclick="tryDelete(event)" data-remove-id="row_{{ $user->id }}" data-title="{{___('label.delete')}}" data-text="{{___('alert.this_action_cannot_be_reversed')}}" data-confirm-button-text="{{___('label.delete')}}" data-cancel-button-text="{{___('label.cancel')}}"> <i class="fa fa-trash"></i> </a>
                                            @endif
                                        </div>
                                    </td>
                                    @endif
                                </tr>

                                @empty
                                <x-no-data-found :colspan="6" />
                                @endforelse
                            </tbody>

                        </table>
                    </div>
                    @if(count($users))
                    <x-paginate-show :items="$users" />
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@endsection()

@push('scripts')
<script src="{{ asset('backend/js/custom/delete_ajax.js') }}"></script>

<script>
    $(document).ready(function() {
        $('.notice').on('change', function() {
            const url = $(this).data('url');
            const data = {
                id: $(this).data('id')
                , order_notice: $(this).is(':checked') ? 1 : 0
            }
            $.ajax({
                url: url
                , type: 'PUT'
                , data: data
                , success: function(response) {
                    if (typeof swalAlert !== "function") {
                        console.log(response.message);
                        return;
                    }

                    if (response.status == true) {
                        swalAlert(response.message, "success");
                    } else {
                        swalAlert(response.message, "error");
                    }
                }
            });
        });
    });

</script>
@endpush
