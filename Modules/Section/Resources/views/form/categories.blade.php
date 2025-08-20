

<div class="form-group col-md-6 ">
    <div class="mb-3 ">
        <label class="form-label">{{ ___('label.section_name') }}</label>
        <input type="text" placeholder="{{ ___('placeholder.enter_section_name') }}" class="form-control input-style-1" name="section_name" value="{{ old('section_name', $section['section_name']) }}">
        <input type="hidden" class="form-control input-style-1" name="name[]" value="section_name">
        @error('section_name') <p class="text-danger">{{ $message }}</p> @enderror
    </div>
</div>

<div class="form-group col-md-6 ">
    <div class="mb-3 ">
        <label class="form-label">{{ ___('label.title') }}</label>
        <input type="text" placeholder="{{ ___('placeholder.enter_title') }}" class="form-control input-style-1" name="title" value="{{ old('title', $section['title']) }}">
        <input type="hidden" class="form-control input-style-1" name="name[]" value="title">
        @error('title') <p class="text-danger">{{ $message }}</p> @enderror
    </div>
</div>

<div class="form-group col-md-6 ">
    <div class="mb-3 ">
        <label class="form-label">{{ ___('label.short_description') }}</label>
        <textarea class="form-control input-style-1" placeholder="{{ ___('placeholder.enter_short_description') }}" name="short_description" >{{  $section['short_description'] }}</textarea>
        <input type="hidden" class="form-control input-style-1" name="name[]" value="short_description">
        @error('short_description') <p class="text-danger">{{ $message }}</p> @enderror
    </div>
</div>
