

<div class="form-group col-md-12 ">
    <label class="form-label">{{ ___('label.title') }} </label>
    <input type="text" placeholder="{{ ___('placeholder.enter_title') }}" class="form-control input-style-1" name="title" value="{{ old('title', $section['title']) }}">
    <input type="hidden" class="form-control input-style-1" name="name[]" value="title">
    @error('title') <p class="text-danger">{{ $message }}</p> @enderror
</div>

<div class="form-group col-md-12 ">
    <label class="form-label">{{ ___('label.description') }} </label>
    <textarea name="description" class="form-control tinymce input-style-1 summernote" rows="10">{{ old('description', $section['description']) }}</textarea>
    <input type="hidden" class="form-control input-style-1" name="name[]" value="description">
    @error('description') <p class="text-danger">{{ $message }}</p> @enderror
</div>
