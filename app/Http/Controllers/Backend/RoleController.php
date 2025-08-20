<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Schema;
use App\Repositories\Role\RoleInterface;
use App\Http\Requests\Role\StoreRoleRequest;
use App\Http\Requests\Role\UpdateRoleRequest;

class RoleController extends Controller
{
    private $repo;

    function __construct(RoleInterface $repo)
    {
        if (!Schema::hasTable('settings') && !Schema::hasTable('users')) {
            abort(400);
        }

        $this->repo       = $repo;
    }

    public function index()
    {
        $roles = $this->repo->all();

        return view('backend.role.index', compact('roles'));
    }

    public function create()
    {
        $permissions    = $this->repo->permissions();

        return view('backend.role.create', compact('permissions'));
    }

    public function store(StoreRoleRequest $request)
    {
        $result = $this->repo->store($request);

        if ($result['status']) {
            return redirect()->route('role.index')->with('success', $result['message']);
        }
        return back()->with('danger', $result['message']);
    }

    public function edit($id)
    {

        if(in_array($id, [1, 2, 3])){
            abort(403);
        };

        $permissions     = $this->repo->permissions();
        $role            = $this->repo->edit($id);

        return view('backend.role.edit', compact('permissions', 'role'));
    }

    public function update(UpdateRoleRequest $request)
    {
        $result = $this->repo->update($request);

        if ($result['status']) {
            return redirect()->route('role.index')->with('success', $result['message']);
        }
        return back()->with('danger', $result['message']);
    }

    public function delete($id)
    {

        // if($id == 1){
        //     abort(403);
        // };

        if(in_array($id, [1, 2, 3])){
            abort(403);
        };

        $result = $this->repo->delete($id);

        return response()->json($result, $result['status_code']);
    }
}
