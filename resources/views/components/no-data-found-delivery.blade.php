@if (@$colspan)
<tr>
    <td colspan="{{@$colspan}}" class="text-center gray-color">
        
        <p class="mb-0 text-center">{{ @$message }}</p>
    </td>
</tr>

@else
<div class="text-center gray-color m-3">
    <p class="mb-0 text-center">{{ @$message }}</p>
</div>

@endif
