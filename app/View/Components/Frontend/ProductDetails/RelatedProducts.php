<?php

namespace App\View\Components\Frontend\ProductDetails;

use Closure;
use Illuminate\View\Component;
use Illuminate\Contracts\View\View;
use App\Repositories\Upload\UploadInterface;
use App\Repositories\Product\ProductInterface;

class RelatedProducts extends Component
{
    protected $repo, $upload;

    public function __construct(ProductInterface $repo, UploadInterface $upload)
    {
        $this->repo = $repo;
        $this->upload = $upload;
    } 


    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {

        $products = $this->repo->all(paginate: settings('paginate_value'));

        return view('components.frontend.product-details.related-products', compact('products'));
    }
}
