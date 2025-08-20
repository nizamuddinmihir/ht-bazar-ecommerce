@extends('backend.partials.master')

@section('title')
    {{ ___('menus.heading_notice') }}
@endsection

@section('maincontent')

    <div class="container-fluid  dashboard-content">
        <div class="row">
            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="page-header">
                    <div class="page-breadcrumb">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="#" class="breadcrumb-link">{{___('label.dashboard')}}</a></li>
                                <li class="breadcrumb-item"><a href="{{ route('header.notice.index') }}" class="breadcrumb-link">{{ ___('header Notice') }}</a></li>
                                <li class="breadcrumb-item"><a href="{{ route('header.notice.index') }}" class="breadcrumb-link">{{ ___('label.list') }}</a></li>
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
                        <h4 class="title-site">{{ ___('menus.heading_notice') }}</h4>

                        @if (hasPermission('heading_notice_create'))
                        <a href="{{ route('header.notice.create') }}" class="j-td-btn"> <i class="icon-plus"></i> <span>{{ ___('menus.add') }}</span> </a>
                        @endif
                    </div>

                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-responsive-sm">
                                <thead class="bg">
                                    <tr>
                                        <th>{{ ___('label.id') }}</th>
                                        <th>{{ ___('label.notice') }}</th>
                                        <th>{{ ___('label.status') }}</th>
                                        <th>{{ ___('label.action') }}</th>
                                    </tr>
                                </thead>
                                <tbody>

                                    @forelse($heading_notice as $key => $headerNotice)
                                        <tr id="row_{{ $headerNotice->id }}">
                                            <td>{{++$key}}</td>
                                            <td> {!!$headerNotice->notice!!}</td>
                                            <td>{!! $headerNotice->my_status !!}</td>
                                            <td>
                                                <div class="d-inline-flex gap-3 align-items-center">
                                                    @if(hasPermission('heading_notice_update') )
                                                    <a href="{{ route('header.notice.edit', $headerNotice->id) }}" title="{{ ___('label.edit') }}" class="action-badge badge-success"><i class="fa fa-edit" aria-hidden="true"></i> </a>
                                                    @endif

                                                    @if(hasPermission('heading_notice_delete') )
                                                    <a class="action-badge badge-danger" href="{{ route('header.notice.delete', $headerNotice->id) }}" title="{{ ___('label.delete') }}" onclick="tryDelete(event)" data-remove-id="row_{{ $headerNotice->id }}" data-title="{{___('label.delete')}}" data-text="{{___('alert.this_action_cannot_be_reversed')}}" data-confirm-button-text="{{___('label.delete')}}" data-cancel-button-text="{{___('label.cancel')}}"> <i class="fa fa-trash"></i> </a>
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
                        @if(count($heading_notice))
                            <x-paginate-show :items="$heading_notice" />
                        @endif
                        <!-- pagination component -->
                    </div>
                </div>
            </div>

        </div>
    </div>


@endsection()

@push('scripts')
<script>
    $(document).ready(function() {
        $('#headerNotice_btn').click(function() {
            var id = $(this).data('id');
            $(".modal_headerNotice_id").attr("value", id);
        });
    });

</script>

<script src="{{ asset('backend/js/custom/delete_ajax.js') }}"></script>

@endpush
