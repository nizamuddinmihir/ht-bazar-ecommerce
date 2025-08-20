<?php

namespace App\Repositories\CustomerInquiry;

use App\Models\CustomerInquiry;
use App\Traits\ReturnFormatTrait;
use App\Enums\CustomerInquiryStatus;


class CustomerInquiryRepository implements CustomerInquiryInterface
{

    use ReturnFormatTrait;

    protected $model;

    public function __construct(CustomerInquiry $model)
    {
        $this->model  = $model;
    }

    public function all(?int $paginate = null)
    {
        $query = $this->model::query();

        $query->when(request('status'), fn($query) => $query->where('status', request('status')));

        $query->orderBy(request('order_by', 'id'), request('sort_by', 'desc'));

        return  $paginate != null ? $query->paginate($paginate) : $query->get();
    }

    public function find($id)
    {
        return $this->model::find($id);
    }

    public function store($request)
    {
        try {
            $model                  = new $this->model;
            $model->first_name      = $request->first_name;
            $model->last_name       = $request->last_name;
            $model->email           = $request->email;
            $model->phone_number    = $request->phone_number;
            $model->message         = $request->message;
            $model->status          = CustomerInquiryStatus::New;
            $model->save();

            return $this->responseWithSuccess(___('alert.successfully_received'));
        } catch (\Throwable $th) {
            return $this->responseWithError(___('alert.something_went_wrong'));
        }
    }

    public function delete($id)
    {
        try {
            $model  = $this->model::find($id);
            $model->delete();

            return $this->responseWithSuccess(___('alert.successfully_deleted'));
        } catch (\Throwable $th) {
            return $this->responseWithError(___('alert.something_went_wrong'));
        }
    }
}
