<?php

namespace App\Repositories\Faqs;

use App\Traits\ReturnFormatTrait;
use App\Models\FrequentlyAskQuestion;
use App\Repositories\Faqs\FaqsInterface;

class FaqsRepository implements FaqsInterface
{

    use ReturnFormatTrait;

    protected $model;

    public function __construct(FrequentlyAskQuestion $model)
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
            $blog               = new $this->model;
            $blog->question     = $request->question;
            $blog->answer       = $request->answer;
            $blog->position     = $request->position;
            $blog->status       = $request->status;
            $blog->save();

            return $this->responseWithSuccess(___('alert.successfully_added'));
        } catch (\Throwable $th) {
            return $this->responseWithError(___('alert.something_went_wrong'));
        }
    }

    public function update($request)
    {
        try {

            $blog               = $this->model::findOrFail($request->id);
            $blog->question     = $request->question;
            $blog->answer       = $request->answer;
            $blog->position     = $request->position;
            $blog->status       = $request->status;
            $blog->save();

            return $this->responseWithSuccess(___('alert.successfully_added'));
        } catch (\Throwable $th) {
            return $this->responseWithError(___('alert.something_went_wrong'));
        }
    }


    public function delete($id)
    {
        try {
            $blog  = $this->model::find($id);
            $blog->delete();

            return $this->responseWithSuccess(___('alert.successfully_deleted'));
        } catch (\Throwable $th) {
            return $this->responseWithError(___('alert.something_went_wrong'));
        }
    }
}
