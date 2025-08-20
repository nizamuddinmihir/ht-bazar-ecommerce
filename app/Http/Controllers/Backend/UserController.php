<?php

namespace App\Http\Controllers\Backend;

use App\Models\Role;
use App\Models\User;
use App\Enums\Status;
use App\Enums\FixedRole;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Repositories\Role\RoleInterface;
use App\Repositories\User\UserInterface;
use App\Http\Requests\User\StoreUserRequest;
use App\Http\Requests\User\UpdateUserRequest;

class UserController extends Controller
{
    private $repo, $roleRepo;

    public function __construct(UserInterface $repo, RoleInterface $roleRepo)
    {
        $this->repo     = $repo;
        $this->roleRepo = $roleRepo;
    }


    public function index()
    {
        $roles = $this->roleRepo->all();

        $users = User::with('role')->whereHas('role', fn($q) => $q->whereNotIn('slug', [FixedRole::Customer, FixedRole::Reseller]))->paginate(settings('paginate_value'));

        return view('backend.user.index', compact('users', 'roles'));
    }

    public function create()
    {
        $roles = Role::whereNotIn('slug', [FixedRole::Customer, FixedRole::Reseller])->get(['name', 'id']);
        return view('backend.user.create', compact('roles'));
    }

    public function store(StoreUserRequest $request)
    {
        $result = $this->repo->store($request);

        if ($result['status']) {
            return redirect()->route('user.index')->with('success', $result['message']);
        }
        return back()->with('danger', $result['message'])->withInput();
    }


    public function edit($id)
    {
        if ($id == 1) {
            abort(403);
        };

        $user         = $this->repo->get($id);

        $roles = Role::whereNotIn('slug', [FixedRole::Customer, FixedRole::Reseller])->get(['name', 'id']);
        return view('backend.user.edit', compact('roles', 'user'));
    }

    public function update(UpdateUserRequest $request)
    {
        $result = $this->repo->update($request);
        if ($result['status']) {
            return redirect()->route('user.index')->with('success', $result['message']);
        }
        return back()->with('danger', $result['message']);
    }


    public function delete($id)
    {
        if ($id == 1) {
            abort(403);
        };

        $result = $this->repo->delete($id);

        return response()->json($result, $result['status_code']);
    }

    //user permissions
    public function permission($id)
    {

        if ($id == 1) {
            abort(403);
        };

        $user        = $this->repo->get($id);
        $permissions = $this->roleRepo->permissions();

        return view('backend.user.permissions', compact('user', 'permissions'));
    }

    public function permissionUpdate(Request $request)
    {
        $result = $this->repo->permissionUpdate($request);
        if ($result['status']) {
            return redirect()->route('user.index')->with('success', $result['message']);
        }
        return redirect()->back()->with('danger', $result['message']);
    }

    public function search()
    {
        $result = $this->repo->search();

        return response()->json($result, $result['status_code']);
    }

    public function noticeUpdate(Request $request)
    {
        $request->validate([
            'id'           => 'required',
            'order_notice' => 'required|boolean'
        ]);

        $result = $this->repo->noticeUpdate($request);

        return response()->json($result, $result['status_code']);
    }

    public function acceptPolicies(Request $request)
    {
        $request->validate(['accept_policies' => 'required|boolean',]);

        $result = $this->repo->acceptPolicies($request);

        return response()->json($result, $result['status_code']); 
    }
}
