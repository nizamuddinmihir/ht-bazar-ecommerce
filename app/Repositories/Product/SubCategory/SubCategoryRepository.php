<?php

namespace App\Repositories\Product\SubCategory;

use Illuminate\Support\Str;
use App\Traits\ReturnFormatTrait;
use App\Models\Backend\SubCategory;
use App\Repositories\Product\Category\CategoryInterface;

class SubCategoryRepository implements SubCategoryInterface
{

    use ReturnFormatTrait;

    protected $model, $category_id;

    public function __construct(SubCategory $model, CategoryInterface $category_id)
    {
        $this->model  = $model;
        $this->category_id = $category_id;
    }

    public function all(int $paginate = null)
    {
        $query = $this->model::query()->with('Category');

        $query->orderBy(request('order_by', 'id'), request('sort_by', 'desc'));

        return  $paginate != null ? $query->paginate($paginate) : $query->get();
    }

    public function get($id)
    {
        return $this->model::find($id);
    }

    public function store($request)
    {
        try {
            $subcategory               = new $this->model;
            $subcategory->title        = $request->title;
            $subcategory->slug         = Str::slug($request->title);
            $subcategory->position     = $request->position;
            $subcategory->status       = $request->status;
            $subcategory->category_id  = $request->category_id;

            // seo
            $subcategory->meta_title           = $request->meta_title;
            $subcategory->meta_tags            = $request->meta_tags;
            $subcategory->seo_keywords         = $request->seo_keywords;
            $subcategory->meta_description     = $request->meta_description;

            $subcategory->save();

            return $this->responseWithSuccess(___('alert.successfully_added'));
        } catch (\Throwable $th) {
            return $this->responseWithError(___('alert.something_went_wrong'));
        }
    }

    public function update($request)
    {
        try {
            $subcategory               = $this->model::findOrFail($request->id);
            $subcategory->title        = $request->title;
            $subcategory->slug         = Str::slug($request->title);
            $subcategory->position     = $request->position;
            $subcategory->status       = $request->status;
            $subcategory->category_id  = $request->category_id;

            // seo
            $subcategory->meta_title           = $request->meta_title;
            $subcategory->meta_tags            = $request->meta_tags;
            $subcategory->seo_keywords         = $request->seo_keywords;
            $subcategory->meta_description     = $request->meta_description;

            $subcategory->save();

            return $this->responseWithSuccess(___('alert.successfully_added'));
        } catch (\Throwable $th) {
            return $this->responseWithError(___('alert.something_went_wrong'));
        }
    }


    public function delete($id)
    {
        try {
            $subcategory  = $this->model::find($id);
            $subcategory->delete();

            return $this->responseWithSuccess(___('alert.successfully_deleted'));
        } catch (\Throwable $th) {
            return $this->responseWithError(___('alert.something_went_wrong'));
        }
    }
}
