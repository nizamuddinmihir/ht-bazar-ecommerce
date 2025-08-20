<?php

namespace App\Repositories\Reviews;

use App\Enums\ImageSize;
use App\Models\Backend\Reviews;
use App\Traits\ReturnFormatTrait;
use App\Repositories\Upload\UploadInterface;
use App\Repositories\Reviews\ReviewsInterface;

class ReviewsRepository implements ReviewsInterface
{

    use ReturnFormatTrait;

    protected $model, $upload;

    public function __construct(Reviews $model, UploadInterface $upload)
    {
        $this->model  = $model;
        $this->upload = $upload;
    }

    public function all(int $paginate = null, ?bool $status = true, string $orderBy = 'id', string $sortBy = 'desc')
    {
        $query = $this->model::query()->with('image');

        if ($status !== null) $query->where('status', $status);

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
            $reviews                = new $this->model;
            $reviews->title         = $request->title;
            $reviews->position      = $request->position;
            $reviews->file_id       = $this->upload->uploadImage($request->file_id, 'reviews', [ImageSize::IMAGE_371x250]);
            $reviews->rating        = $request->rating;
            $reviews->remarks       = $request->remarks;
            $reviews->user          = $request->user;
            $reviews->link          = $request->link;
            $reviews->date          = $request->date;
            $reviews->review        = $request->review;
            $reviews->status        = $request->status;
            $reviews->save();

            return $this->responseWithSuccess(___('alert.successfully_added'));
        } catch (\Throwable $th) {
            return $this->responseWithError(___('alert.something_went_wrong'));
        }
    }

    public function update($request)
    {
        try {
            $reviews                = $this->model::findOrFail($request->id);
            $reviews->title         = $request->title;
            $reviews->position      = $request->position;
            $reviews->file_id       = $this->upload->uploadImage($request->file_id, 'reviews', [ImageSize::IMAGE_371x250], $reviews->file_id);
            $reviews->rating        = $request->rating;
            $reviews->remarks       = $request->remarks;
            $reviews->user          = $request->user;
            $reviews->link          = $request->link;
            $reviews->date          = $request->date;
            $reviews->review        = $request->review;
            $reviews->status        = $request->status;
            $reviews->save();

            return $this->responseWithSuccess(___('alert.successfully_added'));
        } catch (\Throwable $th) {
            return $this->responseWithError(___('alert.something_went_wrong'));
        }
    }


    public function delete($id)
    {
        try {
            $reviews  = $this->model::find($id);
            $this->upload->deleteImage($reviews->file_id, 'delete');
            $reviews->delete();

            return $this->responseWithSuccess(___('alert.successfully_deleted'));
        } catch (\Throwable $th) {
            return $this->responseWithError(___('alert.something_went_wrong'));
        }
    }
}
