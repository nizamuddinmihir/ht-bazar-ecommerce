@props([
'name' => 'end_date',
'follow' => 'start_date', // the related input to base calculations on
'parent' => '.row', // CSS parent class to scope actions within
'col' => 'col-md-6', // bootstrap column size
'value' => null,
'error-for' => null,
])

@php

$label = str_replace('[]','',$name);

if(!isset($errorFor)) $errorFor = Str::endsWith($name, '[]') ? $name . '.0' : $name; // Prepare error key

@endphp

<div class="form-group {{ $col }} custom-end-date" data-follow="{{ $follow }}" data-parent="{{ $parent }}" data-target="{{ $name }}">
    <div class="d-flex justify-content-between align-items-end mb-2">
        <label class="label-style-1 mb-0">{{ ___("label.{$label}") }}</label>
        <div class="d-flex justify-content-around gap-3">
            <button type="button" class="custom-btn-outline py-1 px-2 end-date-btn" data-value="30">1 Month</button>
            <button type="button" class="custom-btn-outline py-1 px-2 end-date-btn" data-value="90">3 Months</button>
            <button type="button" class="custom-btn-outline py-1 px-2 end-date-btn" data-value="180">6 Months</button>
            <button type="button" class="custom-btn-outline py-1 px-2 end-date-btn" data-value="365">1 Year</button>
            <button type="button" class="custom-btn-outline py-1 px-2 end-date-btn" data-value="1825">Lifetime</button>
        </div>
    </div>

    {{-- User-visible formatted date or days --}}
    <input type="text" class="form-control input-style-1 end-day-amount" placeholder="{{ ___('placeholder.enter_amount_of_day') }}" value="{{ old($name, $value ? dateFormat($value) : null) }}">

    {{-- Hidden real date input for form submission --}}
    <input type="date" name="{{ $name }}" hidden class="d-none" value="{{ old($name, $value) }}">

    {{-- Validation error placeholder --}}
    <small class="text-danger d-none mt-2" data-error-for="{{ $errorFor }}"></small>
</div>


{{--

Basic end date input tied to a start_date input 

<x-form.input-custom-end-date name="end_date" follow="start_date" col="col-md-6" />


.item is the parent wrapper for each form row  

<x-form.input-custom-end-date name="end_date[]" follow="start_date[]" parent=".item"  col="col-md-4" :value="$item->productDelivery->end_date ?? null" />

Custom error key passed explicitly for precise validation mapping
<x-form.input-custom-end-date name="subscription_end[]" follow="subscription_start[]" parent=".row" col="col-sm-12" error-for="subscription_end.2" :value="$subscriptions[2]->end_date ?? null" />

 

Used in a loop where each item has its own start and end date

@foreach($planItems as $index => $item)
<x-form.input-custom-end-date name="plans[{{ $index }}][end_date]" follow="plans[{{ $index }}][start_date]" parent=".plan-row" col="col-lg-6" :value="$item['end_date'] ?? null" />
@endforeach

also need to add this script

<script src="{{ asset('backend/js/custom/_custom_end_date.js')}}"></script>

 --}}