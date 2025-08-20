<?php

namespace App\Http\Controllers\Backend\Product;

use App\Enums\Status;
use Illuminate\Http\Request;
use App\Models\Backend\SubCategory;
use App\Http\Controllers\Controller;
use App\Repositories\Product\ProductInterface;
use App\Http\Requests\Product\ProductStoreRequest;
use App\Http\Requests\Product\ProductUpdateRequest;
use App\Repositories\Product\Category\CategoryInterface;
use App\Repositories\Product\SubCategory\SubCategoryInterface;

class ProductController extends Controller
{
    protected $repo, $categoryRepo, $subcategoryRepo;

    public function __construct(ProductInterface $repo,   CategoryInterface $categoryRepo, SubCategoryInterface $subcategoryRepo)
    {
        $this->repo                 = $repo;
        $this->categoryRepo         = $categoryRepo;
        $this->subcategoryRepo      = $subcategoryRepo;
    }


    public function index(Request $request)
    {

        $products   = $this->repo->all(paginate: settings('paginate_value'), status: null);

        $categories = $this->categoryRepo->all();

        return view('backend.product.index', compact('products', 'categories'));
    }


    public function create()
    {
        $data['category']   = $this->categoryRepo->all(orderBy: 'position', sortBy: 'asc');

        return view('backend.product.create', $data);
    }

    public function store(ProductStoreRequest $request)
    {
        $result = $this->repo->store($request);

        return response()->json($result, $result['status_code']);
    }

    public function edit($id)
    {
        $data['product']            = $this->repo->get($id);

        $data['category']           = $this->categoryRepo->all();
        $data['subCategories']      = SubCategory::where('status', Status::ACTIVE)->where('category_id', $data['product']->category_id)->get();


        // return $data;
        return view('backend.product.edit', $data);
    }



    public function update(ProductUpdateRequest $request, $id)
    {
        $result = $this->repo->update($request, $id);

        return response()->json($result, $result['status_code']);
    }

    public function delete($id)
    {
        $result = $this->repo->delete($id);

        return response()->json($result, $result['status_code']);
    }

    public function search()
    {
        $result = $this->repo->search();

        return response()->json($result, $result['status_code']);
    }


    // public function changeAttribute(Request $request)
    // {
    //     // Process any data from the request
    //     $selectedAttributes = $request->input('attributes'); // Get selected attributes
    //     // Fetch related data based on the selected attributes
    //     $attributes = Attribute::whereIn('id', $selectedAttributes ?? [])->get();

    //     // Return a Blade file with data
    //     return view('backend.product.add-attribute-values', compact('attributes'))->render();
    // }

    // public function changeAttributeValues(Request $request)
    // {
    //     $arrays     = $request->attributes; // Get selected attributes  
    //     $combined   = [''];   // Initialize an array with an empty string

    //     foreach ($request->attribute_values ?? [] as $key => $array) {
    //         $temp = [];
    //         foreach ($combined as $comb) {
    //             foreach ($request->attribute_values[$key] as $value) {
    //                 if ($value != "") {

    //                     if ($comb == "") {
    //                         $temp[] = $value;
    //                     } else {
    //                         $temp[] = $comb . '-' . $value;
    //                     }
    //                 }
    //             }
    //         }
    //         $combined = $temp;
    //     }

    //     // remove '' from $combined
    //     $combined = array_filter($combined);

    //     $combined_attributes = $combined;

    //     // existing variants check & stay
    //     $existing_variants = [];
    //     foreach ($request->variant_ids ?? [] as $key => $value) {
    //         if (in_array($value, $combined_attributes)) {
    //             $existing_variants[] = $value;
    //         }
    //     }

    //     // remove value from combined_attributes which are in existing_variants
    //     $combined_attributes = array_diff($combined_attributes, $existing_variants);


    //     // make attribute names 
    //     $combined_attribute_names = [];
    //     foreach ($combined_attributes as $key_id => $combined_attribute) {
    //         // get array values & query to attributes values table 
    //         $ids = explode('-', $combined_attribute);
    //         $attributeNames = '';
    //         foreach ($ids as $key => $id) {
    //             $attributeValue = AttributeValue::where('id', $id)->first();
    //             if ($attributeValue != "") {

    //                 if ($key == 0) {
    //                     $attributeNames .= $attributeValue->name;
    //                 } else {
    //                     $attributeNames = $attributeNames . '-' . $attributeValue->name;
    //                 }
    //             }
    //         }
    //         $combined_attribute_names[$key_id] = $attributeNames;
    //     }


    //     // dd($combined_attributes, $combined_attribute_names);
    //     // return existing_variants & view file both 
    //     return response()->json(['existing_variants' => $existing_variants, 'view' => view('backend.product.add-variant-sku', compact('combined_attributes', 'combined_attribute_names'))->render()]);
    // }



    public function changeCategory(Request $request)
    {
        $sub_categories = SubCategory::where('category_id', $request->category)->get();

        return view('backend.product.add-sub-categories', compact('sub_categories'))->render();
    }

    //     public function renewNoticeUpdate(Request $request)
    //     {

    //         $result = $this->repo->renewNoticeUpdate($request);

    //         return response()->json($result, $result['status_code']);
    //     }
    // }
}
