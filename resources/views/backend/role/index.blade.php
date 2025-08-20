@extends('backend.partials.master')
@section('title')
{{ ___('label.role') }} {{ ___('label.list') }}
@endsection
@section('maincontent')

    <div class="container-fluid  dashboard-content">
        <div class="row">
            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="page-header">
                    <div class="page-breadcrumb">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="#" class="breadcrumb-link">{{___('label.user')}}</a></li>
                                <li class="breadcrumb-item"><a href="{{ route('role.index') }}" class="breadcrumb-link">{{ ___('label.role') }}</a></li>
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
                        <h4 class="title-site">{{ ___('label.role') }}</h4>
                        @if(hasPermission('role_create') )
                        <a href="{{route('role.create')}}" class="j-td-btn"> <i class="icon-plus"></i> <span>{{ ___('label.add') }} </span> </a>
                        @endif

                    </div>


                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table  table-responsive-sm ">
                                <thead class="bg">
                                    <tr>
                                        <th>{{ ___('label.id') }}</th>
                                        <th>{{ ___('label.name') }}</th>
                                        <th>{{ ___('label.slug') }}</th>
                                        <th>{{ ___('label.permission') }}</th>
                                        <th>{{ ___('label.status') }}</th>

                                        @if(hasPermission('role_update') || hasPermission('role_delete') )
                                            <th>{{ ___('label.action') }}</th>
                                        @endif
                                    </tr>
                                </thead>
                                <tbody>

                                    @php 
                                        $i=1; 
                                    @endphp

                                    @forelse($roles as $role)
                                    
                                        <tr id="row_{{ $role->id }}">
                                            <td>{{$i++}}</td>
                                            <td>{{$role->name}}</td>
                                            <td>{{$role->slug}}</td>
                                            <td>
                                                @if(!empty($role->permissions) )
                                                <label class="bullet-badge bullet-badge-info">{{ count($role->permissions) }}</label>
                                                @endif
                                            </td>

                                            <td>{!! $role->my_status !!}</td>
                                            @if(hasPermission('role_update') || hasPermission('role_delete') )
                                                <td>
                                                    <div class="d-inline-flex gap-2">
                                                        @if(hasPermission('role_update') && !in_array($role->slug, array_column(App\Enums\FixedRole::cases(),'value')) )
                                                        <a href="{{route('role.edit',$role->id)}}" title="{{ ___('label.edit') }}" class="action-badge badge-success"><i class="fa fa-edit" aria-hidden="true"></i> </a>
                                                        @endif
                                                        
                                                        @if( hasPermission('role_delete') && !in_array($role->slug, array_column(App\Enums\FixedRole::cases(),'value')) )
                                                        <a class="action-badge badge-danger" title="{{ ___('label.delete') }}" href="{{ route('role.delete', $role->id) }}" onclick="tryDelete(event)" data-remove-id="row_{{ $role->id }}" data-title="{{___('label.delete')}}" data-text="{{___('alert.this_action_cannot_be_reversed')}}" data-confirm-button-text="{{___('label.delete')}}" data-cancel-button-text="{{___('label.cancel')}}"> <i class="fa fa-trash"></i>  </a>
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
                    </div>

                    <!-- pagination component -->
                    @if(count($roles))
                        {{-- <x-paginate-show :items="$roles" /> --}}
                    @endif


                </div>
            </div>
        </div>
    </div>

@endsection()


@push('scripts')
    <script src="{{ asset('backend/js/custom/delete_ajax.js') }}"></script>
@endpush
