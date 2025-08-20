<?php

namespace App\Http\Controllers\Backend;

use App\Models\User;
use App\Enums\Status;
use App\Http\Controllers\Controller;
use App\Models\Backend\ReviewsCategory;
use App\Repositories\Reviews\ReviewsInterface;
use App\Http\Requests\Reviews\ReviewsStoreRequest;
use App\Http\Requests\Reviews\ReviewsUpdateRequest;

class ReviewsController extends Controller
{
    protected $repo;

    public function __construct(ReviewsInterface $repo)
    {
        $this->repo         = $repo;
    }

    public function index()
    {
        $reviews = $this->repo->all(paginate: settings('paginate_value'), status: null);

        return view('backend.reviews.index', compact('reviews'));
    }

    public function create()
    {
        $users          =   User::where('status', Status::ACTIVE)->get();

        return view('backend.reviews.create', compact('categories', 'users'));
    }

    public function store(ReviewsStoreRequest $request)
    {
        $result = $this->repo->store($request);

        if ($result['status']) {
            return redirect()->route('reviews.index')->with('success', $result['message']);
        }
        return back()->with('danger', $result['message'])->withInput();
    }

    public function edit($id)
    {
        $reviews          = $this->repo->get($id);
        $users            =   User::where('status', Status::ACTIVE)->get();

        return view('backend.reviews.edit', compact('reviews', 'categories', 'users'));
    }

    public function update(ReviewsUpdateRequest $request)
    {
        $result = $this->repo->update($request);
        if ($result['status']) {
            return redirect()->route('reviews.index')->with('success', $result['message']);
        }
        return back()->with('danger', $result['message']);
    }

    public function delete($id)
    {
        $result = $this->repo->delete($id);
        return response()->json($result, $result['status_code']);
    }
}
