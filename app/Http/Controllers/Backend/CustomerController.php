<?php

namespace App\Http\Controllers\Backend;

use App\Models\Role;
use App\Models\User;
use App\Enums\FixedRole;
use App\Enums\OrderStatus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Backend\OrderProduct;
use App\Repositories\Role\RoleInterface;
use App\Repositories\User\UserInterface;
use App\Http\Requests\Customer\CustomerStoreRequest;
use App\Http\Requests\Customer\CustomerUpdateRequest;

class CustomerController extends Controller
{
    private $repo, $roleRepo;

    public function __construct(UserInterface $repo, RoleInterface $roleRepo)
    {
        $this->repo     = $repo;
        $this->roleRepo = $roleRepo;
    }


    public function index(Request $request)
    {
        $users = User::with('role', 'image', 'nid')
            ->whereHas('role', fn($q) => $q->whereIn('slug', [FixedRole::Customer, FixedRole::Reseller]))
            ->when($request->customer_name, fn($q) => $q->where('name', 'like', '%' . $request->customer_name . '%'))
            ->when($request->email, fn($q) => $q->where('email', 'like', '%' . $request->email . '%'))
            ->when($request->phone, fn($q) => $q->where('phone', 'like', '%' . $request->phone . '%'))
            ->when($request->role, fn($q) => $q->where('role_id', $request->role))
            ->orderByDesc('id')->paginate(settings('paginate_value'));

        $roles = Role::whereIn('slug', [FixedRole::Customer, FixedRole::Reseller])->get(['name', 'id']);

        return view('backend.customer.index', compact('users', 'roles'));
    }

    public function show($id)
    {
        $data = [
            'customer'      => $this->repo->get($id),
            'orderProducts' => OrderProduct::with('productDelivery')->whereHas('order', fn($query) => $query->where('customer_id', $id)->where('status', OrderStatus::Delivered->value))->orderBy('id', 'DESC')->paginate(20),
            'totalExpense'  => OrderProduct::whereHas('order', fn($query) => $query->where('customer_id', $id)->where('status', OrderStatus::Delivered->value))->sum(DB::raw('quantity * price')),
            'totalQuantity' => OrderProduct::whereHas('order', fn($query) => $query->where('customer_id', $id)->where('status', OrderStatus::Delivered->value))->sum('quantity'),
            'totalOrders'   => OrderProduct::whereHas('order', fn($query) => $query->where('customer_id', $id)->where('status', OrderStatus::Delivered->value))->count('id'),
        ];
        
        return view('backend.customer.show', $data);
    }

    public function create()
    {
        $roles = Role::whereIn('slug', [FixedRole::Customer, FixedRole::Reseller])->get(['id', 'name', 'slug']);

        return view('backend.customer.create', compact('roles'));
    }

    public function store(CustomerStoreRequest $request)
    {
        $result = $this->repo->store($request);

        return response()->json($result, $result['status_code']);
    }

    public function edit($id)
    {
        $customer   = $this->repo->get($id);

        $roles      = Role::whereIn('slug', [FixedRole::Customer, FixedRole::Reseller])->get(['id', 'name', 'slug']);

        return view('backend.customer.edit', compact('roles', 'customer'));
    }

    public function update(CustomerUpdateRequest $request)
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
