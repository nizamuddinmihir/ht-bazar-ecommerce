@extends('backend.partials.master')
@section('title')
{{ ___('menus.customer') }}
@endsection
@section('maincontent')
<div class="container-fluid  dashboard-content">
    <div class="row">
        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
            <div class="page-header">
                <div class="page-breadcrumb">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="#" class="breadcrumb-link">{{ ___('label.dashboard') }}</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('customer.index') }}" class="breadcrumb-link">{{ ___('menus.customer') }} / {{ ___('label.list') }}</a>
                            </li>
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
                    <h4 class="title-site">{{ ___('menus.customer') }}</h4>

                    <div class="d-flex gap-3">
                        <button class="custom-btn-outline" type="button" data-toggle="collapse" data-target="#collapseFilter" aria-expanded="false" aria-controls="collapseFilter"><i class="fa-solid fa-filter"></i> Filter <i class="fa-solid fa-chevron-down"></i></button>
                       
                        @if (hasPermission('customer_create'))
                        <a href="{{ route('customer.create', ['reload' => true]) }}" class="j-td-btn modalBtn" data-target="#dynamic-modal" data-toggle="modal"> <i class="icon-plus"></i><span>{{ ___('menus.add') }}</span> </a>
                        @endif
                    </div>                    
                </div>

                <div class="card-body">
                    <!-- filtering -->
                    <div id="collapseFilter" @class(['collapse mb-3', 'show' => request()->hasAny(['customer_name','email','phone','role'])])>
                        <form action="{{ url()->current() }}" method="GET">
                            <div class="form-row">
                                <x-form.input name="customer_name" :value="request('customer_name',old('customer_name'))" />
        
                                <x-form.input name="email" type="email" :value="request('email',old('email'))" />

                                <x-form.input name="phone" type="tel" :value="request('phone',old('phone'))" />
        
                                <x-form.select name="role" :data="$roles->pluck('name','id')->toArray()" :selected="request('role',old('role'))" />
                            </div>
        
                            <x-form.buttons :filter="true" cancelUrl="{{ url()->current() }}" />
                        </form>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-responsive-sm">
                            <thead class="bg">
                                <tr>
                                    <th>{{ ___('label.id') }}</th>
                                    <th>{{ ___('label.name') }}</th>
                                    <th>{{ ___('label.email') }}</th>
                                    <th>{{ ___('label.mobile') }}</th>
                                    <th>{{ ___('label.role') }}</th> 
                                    <th>{{ ___('label.status') }}</th>
                                    <th>{{ ___('label.action') }}</th>
                                </tr>
                            </thead>
                            <tbody>

                                @forelse($users as $customer)
                                <tr id="row_{{ $customer->id }}">
                                    <td>{{ $users->firstItem() + $loop->index }}</td>
                                    <td>
                                        <img loading="lazy" src="{{ getImage($customer->image, 'original') }}" alt="user" class="rounded" width="40" height="40">
                                        {{ $customer->name }}
                                    </td>
                                    <td> {{ $customer->email }}</td>
                                    <td> {{ $customer->phone }}</td>
                                    <td> {{ $customer->role->name }}</td> 
                                    <td>{!! $customer->my_user_status !!}</td>

                                    <td>
                                        <div class="d-inline-flex gap-3 align-items-center">
                                            @if (hasPermission('customer_update'))
                                            <a href="{{ route('customer.edit', $customer->id) }}" class="action-badge badge-success modalBtn" data-target="#dynamic-modal" data-toggle="modal" title="{{ ___('label.edit') }}"><i class="fa fa-edit" aria-hidden="true"></i> </a>
                                            @endif

                                            @if (hasPermission('customer_delete'))
                                            <a class="action-badge badge-danger" title="{{ ___('label.delete') }}" href="{{ route('customer.delete', $customer->id) }}" onclick="tryDelete(event)" data-remove-id="row_{{ $customer->id }}" data-title="{{ ___('label.delete') }}" data-text="{{ ___('alert.this_action_cannot_be_reversed') }}" data-confirm-button-text="{{ ___('label.delete') }}" data-cancel-button-text="{{ ___('label.cancel') }}"> <i class="fa fa-trash"></i></a>
                                            @endif

                                            <a class="action-badge badge-success" title="{{ ___('label.View') }}" href="{{ route('customer.show', $customer->id) }}"> <i class="fa fa-eye"></i></a>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <x-no-data-found :colspan="8" />
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @if (count($users))
                    <x-paginate-show :items="$users" />
                    @endif
                    <!-- pagination component -->
                </div>
            </div>
        </div>

    </div>
</div>
{{-- @include('backend.customer.to_do_proccesing')
@include('backend.customer.to_do_completed') --}}
</div>
@endsection()

@push('scripts')
<script>
    $(document).ready(function() {
        $('#customer_btn').click(function() {
            var id = $(this).data('id');
            $(".modal_customer_id").attr("value", id);
        });
    });

</script>

<script src="{{ asset('backend/js/custom/delete_ajax.js') }}"></script>

@endpush
