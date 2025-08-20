@foreach($attributes as $attribute)
<div class="form-group col-md-12">
    <label class="label-style-1" for="attribute_values-{{$attribute->id}}">{{$attribute->name}} <span class="text-danger">*</span></label>
    <select name="attribute_values[{{$attribute->id}}][]" class="form-control input-style-1 select2 attribute_values" id="attribute_values-{{$attribute->id}}" multiple>
        <option value=""></option>
        @foreach ($attribute->attributeValues ?? [] as $value)
        <option value="{{$value->id}}" @isset($product->attribute_values) {{in_array($value->id, $product->attribute_values[$attribute->id]) ? 'selected':''}} @endisset >{{ $value->name }}</option>
        {{-- <option value="{{str_replace(' ', '-', $value->name)}}" @isset($product->attribute_values) {{in_array($value->name, $product->attribute_values[$attribute->id]) ? 'selected':''}} @endisset >{{ $value->name }}</option> --}}
        @endforeach
    </select>

    <small class="text-danger error-text d-none mt-2" data-error-for="attribute_values.{{$attribute->id}}.0"></small>
</div>
@endforeach
