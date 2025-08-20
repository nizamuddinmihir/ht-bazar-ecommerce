<?php

namespace App\Http\Controllers\Backend\Product;

use App\Http\Controllers\Controller;
use App\Repositories\Product\SubCategory\SubCategoryInterface;
use App\Http\Requests\Product\SubCategory\SubCategoryStoreRequest;
use App\Http\Requests\Product\SubCategory\SubCategoryUpdateRequest;
use App\Repositories\Product\Category\CategoryInterface;

class SubCategoryController extends Controller
{
    protected $repo, $categoryRepo;

    public function __construct(SubCategoryInterface $repo, CategoryInterface $categoryRepo)
    {
        $this->repo = $repo;
        $this->categoryRepo = $categoryRepo;
    }


    public function index()
    {
        $all_subcategory = $this->repo->all(paginate: settings('paginate_value'));

        return view('backend.product.subcategory.index', compact('all_subcategory'));
    }


    public function create()
    {
        $category      = $this->categoryRepo->all();

        return view('backend.product.subcategory.create', compact('category'));
    }

    public function store(SubCategoryStoreRequest $request)
    {
        $result = $this->repo->store($request);

        if ($result['status']) {
            return redirect()->route('subcategory.index')->with('success', $result['message']);
        }
        return back()->with('danger', $result['message'])->withInput();
    }

    public function edit($id)
    {
        $subcategory          = $this->repo->get($id);

        $category      = $this->categoryRepo->all();

        return view('backend.product.subcategory.edit', compact('subcategory', 'category'));
    }



    public function update(SubCategoryUpdateRequest $request)
    {
        $result = $this->repo->update($request);
        if ($result['status']) {
            return redirect()->route('subcategory.index')->with('success', $result['message']);
        }
        return back()->with('danger', $result['message']);
    }

    public function delete($id)
    {
        $result = $this->repo->delete($id);

        return response()->json($result, $result['status_code']);
    }
}
