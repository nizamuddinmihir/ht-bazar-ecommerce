<?php

namespace App\Repositories\SocialIcon;

use App\Models\Backend\SocialIcon;
use App\Traits\ReturnFormatTrait;
use App\Repositories\SocialIcon\SocialIconInterface;

class SocialIconRepository implements SocialIconInterface
{

    use ReturnFormatTrait;

    protected $model;

    public function __construct(SocialIcon $model)
    {
        $this->model  = $model;
    }

    public function all($status = null, ?int $paginate = null)
    {
        $query = $this->model::query();

        if ($status !== null) {
            $query->where('status', $status);
        }

        // Validate sort direction
        $sortBy = strtolower(request('sort_by', 'desc'));
        $sortBy = in_array($sortBy, ['asc', 'desc']) ? $sortBy : 'desc';

        // Validate order column (নিরাপত্তার জন্য)
        $allowedOrderColumns = ['id', 'name', 'created_at', 'updated_at']; // প্রয়োজনমতো বাড়াও
        $orderBy = request('order_by', 'id');
        $orderBy = in_array($orderBy, $allowedOrderColumns) ? $orderBy : 'id';

        $query->orderBy($orderBy, $sortBy);

        return $paginate ? $query->paginate($paginate) : $query->get();
    }


    public function get($id)
    {
        return $this->model::find($id);
    }

    public function store($request)
    {
        try {
            $socialIcon               = new $this->model;
            $socialIcon->title        = $request->title;
            $socialIcon->icon         = $request->icon;
            $socialIcon->link         = $request->link;
            $socialIcon->position     = $request->position;
            $socialIcon->status       = $request->status;
            $socialIcon->save();

            return $this->responseWithSuccess(___('alert.successfully_added'));
        } catch (\Throwable $th) {
            return $this->responseWithError(___('alert.something_went_wrong'));
        }
    }

    public function update($request)
    {
        try {

            // dd($request->all());

            $socialIcon               = $this->model::findOrFail($request->id);
            $socialIcon->title        = $request->title;
            $socialIcon->icon         = $request->icon;
            $socialIcon->link         = $request->link;
            $socialIcon->position     = $request->position;
            $socialIcon->status       = $request->status;
            $socialIcon->save();

            return $this->responseWithSuccess(___('alert.successfully_added'));
        } catch (\Throwable $th) {
            return $this->responseWithError(___('alert.something_went_wrong'));
        }
    }


    public function delete($id)
    {
        try {
            $socialIcon  = $this->model::find($id);
            $socialIcon->delete();

            return $this->responseWithSuccess(___('alert.successfully_deleted'));
        } catch (\Throwable $th) {
            return $this->responseWithError(___('alert.something_went_wrong'));
        }
    }
}
