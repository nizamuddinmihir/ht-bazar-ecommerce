<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class NodataFoundDelivery extends Component
{
    /**
     * Create a new component instance.
     */
    public function __construct(public ?int $colspan = null, private ?string $message = null, private bool $image = true)
    {
        //
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        $data['message']    = $this->message ??  ___('alert.no_data_available');

        if ($this->image) {
            $data['image_url']  = "https://school.onesttech.com/images/no_data.svg";
        }

        return view('components.no-data-found-delivery', $data);
    }
}
