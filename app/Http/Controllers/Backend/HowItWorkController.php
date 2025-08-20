<?php

namespace App\Http\Controllers\Backend;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Repositories\HowItWork\HowItWorkInterface;
use App\Http\Requests\HowItWork\HowItWorkStoreRequest;
use App\Http\Requests\HowItWork\HowItWorkUpdateRequest;

class HowItWorkController extends Controller
{
    protected $repo;

    public function __construct(HowItWorkInterface $repo)
    {
        $this->repo = $repo;
    }


    public function index()
    {
        $whyChooseUs = $this->repo->all(paginate: settings('paginate_value'));

        return view('backend.howitwork.index', compact('whyChooseUs'));
    }


    public function create()
    {

        return view('backend.howitwork.create');
    }

    public function store(HowItWorkStoreRequest $request)
    {
        $result = $this->repo->store($request);

        if ($result['status']) {
            return redirect()->route('choose_us.index')->with('success', $result['message']);
        }
        return back()->with('danger', $result['message'])->withInput();
    }

    public function edit($id)
    {
        $whyChoose          = $this->repo->get($id);
        return view('backend.howitwork.edit', compact('whyChoose'));
    }



    public function update(HowItWorkUpdateRequest $request)
    {
        $result = $this->repo->update($request);
        if ($result['status']) {
            return redirect()->route('choose_us.index')->with('success', $result['message']);
        }
        return back()->with('danger', $result['message']);
    }

    public function delete($id)
    {
        $result = $this->repo->delete($id);

        return response()->json($result, $result['status_code']);
    }
}
