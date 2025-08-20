<?php

namespace App\Repositories\HowItWork;

use App\Enums\Status;
use App\Models\Backend\HowItWork;
use App\Traits\ReturnFormatTrait;
use App\Repositories\HowItWork\HowItWorkInterface;

class HowItWorkRepository implements HowItWorkInterface
{

    use ReturnFormatTrait;

    protected $model;

    public function __construct(HowItWork $model)
    {
        $this->model  = $model;
    }

    public function all(int $paginate = null, int $status = null)
    {
        $query = $this->model::query();

        if ($status !== null) {
            $query->where('status', $status);
        }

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
            $howitwork               = new $this->model;
            $howitwork->description  = $request->description;
            $howitwork->status       = $request->status;
            $howitwork->save();

            return $this->responseWithSuccess(___('alert.successfully_added'));
        } catch (\Throwable $th) {
            return $this->responseWithError(___('alert.something_went_wrong'));
        }
    }

    public function update($request)
    {
        try {


            $howitwork               = $this->model::findOrFail($request->id);
            $howitwork->description  = $request->description;
            $howitwork->status       = $request->status;
            $howitwork->save();

            return $this->responseWithSuccess(___('alert.successfully_added'));
        } catch (\Throwable $th) {
            return $this->responseWithError(___('alert.something_went_wrong'));
        }
    }


    public function delete($id)
    {
        try {
            $howitwork  = $this->model::find($id);
            $howitwork->delete();

            return $this->responseWithSuccess(___('alert.successfully_deleted'));
        } catch (\Throwable $th) {
            return $this->responseWithError(___('alert.something_went_wrong'));
        }
    }
}
