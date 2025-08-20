@extends('backend.partials.master')

@section('title', ___('menus.Customer inquiry') . ' | ' . settings('name'))

@section('maincontent')


<div class="container-fluid  dashboard-content">

    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="breadcrumb-link">{{___('label.dashboard')}}</a></li>
            <li class="breadcrumb-item"><a href="{{ route('customerInquiry.index') }}" class="breadcrumb-link active">{{ ___('menus.Customer inquiry') }} </a></li>
        </ol>
    </nav>

    <div class="card">

        <div class="card-header mb-3">
            <h4 class="title-site">{{ ___('menus.Customer inquiry') }}</h4>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-responsive-sm">
                    <thead class="bg">
                        <tr>
                            <th>{{ ___('label.id') }}</th>
                            <th>{{ ___('label.name') }}</th>
                            <th>{{ ___('label.email') }}</th>
                            <th>{{ ___('label.phone') }}</th>
                            <th>{{ ___('label.message') }}</th>
                            <th>{{ ___('label.date') }}</th>
                            <th>{{ ___('label.status') }}</th>
                            <th>{{ ___('label.action') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($inquiries as $inquiry)
                        <tr id="row_{{ $inquiry->id }}">
                            <td>{{ $loop->iteration }}</td>

                            <td>{{$inquiry->name }} </td>
                            <td>{{$inquiry->email}}</td>
                            <td>{{$inquiry->phone_number}}</td>
                            <td>{{ Str::limit($inquiry->message,100)}}</td>
                            <td>{{ dateFormat($inquiry->created_at) }}</td>
                            <td>{!! $inquiry->status_badge !!}</td>
                            <td>
                                <div class="d-inline-flex gap-3 align-items-center">
                                    <a href="{{ route('customerInquiry.view', ['id' => $inquiry->id]) }}" title="{{ ___('label.view') }}" class="modalBtn action-badge badge-success" data-toggle="modal" data-target="#dynamic-modal" data-modal-size="modal-lg"> <i class="fa fa-eye"></i> </a>

                                    @if(hasPermission('customer_inquiry_delete') )
                                    <a class="action-badge badge-danger" href="{{ route('customerInquiry.delete', $inquiry->id) }}" title="{{ ___('label.delete') }}" onclick="tryDelete(event)" data-remove-id="row_{{ $inquiry->id }}" data-title="{{___('label.delete')}}" data-text="{{___('alert.this_action_cannot_be_reversed')}}" data-confirm-button-text="{{___('label.delete')}}" data-cancel-button-text="{{___('label.cancel')}}"> <i class="fa fa-trash"></i>  </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <x-no-data-found :colspan="8" />
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if(count($inquiries))
            <x-paginate-show :items="$inquiries" />
            @endif

        </div>
    </div>

</div>

@endsection()

@push('scripts')
<script src="{{ asset('backend/js/custom/delete_ajax.js') }}"></script>
@endpush
