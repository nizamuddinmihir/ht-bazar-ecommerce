@if (@$colspan)
    <tr class="border-bottom-0">
        <td colspan="{{$colspan}}" class="text-center gray-color">
            @if(@$image_url) <img loading="lazy" src="{{ @$image_url }}" alt="" class="mb-primary my-3 w-25"> @endif
            <p class="mb-0 text-center">{{ @$message }}</p>
        </td>
    </tr>

    @else
    <div class="text-center gray-color m-3">
        @if(@$image_url) <img loading="lazy" src="{{ $image_url }}" alt="" class="mb-primary my-3 w-25"> @endif
        <p class="mb-0 text-center">{{ @$message }}</p>
    </div>

@endif
