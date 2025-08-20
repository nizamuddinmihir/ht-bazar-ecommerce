@extends('backend.partials.master')

@section('title', ___('label.create') . ' | ' . ___('menus.widget') )

@section('maincontent')

<div class="container-fluid  dashboard-content">

    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{route('dashboard')}}" class="breadcrumb-link">{{ ___('label.dashboard') }}</a></li>
            <li class="breadcrumb-item"><a href="{{route('widget.index')}}" class="breadcrumb-link active">{{ ___('menus.widget') }}</a></li>
            <li class="breadcrumb-item"><a href="" class="breadcrumb-link active">{{ ___('label.create') }}</a></li>
        </ol>
    </nav>

    <div class="card">
        <div class="card-body">
            <div class="form-input-header">
                <h4 class="title-site">{{ ___('label.create') }} {{ ___('menus.widget') }} </h4>
            </div>

            <form action="{{ route('widget.store') }}" method="post" enctype="multipart/form-data" onsubmit="submitForm(event)" data-redirect-url="{{ route('widget.index') }}">
                @csrf

                @if(request('type'))
                @php
                $selectedType = request('type');
                if ($selectedType && App\Enums\WidgetType::tryFrom($selectedType)) {
                $widgetEnum = App\Enums\WidgetType::from($selectedType);
                }
                @endphp
                @endif

                <div class="row">

                    <div class="col-md-8">
                        <div class="row"> 
                            @php $type = array_map(fn ($name) => ___("label.{$name}") , array_column(\App\Enums\WidgetType::cases(), 'name', 'value')); @endphp

                            <x-form.select col="col-sm-6" name="type" :data="$type" :required="true" selected="{{ request('type') }}" />

                            <x-form.input col="col-sm-6" name="title" :required="true" value="{{ request('title') }}"/>

                            <x-form.input col="col-sm-6" name="position" type="number" value="0" />

                            <x-form.select-status col="col-sm-6" name="status" :required="true" />
                        </div>
                    </div>

                    <div class="col-md-4">
                        @isset($widgetEnum)
                        <img loading="lazy" src="{{ asset($widgetEnum->demo()) }}" class="w-100" alt="{{ $widgetEnum }}" onerror="this.onerror=null;this.src=`https://placehold.co/300x100?text=No+Image`;">
                        @endisset
                    </div>

                    @isset($widgetEnum)
                        @foreach ($widgetEnum->fields() ?? [] as $field) 

                        @php 
                        $required   = ($field['optional'] ?? false) ? false : true;
                        $isMultiple = $field['multiple'] ?? false;
                        $label      = ___('label.' . $field['name']);
                        $fieldName  = "fields[" . $field['name'] . "]";
                        $fieldName  = $isMultiple ? "{$fieldName}[]" : $fieldName;
                        @endphp

                        @if ($field['type'] == 'select' && isset($field['data_url']))
                        @php
                            $dependentFields = '';
                            if(in_array($field['name'] ,['product','products'])) $dependentFields = "category";
                        @endphp

                        <div @class(['form-group', 'col-sm-6 col-md-4' => !$isMultiple, 'col-12' => $isMultiple])>
                            <label class="label-style-1" for="{{ $fieldName }}">{{ $label }} @if ($required) <span class="text-danger">*</span> @endif</label>
                            <select name="{{ $fieldName }}" @if ($isMultiple) multiple @endif class="form-control input-style-1 search-select2" data-url="{{ $field['data_url'] }}" data-fields="{{ $dependentFields }}" data-placeholder="{{  ___('label.Select ' . $field['name']) }}" data-search-placeholder="Search by name">
                                <option></option>
                            </select>
                            <small class="text-danger error-text d-none mt-2" data-error-for="fields.{{ $field['name'] }}"></small>
                        </div>

                        @elseif ($field['type'] == 'select' && isset($field['options']))
                        <x-form.select col="col-sm-6 col-md-4" name="{{ $fieldName }}" label="{{ $label }}" :data="$field['options']" :multiple="$isMultiple" :required="$required" /> 

                        
                        @elseif ($field['type'] == 'textarea')
                        <x-form.textarea col="col-sm-6 col-md-4" name="{{ $fieldName }}" label="{{ $label }}" :required="$required" />

                        @elseif ($field['type'] == 'file')
                        <x-form.input-file col="col-sm-6 col-md-4" name="{{ $fieldName }}" label="{{ $label }}" :required="$required" /> 

                        @else
                        <x-form.input col="col-sm-6 col-md-4" name="{{ $fieldName }}" label="{{ $label }}" type="{{ $field['type'] }}" :required="$required" />
                        @endif

                        @endforeach 
                    @endisset

                </div>

                <h4>{{ ___('label.Design Settings')}}</h4>
                <div class="row">

                    @foreach (\App\Enums\WidgetType::settingsFields() as $field)
                    @php 
                    $col        = "col-sm-6 col-md-4";
                    $label      = ___('label.' . $field['name']);
                    $fieldName  = "settings[" . $field['name'] . "]";
                    $required   = ($field['optional'] ?? false) ? false : true;

                    $widgetSettingsDefaultValue =  $field['default'] ?? null;
                    @endphp

                    @if ($field['type'] == 'select')
                    <x-form.select :col="$col" name="{{ $fieldName }}" label="{{ $label }}" :data="$field['options'] ?? []" :required="$required" selected="{{ $widgetSettingsDefaultValue }}"/> 

                    @elseif ($field['type'] == 'textarea')
                    <x-form.textarea :col="$col" name="{{ $fieldName }}" label="{{ $label }}" :required="$required" value="{{ $widgetSettingsDefaultValue }}" />

                    @elseif ($field['type'] == 'file')
                    <x-form.input-file :col="$col" name="{{ $fieldName }}" label="{{ $label }}" :required="$required" /> 

                    @else
                    <x-form.input :col="$col" name="{{ $fieldName }}" label="{{ $label }}" type="{{ $field['type'] }}" :required="$required" value="{{ $widgetSettingsDefaultValue }}" />
                    @endif

                    @endforeach

                </div>

                @include('backend.partials.form-buttons', [ 'cancelRoute' => route('widget.index'), ])
            </form>
        </div>
    </div>
</div>

@endsection

@pushOnce('scripts')

<script src="{{ asset('backend/js/custom/widget.js')}}"></script>
<script src="{{ asset('backend/js/custom/submit_form.js')}}"></script>

@endPushOnce
