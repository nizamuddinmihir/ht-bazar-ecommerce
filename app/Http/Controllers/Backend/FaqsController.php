<?php

namespace App\Http\Controllers\Backend;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Repositories\Faqs\FaqsInterface;
use App\Http\Requests\Faqs\FaqsStoreRequest;
use App\Http\Requests\Faqs\FaqsUpdateRequest;

class FaqsController extends Controller
{
    protected $repo;

    public function __construct(FaqsInterface $repo)
    {
        $this->repo = $repo;
    }

    public function index()
    {
        $all_faqs = $this->repo->all(paginate: settings('paginate_value'));

        return view('backend.faqs.index', compact('all_faqs'));
    }


    public function create()
    {

        return view('backend.faqs.create');
    }

    public function store(FaqsStoreRequest $request)
    {
        $result = $this->repo->store($request);

        if ($result['status']) {
            return redirect()->route('faqs.index')->with('success', $result['message']);
        }
        return back()->with('danger', $result['message'])->withInput();
    }

    public function edit($id)
    {
        $faq          = $this->repo->get($id);
        return view('backend.faqs.edit', compact('faq'));
    }



    public function update(FaqsUpdateRequest $request)
    {
        $result = $this->repo->update($request);
        if ($result['status']) {
            return redirect()->route('faqs.index')->with('success', $result['message']);
        }
        return back()->with('danger', $result['message']);
    }

    public function delete($id)
    {
        $result = $this->repo->delete($id);

        return response()->json($result, $result['status_code']);
    }
}
