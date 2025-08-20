<div class="col-lg-12 mb-3">
    <label class="form-label">{{ ___('label.title') }} </label>
    <input type="text" placeholder="{{ ___('placeholder.enter_title') }}" class="form-control" name="title" value="{{ old('title', $section['title']) }}">
    <input type="hidden" class="form-control" name="name[]" value="title">
    @error('title') <p class="text-danger">{{ $message }}</p> @enderror
</div>

<div class="col-lg-12 mb-3">
    <label class="form-label">{{ ___('label.subtitle') }} </label>
    <input type="text" placeholder="{{ ___('placeholder.enter_subtitle') }}" class="form-control" name="subtitle" value="{{ old('subtitle', $section['subtitle']) }}">
    <input type="hidden" class="form-control" name="name[]" value="subtitle">
    @error('subtitle') <p class="text-danger">{{ $message }}</p> @enderror
</div>
