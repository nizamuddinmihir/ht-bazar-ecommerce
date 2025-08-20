<?php

namespace App\Http\Controllers\Backend\Product;

use App\Http\Controllers\Controller;
use App\Repositories\Product\Category\CategoryInterface;
use App\Http\Requests\Product\Category\CategoryStoreRequest;
use App\Http\Requests\Product\Category\CategoryUpdateRequest;

class CategoryController extends Controller
{
    protected $repo;

    public function __construct(CategoryInterface $repo)
    {
        $this->repo = $repo;
    }

    public function index()
    {
        $all_Category = $this->repo->all(paginate: settings('paginate_value'), status: null);

        return view('backend.product.category.index', compact('all_Category'));
    }

    public function create()
    {
        return view('backend.product.category.create');
    }

    public function store(CategoryStoreRequest $request)
    {
        $result = $this->repo->store($request);

        return response()->json($result, $result['status_code']);
    }

    public function edit($id)
    {
        $Category          = $this->repo->get($id);
        return view('backend.product.category.edit', compact('Category'));
    }

    public function update(CategoryUpdateRequest $request)
    {
        $result = $this->repo->update($request);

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
}
