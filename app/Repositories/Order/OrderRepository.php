<?php

namespace App\Repositories\Order;

use App\Models\User;
use App\Enums\SalesBy;
use App\Enums\OrderStatus;
use App\Models\Backend\Order;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class OrderRepository implements OrderInterface
{
    protected $model;

    public function __construct(Order $model)
    {
        $this->model = $model;
    }

    // Store a new order
    public function store(array $data): Order
    {
        try {
            DB::beginTransaction();

            // Guest checkout
            if (!empty($data['guest'])) {
                $namePart = preg_replace('/[^a-zA-Z. _]/', '', strstr($data['email'], '@', true));
                $name     = ucwords(str_replace(['.', '_'], ' ', $namePart));

                $customer = User::firstOrCreate(
                    ['email' => $data['email']],
                    [
                        'name'     => $name,
                        'phone'    => $data['phone'] ?? null,
                        'password' => Hash::make(Str::random(10)),
                    ]
                );

                $data['customer'] = $customer->id;
            }

            $order = new $this->model;

            // Core order info
            $order->customer_id    = $data['customer'] ?? auth()->id();
            $order->total_price    = $data['total_price'] ?? 0;
            $order->ordered_at     = now();
            $order->payment_method = $data['payment_method'] ?? null;
            $order->order_notes    = $data['order_notes'] ?? null;

            // Customer info
            $order->name        = $data['name'] ?? '';
            $order->email       = $data['email'] ?? '';
            $order->phone       = $data['phone'] ?? '';
            $order->address     = $data['address'] ?? '';
            $order->city        = $data['city'] ?? '';
            $order->postal_code = $data['postal_code'] ?? '';

            // Offline payment info
            $order->bkash_number  = $data['bkash_number'] ?? null;
            $order->rocket_number = $data['rocket_number'] ?? null;

            if (($data['payment_method'] ?? '') === 'bkash-offline') {
                $order->transaction_id = $data['bkash_transaction_id'] ?? null;
            } elseif (($data['payment_method'] ?? '') === 'rocket-offline') {
                $order->transaction_id = $data['rocket_transaction_id'] ?? null;
            }

            $order->order_code = generateUniqueOrderCode(10);
            $order->sales_by   = SalesBy::Customer->value;
            $order->status     = OrderStatus::Processing->value;

            $order->save();

            // Attach products
            if (!empty($data['carts'])) {
                foreach ($data['carts'] as $cart) {
                    $product = $cart->product;
                    if ($product) {
                        $order->products()->attach($product->id, [
                            'quantity' => $cart->quantity,
                            'price'    => $product->discount_price ?? $product->selling_price,
                        ]);
                    }
                }
            }

            DB::commit();
            return $order;
        } catch (\Throwable $th) {
            DB::rollBack();
            throw $th;
        }
    }

    public function delete($id)
    {
        try {
            $order = $this->model::findOrFail($id);
            $order->delete();

            return [
                'status'      => true,
                'message'     => ___('alert.successfully_deleted'),
                'status_code' => 200,
            ];
        } catch (\Throwable $th) {
            return [
                'status'      => false,
                'message'     => ___('alert.something_went_wrong'),
                'status_code' => 500,
            ];
        }
    }



    // Empty interface methods
    public function all(?int $paginate = null, ?OrderStatus $status = null, $user_id = null) {}
    public function get($id) {}
    public function update($request) {}
    // public function delete($id) {}
    public function changeStatus($request, $id) {}
    public function orderComplete($request) {}
    public function failure($request) {}
    public function cancel($request) {}
    public function cartSessionRemove() {}
}
