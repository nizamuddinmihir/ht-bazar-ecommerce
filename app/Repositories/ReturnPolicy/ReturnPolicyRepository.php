<?php

namespace App\Repositories\ReturnPolicy;

use App\Models\ReturnPolicy;
use App\Traits\ReturnFormatTrait;
use App\Repositories\ReturnPolicy\ReturnPolicyInterface;

class ReturnPolicyRepository implements ReturnPolicyInterface
{

    use ReturnFormatTrait;

    protected $model;

    public function __construct(ReturnPolicy $model)
    {
        $this->model  = $model;
    }

    public function all(?int $paginate = null, ?int $status = null)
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
            $returnPolicy               = new $this->model;
            $returnPolicy->description  = $request->description;
            $returnPolicy->status       = $request->status;
            $returnPolicy->save();

            return $this->responseWithSuccess(___('alert.successfully_added'));
        } catch (\Throwable $th) {
            return $this->responseWithError(___('alert.something_went_wrong'));
        }
    }

    public function update($request)
    {
        try {


            $returnPolicy               = $this->model::findOrFail($request->id);
            $returnPolicy->description  = $request->description;
            $returnPolicy->status       = $request->status;
            $returnPolicy->save();

            return $this->responseWithSuccess(___('alert.successfully_added'));
        } catch (\Throwable $th) {
            return $this->responseWithError(___('alert.something_went_wrong'));
        }
    }


    public function delete($id)
    {
        try {
            $returnPolicy  = $this->model::find($id);
            $returnPolicy->delete();

            return $this->responseWithSuccess(___('alert.successfully_deleted'));
        } catch (\Throwable $th) {
            return $this->responseWithError(___('alert.something_went_wrong'));
        }
    }
}
