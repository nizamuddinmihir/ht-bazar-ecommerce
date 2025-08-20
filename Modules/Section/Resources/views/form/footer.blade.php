
<div class="col-lg-12 mb-3">
    <label class="form-label">{{ ___('label.description') }} </label>
    <textarea name="description" class="form-control" rows="10">{{ old('description', $section['description']) }}</textarea>
    <input type="hidden" class="form-control input-style-1 summernote" name="name[]" value="description">
    @error('description') <p class="text-danger">{{ $message }}</p> @enderror
</div>
