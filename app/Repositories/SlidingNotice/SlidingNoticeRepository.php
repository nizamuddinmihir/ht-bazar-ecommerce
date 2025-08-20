<?php

namespace App\Repositories\SlidingNotice;

use App\Enums\Status;
use App\Traits\ReturnFormatTrait;
use App\Models\Backend\SlidingNotice;
use App\Repositories\SlidingNotice\SlidingNoticeInterface;

class SlidingNoticeRepository implements SlidingNoticeInterface
{

    use ReturnFormatTrait;

    protected $model;

    public function __construct(SlidingNotice $model)
    {
        $this->model  = $model;
    }

    public function all(int $paginate = null, int $status = null)
    {
        $query = $this->model::query()->with('customer');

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
            $header_notice               = new $this->model;
            $header_notice->notice       = $request->notice;
            $header_notice->status       = $request->status;
            $header_notice->save();

            return $this->responseWithSuccess(___('alert.successfully_added'));
        } catch (\Throwable $th) {
            return $this->responseWithError(___('alert.something_went_wrong'));
        }
    }

    public function update($request)
    {
        try {

            $header_notice               = $this->model::findOrFail($request->id);
            $header_notice->notice         = $request->notice;
            $header_notice->status       = $request->status;
            $header_notice->save();

            return $this->responseWithSuccess(___('alert.successfully_added'));
        } catch (\Throwable $th) {
            return $this->responseWithError(___('alert.something_went_wrong'));
        }
    }


    public function delete($id)
    {
        try {
            $sliding_notice  = $this->model::find($id);
            $sliding_notice->delete();

            return $this->responseWithSuccess(___('alert.successfully_deleted'));
        } catch (\Throwable $th) {
            return $this->responseWithError(___('alert.something_went_wrong'));
        }
    }
}
