<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\WidgetRequest;
use App\Repositories\Widget\WidgetInterface;

class WidgetController extends Controller
{
    protected $repo;

    public function __construct(WidgetInterface $repo)
    {
        $this->repo = $repo;
    }

    public function index()
    {
        $widgets = $this->repo->all(paginate: settings('paginate_value'), status: null, orderBy: 'position', sortBy: 'asc');

        return view('backend.widget.index', compact('widgets'));
    }

    public function create()
    {
        return view('backend.widget.create');
    }

    public function store(WidgetRequest $request)
    {
        $result = $this->repo->store($request);
        return response()->json($result, $result['status_code']);
    }

    public function edit($id)
    {
        $widget     = $this->repo->get($id);

        return view('backend.widget.edit', compact('widget'));
    }

    public function update(WidgetRequest $request)
    {
        $result = $this->repo->update($request);
        return response()->json($result, $result['status_code']);
    }

    public function delete($id)
    {
        $result = $this->repo->delete($id);

        return response()->json($result, $result['status_code']);
    }
}
