<?php

namespace App\Http\Controllers\Frontend;

use App\Enums\Status;
use Illuminate\Http\Request;
use App\Models\Backend\Product;
use App\Http\Controllers\Controller;
use App\Repositories\Faqs\FaqsInterface;
use Illuminate\Support\Facades\Cache;
use App\Repositories\HowItWork\HowItWorkInterface;
use App\Repositories\Product\Category\CategoryInterface;
use App\Repositories\Widget\WidgetInterface;
use App\Repositories\Product\ProductInterface;
use App\Repositories\ReturnPolicy\ReturnPolicyInterface;
use App\Repositories\SlidingNotice\SlidingNoticeInterface;
use App\Repositories\SocialIcon\SocialIconInterface;

class FrontendController extends Controller
{

    protected $widgetRepo, $categoryRepo, $productRepo, $whyChooseRepo, $policyRepo, $faqRepo, $socialIconRepo, $slidingNoticeRepo;

    public function __construct(WidgetInterface $widgetRepo, CategoryInterface $categoryRepo, ProductInterface $productRepo, HowItWorkInterface $whyChooseRepo, ReturnPolicyInterface $policyRepo, FaqsInterface $faqRepo, SocialIconInterface $socialIconRepo, SlidingNoticeInterface $slidingNoticeRepo)
    {
        $this->widgetRepo       = $widgetRepo;
        $this->productRepo      = $productRepo;
        $this->categoryRepo     = $categoryRepo;
        $this->whyChooseRepo    = $whyChooseRepo;
        $this->policyRepo       = $policyRepo;
        $this->faqRepo          = $faqRepo;
        $this->socialIconRepo   = $socialIconRepo;
        $this->slidingNoticeRepo = $slidingNoticeRepo;
    }

    public function index()
    {
        $categories = $this->categoryRepo->all(status: Status::ACTIVE->value)->take(5);
        $socialIcon = $this->socialIconRepo->all(status: Status::ACTIVE->value)->take(5);
        return view('frontend.index', compact('categories', 'socialIcon'));
    }

    public function contact()
    {
        return view('frontend.contact');
    }


    public function shop(Request $request, $categorySlug = null)
    {
        $query = Product::with('image')
            ->where('status', Status::ACTIVE);

        if ($categorySlug) {
            $query->byCategory($categorySlug);
        }

        $sort_by = $request->input('sort_by', 'manual');

        // Map for sorting options
        $sort_map = [
            'manual'             => ['id', 'desc'],
            'title-ascending'    => ['name', 'asc'],
            'title-descending'   => ['name', 'desc'],
            'price-ascending'    => ['selling_price', 'asc'],
            'price-descending'   => ['selling_price', 'desc'],
            'created-ascending'  => ['created_at', 'asc'],
            'created-descending' => ['created_at', 'desc'],
            'best-selling'       => ['sales_count', 'desc'],
        ];

        // Fallback to 'manual' if invalid input
        if (!array_key_exists($sort_by, $sort_map)) {
            $sort_by = 'manual';
        }

        // Get column and direction
        [$column, $direction] = $sort_map[$sort_by];

        // Ensure direction is either 'asc' or 'desc'
        $direction = in_array(strtolower($direction), ['asc', 'desc']) ? strtolower($direction) : 'desc';

        $query->orderBy($column, $direction);

        // Paginate with query string
        $products = $query->paginate(settings('paginate_value'))->withQueryString();

        return view('frontend.pages.products', compact('products', 'categorySlug'));
    }



    public function productDetails($permalink)
    {
        $product = $this->productRepo->findByPermalink($permalink);

        // Load main image and gallery images
        $product->load('image', 'images.upload');

        $whyChooseUs = $this->whyChooseRepo->all(status: Status::ACTIVE->value);
        $return_policy = $this->policyRepo->all(status: Status::ACTIVE->value);
        $faqs = $this->faqRepo->all(status: Status::ACTIVE->value)->sortBy('position');

        return view('frontend.pages.product-details', compact('product', 'whyChooseUs', 'return_policy', 'faqs'));
    }






    public function productFindByCategory($categorySlug = null)
    {
        $cacheKey = "product-by-category-{$categorySlug}-" . getUserLocation(request()->ip());

        $products =  Cache::remember($cacheKey, now()->addMinutes(10), fn() => Product::with('image')->applyVisibility()->where('status', Status::ACTIVE)->byCategory($categorySlug)->latest()->take(20)->get());

        // Render the product HTML  
        $productHtml = '';
        foreach ($products as $product) {
            $productHtml .= view('components.frontend.product.card-four', ['product' => $product])->render(); // card four only, coz this is used in the home page and its a swiper slider
        }

        return $productHtml;
    }

    public function about()
    {
        return view('frontend.pages.about');
    }
}
