<div class="col-lg-6 mb-3">
    <label class="form-label">{{ ___('label.image') }} </label>
    <input type="file" class="form-control" name="image" readonly>
    <input type="hideen" class="d-none form-control" name="name[]" value="image">
    @error('image') <p class="text-danger">{{ $message }}</p> @enderror
</div>
