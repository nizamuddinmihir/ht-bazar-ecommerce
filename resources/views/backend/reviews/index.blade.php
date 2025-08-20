@extends('backend.partials.master')
@section('title')
{{ ___('label.reviews') }}
@endsection
@section('maincontent')


<div class="container-fluid  dashboard-content">

    <div class="page-breadcrumb">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#" class="breadcrumb-link">{{___('label.dashboard')}}</a></li>
                <li class="breadcrumb-item"><a href="{{ route('reviews.index') }}" class="breadcrumb-link">{{ ___('label.reviews') }} / {{ ___('label.list') }}</a></li>
            </ol>
        </nav>
    </div>

    <div class="row">
        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
            <div class="card">

                <div class="card-header mb-3">
                    <h4 class="title-site">{{ ___('label.reviews') }}</h4>

                    @if (hasPermission('reviews_create'))
                    <a href="{{ route('reviews.create') }}" class="j-td-btn"> <img loading="lazy" src="{{ asset('backend/icons/icon/plus-white.png') }}" class="jj" alt="no image"> <span>{{ ___('menus.add') }}</span> </a>
                    @endif
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-responsive-sm">
                            <thead class="bg">
                                <tr>
                                    <th>{{ ___('label.id') }}</th>
                                    <th>{{ ___('label.image') }}</th>
                                    <th>{{ ___('label.title') }}</th>
                                    <th>{{ ___('label.position') }}</th>
                                    <th>{{ ___('label.rating') }}</th>
                                    <th>{{ ___('label.remarks') }}</th>
                                    <th>{{ ___('label.user') }}</th>
                                    <th>{{ ___('label.date') }}</th>
                                    <th>{{ ___('label.review') }}/{{ ___('label.link') }}</th>
                                    <th>{{ ___('label.status') }}</th>
                                    <th>{{ ___('label.action') }}</th>
                                </tr>
                            </thead>
                            <tbody>

                                @forelse($reviews as $key => $review)
                                    <tr id="row_{{ $review->id }}">
                                        <td>{{++$key}}</td>
                                        {{-- <td>
                                            <img loading="lazy" src="{{ getImage($review->image,'image_one') }}" alt="user" class="rounded" width="40" height="40">
                                        </td> --}}
                                        <td> {{$review->title}}</td>
                                        <td> {{$review->position}}</td>
                                        <td> {{ @$review->rating?->label() }}</td>
                                        <td> {{$review->remarks}}</td>
                                        <td> {{@$review->user}}</td>
                                        <td> {{dateFormat($review->date)}}</td>
                                        <td> {{$review->review}} <br> {{$review->link}} </td>
                                        <td>{!! $review->my_status !!}</td>
                                        <td>
                                            <div class="input-group">
                                                <div class="input-group-prepend be-addon">

                                                    <div class="d-flex" data-toggle="dropdown">
                                                        <a class="p-2" href="javascript:void()"> <i class="fa fa-ellipsis-v"></i> </a>
                                                    </div>

                                                    <div class="dropdown-menu">

                                                        @if(hasPermission('reviews_update') )
                                                            <a href="{{ route('reviews.edit', $review->id) }}" class="dropdown-item"><i class="fa fa-edit" aria-hidden="true"></i> {{ ___('label.edit') }}</a>
                                                        @endif

                                                        @if(hasPermission('reviews_delete') )
                                                            <a class="dropdown-item" href="{{ route('reviews.delete', $review->id) }}" onclick="tryDelete(event)" data-remove-id="row_{{ $review->id }}" data-title="{{___('label.delete')}}" data-text="{{___('alert.this_action_cannot_be_reversed')}}" data-confirm-button-text="{{___('label.delete')}}" data-cancel-button-text="{{___('label.cancel')}}"> <i class="fa fa-trash"></i> {{ ___('label.delete') }} </a>
                                                        @endif

                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                    <x-no-data-found :colspan="12" />
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @if(count($reviews))
                        <x-paginate-show :items="$reviews" />
                    @endif
                    <!-- pagination component -->
                </div>
            </div>
        </div>

    </div>
</div>
{{-- @include('backend.reviews.to_do_proccesing')
@include('backend.reviews.to_do_completed') --}}
</div>

@endsection()

@push('scripts')
<script>
    $(document).ready(function() {
        $('#reviews_btn').click(function() {
            var id = $(this).data('id');
            $(".modal_reviews_id").attr("value", id);
        });
    });

</script>

<script src="{{ asset('backend/js/custom/delete_ajax.js') }}"></script>

@endpush
