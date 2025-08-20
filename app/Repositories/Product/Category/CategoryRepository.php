<?php

namespace App\Repositories\Product\Category;

use App\Enums\Status;
use App\Enums\ImageSize;
use Illuminate\Support\Str;
use App\Models\Backend\Category;
use App\Traits\ReturnFormatTrait;
use App\Enums\FixedProductCategory;
use App\Repositories\Upload\UploadInterface;

class CategoryRepository implements CategoryInterface
{

    use ReturnFormatTrait;

    protected $model, $upload;

    public function __construct(Category $model, UploadInterface $upload)
    {
        $this->model    = $model;
        $this->upload   = $upload;
    }

    public function all(?int $paginate = null, ?bool $status = true, string $orderBy = 'id', string $sortBy = 'desc')
    {
        $query = $this->model::query();

        if ($status !== null) $query->where('status', $status);

        $query->with(['subCategories' => fn($q) => $status !== null && $q->where('status', $status)]);

        $query->orderBy($orderBy, $sortBy);

        return  $paginate != null ? $query->paginate($paginate) : $query->get();
    }

    public function get($id)
    {
        return $this->model::find($id);
    }

    public function store($request)
    {
        try {
            $category                       = new $this->model;
            $category->title                = $request->title;
            $category->icon                 = $request->icon;
            $category->slug                 = Str::slug($request->title);

            $count = 1;
            while ($this->model::where('slug', $category->slug)->exists()) {
                $category->slug             = Str::slug($category->title) . '-' . $count++;
            }

            $category->image_id             = $this->upload->uploadImage($request->file('image'), 'category', [ImageSize::IMAGE_219x250]);
            $category->position             = $request->position;
            $category->status               = $request->status;

            // seo
            $category->meta_title           = $request->meta_title;
            $category->meta_tags            = $request->meta_tags;
            $category->seo_keywords         = $request->seo_keywords;
            $category->meta_description     = $request->meta_description;

            $category->save();

            return $this->responseWithSuccess(___('alert.successfully_added'));
        } catch (\Throwable $th) {
            return $this->responseWithError(___('alert.something_went_wrong'));
        }
    }

    public function update($request)
    {
        try {
            $category               = $this->model::findOrFail($request->id);
            $category->title        = $request->title;
            $category->icon         = $request->icon;
            $category->slug         = Str::slug($category->title);

            $count = 1;
            while ($this->model::where('slug', $category->slug)->where('id', '!=', $category->id)->exists()) {
                $category->slug = Str::slug($category->title) . '-' . $count++;
            }

            $category->image_id     = $this->upload->uploadImage($request->file('image'), 'category', [ImageSize::IMAGE_219x250], $category->image_id);
            $category->position     = $request->position;
            $category->status       = $request->status;

            // seo
            $category->meta_title           = $request->meta_title;
            $category->meta_tags            = $request->meta_tags;
            $category->seo_keywords         = $request->seo_keywords;
            $category->meta_description     = $request->meta_description;

            $category->save();

            return $this->responseWithSuccess(___('alert.successfully_added'));
        } catch (\Throwable $th) {
            return $this->responseWithError(___('alert.something_went_wrong'));
        }
    }


    public function delete($id)
    {
        try {
            $category  = $this->model::find($id);
            if ($category->image_id) $this->upload->deleteImage($category->image_id, 'delete');
            $category->delete();
            return $this->responseWithSuccess(___('alert.successfully_deleted'));
        } catch (\Throwable $th) {
            return $this->responseWithError(___('alert.something_went_wrong'));
        }
    }

    public function search()
    {
        $query = $this->model::query();

        $query->where('status', Status::ACTIVE);

        $query->when(request('search'), fn($q) => $q->whereAny(['title', 'slug'], 'like', '%' . request('search') . '%'));

        $query->orderBy('title', 'asc');

        $query->select(['id', 'title']);

        $isSelect2  = request('select2') !== null;

        $perPage    = request('paginate', settings('paginate_value'));

        $categories   = $isSelect2 ? $query->take($perPage)->get() : $query->paginate($perPage);

        if ($categories->isEmpty()) {
            return $this->responseWithError(message: ___('alert.no_category_found'), status_code: 404);
        }

        if ($isSelect2) {
            $categories = $categories->map(fn($item) => ['id' => $item->id, 'text' => $item->title]); // Return the properly formatted array 
        }

        return $this->responseWithSuccess(data: $categories);
    }
}
