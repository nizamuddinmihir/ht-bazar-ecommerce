@extends('backend.partials.master')
@section('title')
{{ ___('menus.subcategory') }} {{ ___('label.edit') }}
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
                            <li class="breadcrumb-item"><a href="{{route('subcategory.index')}}" class="breadcrumb-link">{{ ___('label.subcategory') }}</a></li>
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
                        <h4 class="title-site"> {{ ___('label.edit') }} {{ ___('label.subcategory') }} </h4>
                    </div>
                    <form action="{{ route('subcategory.update') }}" method="post" enctype="multipart/form-data">
                        @csrf
                        @method('put')

                        <input type="hidden" name="id" value="{{ $subcategory->id }}">

                        <div class="form-row">
                            <div class="form-group col-md-6 ">
                                <label>{{ ___('label.title') }} <span class="text-danger">*</span></label>
                                <input type="text" placeholder="{{ ___('placeholder.enter_title') }}" class="form-control input-style-1" name="title" value="{{ old('title',$subcategory->title) }}">
                                @error('title') <small class="pt-1 text-danger">{{ $message }}</small> @enderror
                            </div>

                            <div class="form-group col-md-6 ">
                                <label class=" label-style-1" for="name">{{ ___('label.category') }}</label> <span class="text-danger">*</span>
                                <select name="category_id" class="form-control input-style-1 select2">
                                    <option></option>
                                    @foreach ($category as $category)
                                    <option value="{{$category->id}}" {{ ( @$subcategory->category_id ==  $category->id) ? 'selected' : '' }}>{{ $category->title }}</option>
                                    @endforeach
                                </select>
                                @error('category_id') <small class="pt-1 text-danger">{{ $message }}</small> @enderror
                            </div>


                            <div class="form-group col-md-6 ">
                                <label>{{ ___('label.position') }} <span class="text-danger">*</span></label>
                                <input type="number" placeholder="{{ ___('placeholder.enter_Position') }}" class="form-control input-style-1" name="position" value="{{ old('position', $subcategory->position ?? 0) }}">
                                @error('position') <small class="pt-1 text-danger">{{ $message }}</small> @enderror
                            </div>

                            <div class="form-group col-md-6">
                                <label class=" label-style-1" for="status">{{ ___('label.status') }}</label> <span class="text-danger">*</span>
                                <select name="status" class="form-control input-style-1 select2">
                                    @foreach (App\Enums\Status::cases() as $item)
                                    <option value="{{ $item->value }}" @selected(old('status', @$subcategory->status->value)== $item->value )>{{ ___("label.{$item->name}") }}</option>
                                    @endforeach
                                </select>
                                @error('status') <small class="text-danger mt-1">{{ $message }}</small> @enderror
                            </div>

                        </div>

                        {{-- SEO Details --}}
                        <div class="form-input-header mt-4">
                            <h4 class="title-site">{{ ___('label.seo_details') }} </h4>
                        </div>

                        <div class="form-row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>{{ ___('label.meta_title') }} </label>
                                    <input type="text" placeholder="{{ ___('placeholder.enter_meta_title') }}" class="form-control input-style-1" name="meta_title" value="{{ old('meta_title', $subcategory->meta_title) }}"  maxlength="60">
                                </div>
                                <div class="form-group d-none">
                                    <label>{{ ___('label.meta_tags') }} </label>
                                    <input type="text" placeholder="{{ ___('placeholder.enter_meta_tags') }}" class="form-control input-style-1" name="meta_tags" value="{{ old('meta_tags', $subcategory->meta_tags) }}">
                                </div>
                                <div class="form-group">
                                    <label>{{ ___('label.keywords') }} </label>
                                    <input type="text" placeholder="{{ ___('placeholder.enter_seo_keywords') }}" class="form-control input-style-1" name="seo_keywords" value="{{ old('keywords', $subcategory->seo_keywords) }}">
                                </div>
                            </div>
                            <div class="form-group col-md-6 ">
                                <label>{{ ___('label.meta_description') }} </label>
                                <textarea class="form-control input-style-1" name="meta_description" rows="6" placeholder="{{ ___('placeholder.enter_meta_description') }}" maxlength="160">{{ old('keywords', $subcategory->meta_description) }}</textarea>
                            </div>
                        </div>
                        
                        @include('backend.partials.form-buttons', ['cancelRoute' => route('subcategory.index')])
                        
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>


@endsection
