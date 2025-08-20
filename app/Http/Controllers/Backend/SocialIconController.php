<?php

namespace App\Http\Controllers\Backend;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Repositories\SocialIcon\SocialIconInterface;
use App\Http\Requests\SocialIcon\SocialIconStoreRequest;
use App\Http\Requests\SocialIcon\SocialIconUpdateRequest;

class SocialIconController extends Controller
{
    protected $repo;

    public function __construct(SocialIconInterface $repo)
    {
        $this->repo = $repo;
    }


    public function index()
    {
        $all_socialicon = $this->repo->all(paginate: settings('paginate_value'));

        return view('backend.socialicon.index', compact('all_socialicon'));
    }


    public function create()
    {

        return view('backend.socialicon.create');
    }

    public function store(SocialIconStoreRequest $request)
    {
        $result = $this->repo->store($request);

        if ($result['status']) {
            return redirect()->route('socialicon.index')->with('success', $result['message']);
        }
        return back()->with('danger', $result['message'])->withInput();
    }

    public function edit($id)
    {
        $socialicon          = $this->repo->get($id);
        return view('backend.socialicon.edit', compact('socialicon'));
    }



    public function update(SocialIconUpdateRequest $request)
    {
        $result = $this->repo->update($request);
        if ($result['status']) {
            return redirect()->route('socialicon.index')->with('success', $result['message']);
        }
        return back()->with('danger', $result['message']);
    }

    public function delete($id)
    {
        $result = $this->repo->delete($id);

        return response()->json($result, $result['status_code']);
    }
}
