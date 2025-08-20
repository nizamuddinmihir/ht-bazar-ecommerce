<option selected disabled>Select sub category</option>
@foreach ($sub_categories as $sub_category)
<option value="{{ $sub_category->id }}">{{ $sub_category->title }}</option>
@endforeach
