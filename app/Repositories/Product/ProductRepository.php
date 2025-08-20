<?php

namespace App\Repositories\Product;

use App\Enums\ImageSize;
use App\Enums\Status;
use Illuminate\Support\Str;
use App\Models\Backend\Product;
use App\Traits\ReturnFormatTrait;
use Illuminate\Support\Facades\DB;
use App\Repositories\Upload\UploadInterface;

class ProductRepository implements ProductInterface
{
    use ReturnFormatTrait;

    protected $model, $upload;

    public function __construct(Product $model, UploadInterface $upload)
    {
        $this->model  = $model;
        $this->upload = $upload;
    }

    public function all(?int $paginate = null, ?bool $status = true, bool $applyVisibility = false)
    {
        $query = $this->model::query()->with('image', 'category', 'subCategory');

        if ($status !== null) {
            $query->where('status', $status);
        }

        if (!empty(request(['q', 'product_name']))) {
            $query->where(function ($q) {
                foreach (request(['q', 'product_name']) as $keyword) {
                    if (empty($keyword)) continue;
                    $q->orWhere('name', 'LIKE', "%" . $keyword . "%");
                }
            });
        }

        if (request('product_type'))    $query->where('product_type', request('product_type'));
        if (request('category_id'))     $query->where('category_id', request('category_id'));
        if (request('sub_category_id')) $query->where('sub_category_id', request('sub_category_id'));

        if (request('category')) {
            $query->whereHas(
                'category',
                fn($q) => $q->whereAny(['id', 'slug'], request('category'))
            );
        }

        // ✅ Safe sorting
        $sortBy = strtolower(request('sort_by', 'desc'));
        $sortBy = in_array($sortBy, ['asc', 'desc']) ? $sortBy : 'desc';

        $orderBy = request('order_by', 'id');
        $allowedOrderColumns = ['id', 'name', 'created_at', 'updated_at'];
        $orderBy = in_array($orderBy, $allowedOrderColumns) ? $orderBy : 'id';

        // Sorting
        if (request('orderBy') === 'latest') {
            $query->latest('created_at');
        } elseif (request('orderBy') === 'price') {
            $query->groupBy('products.id')->orderBy('price', $sortBy);
        } else {
            if (request()->route()?->getName() === 'shop') {
                $query->orderBy('name', $sortBy);
            } else {
                $query->orderBy($orderBy, $sortBy);
            }
        }

        return $paginate ? $query->paginate($paginate) : $query->get();
    }

    public function get($id)
    {
        return $this->model::find($id);
    }

    public function findByPermalink(string $permalink)
    {
        return $this->model::where('permalink', $permalink)->firstOrFail();
    }

    /**
     * ✅ CREATE product
     */
    public function store($request)
    {
        try {
            DB::beginTransaction();

            $product = new $this->model();
            $product->name = $request->name;
            $product->permalink = $request->permalink ?: Str::slug($request->name);
            $product->category_id = $request->category;
            $product->sub_category_id = $request->sub_category;
            $product->quantity = $request->quantity ?? 200;
            $product->selling_price = $request->selling_price;
            $product->discount_price = $request->discount_price;
            $product->position = $request->position;
            $product->status = $request->status ?? Status::ACTIVE;
            $product->description = $request->description;
            $product->meta_title = $request->meta_title;
            $product->meta_tags = $request->meta_tags;
            $product->seo_keywords = $request->seo_keywords;
            $product->meta_description = $request->meta_description;

            // Handle images
            if ($request->hasFile('image')) {
                $images = $request->file('image');
                $gallery = [];

                foreach ($images as $key => $file) {
                    $path = $file->store('products', 'public'); // Save in storage/app/public/products

                    if ($key === 0) {
                        $product->image = $path; // Main image
                    } else {
                        $gallery[] = $path; // Gallery images
                    }
                }

                $product->gallery = $gallery; // JSON column
            }

            $product->save();
            DB::commit();

            return $this->responseWithSuccess(___('alert.successfully_created'));
        } catch (\Throwable $th) {
            DB::rollback();
            return $this->responseWithError(___('alert.something_went_wrong'));
        }
    }


    /**
     * ✅ UPDATE product
     */
    public function update($request, $id)
    {
        try {
            DB::beginTransaction();

            $product = $this->model::findOrFail($id);

            $product->name               = $request->name;
            $product->permalink          = $request->permalink != "" ? Str::slug($request->permalink) : Str::slug($request->name);
            $product->category_id        = $request->category;
            $product->sub_category_id    = $request->sub_category;
            $product->quantity           = $request->quantity ?? 200;
            $product->selling_price      = $request->selling_price;
            $product->discount_price     = $request->discount_price;
            $product->position           = $request->position;
            $product->status             = $request->status;
            $product->short_description  = $request->short_description;
            $product->description        = $request->description;
            $product->additional_information = $request->additional_information;

            // SEO
            $product->meta_title         = $request->meta_title;
            $product->meta_tags          = $request->meta_tags;
            $product->seo_keywords       = $request->seo_keywords;
            $product->meta_description   = $request->meta_description;

            // ✅ Handle images
            if ($request->hasFile('image')) {
                $images = $request->file('image');

                foreach ($images as $key => $file) {
                    if ($key == 0) {
                        // Main image replace
                        $product->image_id = $this->upload->uploadImage(
                            $file,
                            'products/',
                            Product::IMAGE_SIZES,
                            $product->image_id
                        );
                        $product->og_image = $this->upload->uploadImage(
                            $file,
                            'products/',
                            [ImageSize::IMAGE_1200x630],
                            $product->og_image
                        );
                    } else {
                        // Add gallery images
                        $uploadId = $this->upload->uploadImage($file, 'products/', Product::IMAGE_SIZES);
                        $product->images()->create([
                            'upload_id' => $uploadId,
                        ]);
                    }
                }
            }

            $product->save();
            DB::commit();

            return $this->responseWithSuccess(___('alert.successfully_updated'));
        } catch (\Throwable $th) {
            DB::rollback();
            return $this->responseWithError(___('alert.something_went_wrong'));
        }
    }

    public function delete($id)
    {
        try {
            $product  = $this->model::find($id);
            $product?->delete();

            return $this->responseWithSuccess(___('alert.successfully_deleted'));
        } catch (\Throwable $th) {
            return $this->responseWithError(___('alert.something_went_wrong'), [], 200);
        }
    }

    public function renewNoticeUpdate($request)
    {
        try {
            $product  = $this->model::find($request->id);
            $product->renew_notice = $request->renew_notice;
            $product->save();

            return $this->responseWithSuccess(___('alert.successfully_updated'));
        } catch (\Throwable $th) {
            return $this->responseWithError(___('alert.something_went_wrong'), [], 200);
        }
    }

    public function search()
    {
        $query = $this->model::query();
        $query->where('status', Status::ACTIVE);

        $query->when(
            request('search'),
            fn($q) =>
            $q->whereAny(['name', 'short_description', 'description'], 'like', '%' . request('search') . '%')
        );

        $query->when(request('category'), fn($q) => $q->where('category_id', request('category')));

        $query->orderBy('name', 'asc');
        $query->select(['id', 'name', 'category_id']);

        $isSelect2  = request('select2') !== null;
        $perPage    = request('paginate', settings('paginate_value'));
        $products   = $isSelect2 ? $query->take($perPage)->get() : $query->paginate($perPage);

        if ($products->isEmpty()) {
            return $this->responseWithError(message: ___('alert.no_product_found'), status_code: 404);
        }

        if ($isSelect2) {
            $products = $products->map(fn($item) => ['id' => $item->id, 'text' => $item->name]);
        }

        return $this->responseWithSuccess(data: $products);
    }
}
