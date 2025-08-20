<?php

namespace Modules\Section\Http\Controllers;

use Illuminate\Http\Request;
use Modules\Section\Enums\Type;
use Illuminate\Routing\Controller;
use Modules\Section\Repositories\SectionInterface;

class SectionController extends Controller
{
    protected $repo;

    public function __construct(SectionInterface $repo)
    {
        $this->repo = $repo;
    }

    public function index()
    {
        return view('section::index');
    }

    public function edit($type)
    {
        abort_if( !Type::tryFrom((int) $type), 403); // Ensure $type is maps to the Enum 

        $typeEnum   = Type::from((int) $type);

        $section    = $this->repo->getFind($type);

        return view('section::edit', compact('section', 'typeEnum'));
    }

    public function update(Request $request)
    {
        $result = $this->repo->update($request);

        if ($result['status']) {
            return redirect()->route('section.index')->with('success', $result['message']);
        }

        return back()->with('danger', $result['message']);
    }
}
