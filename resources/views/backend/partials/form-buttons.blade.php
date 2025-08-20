<!-- resources/views/backend/partials/form-buttons.blade.php -->
<div class="form-row">
    <div class="form-group col-md-6 j-create-btns">
        <div class="drp-btns">
            <button type="submit" class="j-td-btn"><i class="fa-solid fa-floppy-disk"></i> {{ ___('label.submit') }}</button>
            <a href="{{ $cancelRoute ?? '#' }}" class="j-td-btn btn-red"><i class="fa-solid fa-xmark"></i> <span>{{ ___('label.cancel') }}</span> </a>
        </div>
    </div>
</div>
