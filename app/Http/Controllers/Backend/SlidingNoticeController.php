<?php

namespace App\Http\Controllers\Backend;

use App\Models\User;
use App\Enums\FixedRole;
use App\Http\Controllers\Controller;
use App\Repositories\SlidingNotice\SlidingNoticeInterface;
use App\Http\Requests\SlidingNotice\SlidingNoticeStoreRequest;
use App\Http\Requests\SlidingNotice\SlidingNoticeUpdateRequest;

class SlidingNoticeController extends Controller
{

    protected $repo;

    public function __construct(SlidingNoticeInterface $repo)
    {
        $this->repo = $repo;
    }


    public function HeaderNotice()
    {

        $heading_notice = $this->repo->all(paginate: settings('paginate_value'));

        return view("backend.sliding-notice.index", compact("heading_notice"));
    }

    public function create()
    {

        return view('backend.sliding-notice.create');
    }

    public function store(SlidingNoticeStoreRequest $request)
    {
        $result = $this->repo->store($request);

        if ($result['status']) {
            return redirect()->route('header.notice.index')->with('success', $result['message']);
        }
        return back()->with('danger', $result['message'])->withInput();
    }

    public function edit($id)
    {
        $customers = User::whereHas('role', fn($q) => $q->whereIn('slug', [FixedRole::Customer, FixedRole::Reseller]))->get();
        $sliding_notice          = $this->repo->get($id);

        return view('backend.sliding-notice.edit', compact('sliding_notice', 'customers'));
    }

    public function update(SlidingNoticeUpdateRequest $request)
    {
        $result = $this->repo->update($request);
        if ($result['status']) {
            return redirect()->route('header.notice.index')->with('success', $result['message']);
        }
        return back()->with('danger', $result['message']);
    }

    public function delete($id)
    {
        $result = $this->repo->delete($id);

        return response()->json($result, $result['status_code']);
    }
}
