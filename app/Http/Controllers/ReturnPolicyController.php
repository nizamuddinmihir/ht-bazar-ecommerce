<?php

namespace App\Http\Controllers;

use App\Repositories\ReturnPolicy\ReturnPolicyInterface;
use App\Http\Requests\ReturnPolicy\ReturnPolicyStoreRequest;
use App\Http\Requests\ReturnPolicy\ReturnPolicyUpdateRequest;

class ReturnPolicyController extends Controller
{
    protected $repo;

    public function __construct(ReturnPolicyInterface $repo,)
    {
        $this->repo           = $repo;
    }

    public function index()
    {
        $policies = $this->repo->all(paginate: settings('paginate_value'));
        return view('backend.return-policy.index', compact('policies'));
    }

    public function create()
    {
        return view('backend.return-policy.create');
    }


    public function store(ReturnPolicyStoreRequest $request)
    {
        $result = $this->repo->store($request);

        if ($result['status']) {
            return redirect()->route('return_policy.index')->with('success', $result['message']);
        }
        return back()->with('danger', $result['message'])->withInput();
    }


    public function edit($id)
    {
        $policy          = $this->repo->get($id);
        return view('backend.return-policy.edit', compact('policy'));
    }



    public function update(ReturnPolicyUpdateRequest $request)
    {
        $result = $this->repo->update($request);
        if ($result['status']) {
            return redirect()->route('return_policy.index')->with('success', $result['message']);
        }
        return back()->with('danger', $result['message']);
    }

    public function delete($id)
    {
        $result = $this->repo->delete($id);

        return response()->json($result, $result['status_code']);
    }
}
