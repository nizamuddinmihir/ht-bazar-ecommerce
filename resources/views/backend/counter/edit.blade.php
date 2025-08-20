@extends('backend.partials.master')
@section('title')
{{ ___('menus.counter') }} {{ ___('label.edit') }}
@endsection
@section('maincontent')
<div class="container-fluid  dashboard-content">
    <div class="row">
        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
            <div class="page-header">
                <div class="page-breadcrumb">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{route('dashboard')}}" class="breadcrumb-link">{{ ___('label.dashboard') }}</a></li>
                            <li class="breadcrumb-item"><a href="{{route('counter.index')}}" class="breadcrumb-link active">{{ ___('label.counter') }}</a></li>
                            <li class="breadcrumb-item"><a href="" class="breadcrumb-link active">{{ ___('label.edit') }}</a></li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">

            <div class="card">
                <div class="card-body">
                    <div class="form-input-header">
                        <h4 class="title-site"> {{ ___('label.edit') }} {{ ___('menus.counter') }} </h4>
                    </div>
                    <form action="{{ route('counter.update') }}" method="post" enctype="multipart/form-data">
                        @csrf
                        @method('put')

                        <input type="hidden" name="id" value="{{ $counter->id }}">

                        <div class="form-row">
                            <div class="form-group col-md-6 ">
                                <label>{{ ___('label.title') }} <span class="text-danger">*</span></label>
                                <input type="text" placeholder="{{ ___('placeholder.enter_title') }}" class="form-control input-style-1" name="title" value="{{ old('title',$counter->title) }}">
                                @error('title')
                                <small class="pt-1 text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="form-group col-md-6 ">
                                <label>{{ ___('label.position') }} <span class="text-danger">*</span></label>
                                <input type="number" placeholder="{{ ___('placeholder.enter_Position') }}" class="form-control input-style-1" name="position" value="{{ old('position', $counter->position) }}">
                                @error('position')
                                <small class="pt-1 text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="form-group col-md-6 ">
                                <label>{{ ___('label.number') }} <span class="text-danger">*</span></label>
                                <input type="number" placeholder="{{ ___('placeholder.enter_number') }}" class="form-control input-style-1" name="number" value="{{ old('number', $counter->number) }}">
                                @error('number')
                                <small class="pt-1 text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="form-group col-md-6">
                                <label class=" label-style-1" for="status">{{ ___('label.status') }}</label> <span class="text-danger">*</span>
                                <select name="status" class="form-control input-style-1 select2">
                                    @foreach (App\Enums\Status::cases() as $item)
                                    <option value="{{ $item->value }}" @selected(old('status', @$counter->status->value)== $item->value )>{{ ___("label.{$item->name}") }}</option>
                                    @endforeach
                                </select>
                                @error('status')
                                <small class="text-danger mt-1">{{ $message }}</small>
                                @enderror
                            </div>

                        </div>

                        @include('backend.partials.form-buttons', ['cancelRoute' => route('counter.index')])
                        
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>


@endsection
