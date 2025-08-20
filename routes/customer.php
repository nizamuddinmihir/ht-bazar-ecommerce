<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\Frontend\OrderController;

Route::middleware(['XSS', 'auth'])->prefix('customer')->group(function () {

    Route::get('orders',            [CustomerController::class, 'orders'])->name('customer.orders');
    Route::get('/orders/{id}/view', [CustomerController::class, 'ordersView'])->name('customer.orders.view');

    Route::get('products/active',          [CustomerController::class, 'activeProducts'])->name('customer.products.active');

    // Route::get('products',          [CustomerController::class, 'products'])->name('customer.active.products');
    // Route::get('product/deliveries/{id}',[CustomerController::class, 'productDeliveries'])->name('customer.product.deliveries');

    Route::get('product/delivery/agreement-update/{id}', [CustomerController::class, 'productDeliveryAgreement'])->name('customer.product.delivery.agreement.update');
    
    Route::get('expired/products',  [CustomerController::class, 'expiredProducts'])->name('customer.expired.products');
});



// Guest orders 
Route::middleware(['XSS', 'signed'])->group(function () {
    Route::get('/orders/guest/visit',                           [OrderController::class, 'guestVerify'])->name('orders.guest.verify');
    Route::post('/orders/guest/products',                       [OrderController::class, 'guestProducts'])->name('orders.guest.products');
    // Route::get('/orders/guest/products/{id}/deliveries',        [OrderController::class, 'guestProductDeliveries'])->name('orders.guest.product.deliveries');
    Route::get('/orders/guest/invoice',                         [OrderController::class, 'guestOrderInvoice'])->name('orders.guest.invoice');

    Route::get('customer/product/delivery/view-details/{id}', [CustomerController::class, 'productDeliveryViewDetails'])->name('customer.product.delivery.view.details'); // this route is for both guest and authenticated customer and must be signed route
});
