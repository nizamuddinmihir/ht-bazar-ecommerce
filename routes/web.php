<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\WidgetController;
use App\Http\Controllers\Backend\FaqsController;
use App\Http\Controllers\Backend\TodoController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\Backend\OrderController;
use App\Http\Controllers\Frontend\CartController;
use App\Http\Controllers\Backend\ReviewsController;
use App\Http\Controllers\CustomerInquiryController;
use App\Http\Controllers\Backend\CustomerController;
use App\Http\Controllers\Backend\LanguageController;
use App\Http\Controllers\Backend\DashboardController;
use App\Http\Controllers\Backend\HowItWorkController;
use App\Http\Controllers\Frontend\FrontendController;
use App\Http\Controllers\Backend\SocialIconController;
use App\Http\Controllers\Backend\ActivityLogController;
use App\Http\Controllers\Backend\LoginActivityController;
use App\Http\Controllers\Backend\SlidingNoticeController;
use App\Http\Controllers\Backend\Product\ProductController;
use App\Http\Controllers\Backend\ProductDeliveryController;
use App\Http\Controllers\Backend\Product\CategoryController;
use App\Http\Controllers\Backend\Product\SubCategoryController;
use App\Http\Controllers\Frontend\OrderController as FrontendOrderController;
use App\Http\Controllers\ReturnPolicyController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('cache-clear', function () {
    Artisan::call('optimize:clear');
    return redirect()->back()->with('success', ___('alert.cache_successfully_cleared.'));
})->name('cache.clear');

// Start Frontend

Route::get('stock-migration',                                          [FrontendController::class, 'stockMigration']);


Route::get('/',                                             [FrontendController::class, 'index'])->name('home');
Route::get('contact-us',                                    [FrontendController::class, 'contact'])->name('contact');
Route::get('blogs',                                         [FrontendController::class, 'blog'])->name('blog');
Route::get('blogs-details/{slug}',                          [FrontendController::class, 'blogDetails'])->name('blog.details');
Route::get('about',                                         [FrontendController::class, 'about'])->name('about');
Route::get('review',                                        [FrontendController::class, 'review'])->name('review');
Route::get('shop/{categorySlug?}',                          [FrontendController::class, 'shop'])->name('shop');
Route::get('product/{permalink}', [FrontendController::class, 'productDetails'])->name('product.details');


Route::get('products/find-by-category/{categorySlug}',      [FrontendController::class, 'productFindByCategory'])->name('products.findByCategory');


Route::post('/get-price',                                   [FrontendController::class, 'getPrice']);

Route::post('/cart/store',                                     [CartController::class, 'store'])->name('cart.store');
Route::post('/cart/update',                                    [CartController::class, 'update'])->name('cart.update.quantity');

Route::delete('cart/delete/{id}',                                  [CartController::class, 'delete'])->name('cart.delete');


// order
Route::get('checkout',                                      [FrontendOrderController::class, 'checkout'])->name('checkout');
Route::post('customer/order/store',                         [FrontendOrderController::class, 'orderStore'])->name('customer.order.store');
Route::get('customer/order/complete',                       [FrontendOrderController::class, 'orderComplete'])->name('customer.order.complete')->middleware('web');
Route::post('sslcommerz/customer/order/complete',           [FrontendOrderController::class, 'orderComplete'])->name('sslcommerz.customer.order.complete')->middleware('web');

Route::get('thank-you',                                     [FrontendOrderController::class, 'thankyou'])->name('thank.you')->middleware('web');



Route::controller(FrontendOrderController::class)->group(function () {
    // Route::post('sslcommerz/success', 'success')->name('sslcommerz.success');
    Route::post('sslcommerz/failure', 'failure')->name('sslcommerz.failure');
    Route::post('sslcommerz/cancel', 'cancel')->name('sslcommerz.cancel');
});

// Footer Pages
Route::get('privacy-policy',                                [FrontendOrderController::class, 'privacyPolicy'])->name('privacy.policy');
Route::get('return-refund-policy',                          [FrontendOrderController::class, 'returnRefundPolicy'])->name('return.refund.policy');
Route::get('terms-condition',                               [FrontendOrderController::class, 'termsAndCondition'])->name('terms.and.condition');





Route::group(['middleware' => 'auth'], function () {

    Route::get('/dashboard',                                [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/order-metrics',                  [DashboardController::class, 'orderMetrics'])->name('dashboard.order-metrics');


    // To_do List route
    Route::get('todo/todo_list',                            [TodoController::class, 'index'])->name('todo.index')->middleware('hasPermission:todo_read');
    Route::get('todo/todo_create',                          [TodoController::class, 'create'])->name('todo.create')->middleware('hasPermission:todo_create');
    Route::get('todo/edit/{id}',                            [TodoController::class, 'edit'])->name('todo.edit')->middleware('hasPermission:todo_update');
    Route::post('todo/todo_add',                            [TodoController::class, 'store'])->name('todo.store')->middleware('hasPermission:todo_create');
    Route::put('todo/update',                               [TodoController::class, 'update'])->name('todo.update')->middleware('hasPermission:todo_update');
    Route::delete('todo/delete/{id}',                       [TodoController::class, 'delete'])->name('todo.delete')->middleware('hasPermission:todo_delete');

    // activity-logs
    Route::get('admin/activity-logs',                       [ActivityLogController::class, 'index'])->name('activity.logs.index')->middleware('hasPermission:activity_logs_read');
    Route::get('admin/activity-logs/view/{id}',             [ActivityLogController::class, 'view'])->name('activity.logs.view')->middleware('hasPermission:activity_logs_read');

    // login activity logs
    Route::get('admin/login-activity/index',                [LoginActivityController::class, 'index'])->name('login.activity.index')->middleware('hasPermission:login_activity_read');


    //multiple app-language mange  
    Route::get('app-language/index',                        [LanguageController::class, 'index'])->name('language.index')->middleware('hasPermission:language_read');
    Route::get('app-language/create',                       [LanguageController::class, 'create'])->name('language.create')->middleware('hasPermission:language_create');
    Route::post('app-language/store',                       [LanguageController::class, 'store'])->name('language.store')->middleware('hasPermission:language_create');
    Route::get('app-language/edit/{id}',                    [LanguageController::class, 'edit'])->name('language.edit')->middleware('hasPermission:language_update');
    Route::put('app-language/update',                       [LanguageController::class, 'update'])->name('language.update')->middleware('hasPermission:language_update');
    Route::delete('app-language/delete/{id}',               [LanguageController::class, 'delete'])->name('language.delete')->middleware('hasPermission:language_delete');

    Route::get('app-language/edit/phrase/{id}',             [LanguageController::class, 'editPhrase'])->name('language.edit.phrase')->middleware('hasPermission:language_phrase_update');
    Route::post('app-language/update/phrase',               [LanguageController::class, 'updatePhrase'])->name('language.update.phrase')->middleware('hasPermission:language_phrase_update');
    Route::get('app-language/module/phrase',                [LanguageController::class, 'modulePhrase'])->name('language.module.phrase');
    //end multiple app-language manage

    // route search functionality
    Route::get('search',                                    [SearchController::class, 'search'])->name('search')->middleware('hasPermission:route_search');
    Route::post('search/routes',                            [SearchController::class, 'searchRoute'])->name('search.route')->middleware('hasPermission:route_search');






    // Faqs 
    Route::get('/faqs',                                     [FaqsController::class, 'index'])->name('faqs.index')->middleware('hasPermission:faqs_read');
    Route::get('faqs/create',                               [FaqsController::class, 'create'])->name('faqs.create')->middleware('hasPermission:faqs_create');
    Route::post('faqs/store',                               [FaqsController::class, 'store'])->name('faqs.store')->middleware('hasPermission:faqs_create');
    Route::get('faqs/edit/{id}',                            [FaqsController::class, 'edit'])->name('faqs.edit')->middleware('hasPermission:faqs_update');
    Route::put('faqs/update',                               [FaqsController::class, 'update'])->name('faqs.update')->middleware('hasPermission:faqs_update');
    Route::delete('faqs/delete/{id}',                       [FaqsController::class, 'delete'])->name('faqs.delete')->middleware('hasPermission:faqs_delete');





    // Reviews  
    Route::get('/reviews',                                  [ReviewsController::class, 'index'])->name('reviews.index')->middleware('hasPermission:reviews_read');
    Route::get('reviews/create',                            [ReviewsController::class, 'create'])->name('reviews.create')->middleware('hasPermission:reviews_create');
    Route::post('reviews/store',                            [ReviewsController::class, 'store'])->name('reviews.store')->middleware('hasPermission:reviews_create');
    Route::get('reviews/edit/{id}',                         [ReviewsController::class, 'edit'])->name('reviews.edit')->middleware('hasPermission:reviews_update');
    Route::put('reviews/update',                            [ReviewsController::class, 'update'])->name('reviews.update')->middleware('hasPermission:reviews_update');
    Route::delete('reviews/delete/{id}',                    [ReviewsController::class, 'delete'])->name('reviews.delete')->middleware('hasPermission:reviews_delete');


    // How It Works 
    Route::get('/why-choose-us',                            [HowItWorkController::class, 'index'])->name('choose_us.index')->middleware('hasPermission:why_choose_us_read');
    Route::get('why-choose-us/create',                      [HowItWorkController::class, 'create'])->name('choose_us.create')->middleware('hasPermission:why_choose_us_create');
    Route::post('why-choose-us/store',                      [HowItWorkController::class, 'store'])->name('choose_us.store')->middleware('hasPermission:why_choose_us_create');
    Route::get('why-choose-us/edit/{id}',                   [HowItWorkController::class, 'edit'])->name('choose_us.edit')->middleware('hasPermission:why_choose_us_update');
    Route::put('why-choose-us/update',                      [HowItWorkController::class, 'update'])->name('choose_us.update')->middleware('hasPermission:why_choose_us_update');
    Route::delete('why-choose-us/delete/{id}',              [HowItWorkController::class, 'delete'])->name('choose_us.delete')->middleware('hasPermission:why_choose_us_delete');

    // Return Policy
    Route::get('/return-policy',                            [ReturnPolicyController::class, 'index'])->name('return_policy.index')->middleware('hasPermission:return_policy_read');
    Route::get('return-policy/create',                      [ReturnPolicyController::class, 'create'])->name('return_policy.create')->middleware('hasPermission:return_policy_create');
    Route::post('return-policy/store',                      [ReturnPolicyController::class, 'store'])->name('return_policy.store')->middleware('hasPermission:return_policy_create');
    Route::get('return-policy/edit/{id}',                   [ReturnPolicyController::class, 'edit'])->name('return_policy.edit')->middleware('hasPermission:return_policy_update');
    Route::put('return-policy/update',                      [ReturnPolicyController::class, 'update'])->name('return_policy.update')->middleware('hasPermission:return_policy_update');
    Route::delete('return-policy/delete/{id}',              [ReturnPolicyController::class, 'delete'])->name('return_policy.delete')->middleware('hasPermission:return_policy_delete');


    //Social Media Icons
    Route::get('/socialicon',                               [SocialIconController::class, 'index'])->name('socialicon.index')->middleware('hasPermission:socialicon_read');
    Route::get('socialicon/add',                            [SocialIconController::class, 'create'])->name('socialicon.create')->middleware('hasPermission:socialicon_create');
    Route::post('socialicon/store',                         [SocialIconController::class, 'store'])->name('socialicon.store')->middleware('hasPermission:socialicon_create');
    Route::get('socialicon/update/{id}',                    [SocialIconController::class, 'edit'])->name('socialicon.edit')->middleware('hasPermission:socialicon_update');
    Route::put('socialicon/update',                         [SocialIconController::class, 'update'])->name('socialicon.update')->middleware('hasPermission:socialicon_update');
    Route::delete('socialicon/delete/{id}',                 [SocialIconController::class, 'delete'])->name('socialicon.delete')->middleware('hasPermission:socialicon_delete');


    // Header Notice
    Route::get('header-notice',                            [SlidingNoticeController::class, 'HeaderNotice'])->name('header.notice.index')->middleware('hasPermission:heading_notice_read');
    Route::get('header-notice/add',                        [SlidingNoticeController::class, 'create'])->name('header.notice.create')->middleware('hasPermission:heading_notice_create');
    Route::post('header-notice/store',                     [SlidingNoticeController::class, 'store'])->name('header.notice.store')->middleware('hasPermission:heading_notice_create');
    Route::get('header-notice/update/{id}',                [SlidingNoticeController::class, 'edit'])->name('header.notice.edit')->middleware('hasPermission:heading_notice_update');
    Route::put('header-notice/update',                     [SlidingNoticeController::class, 'update'])->name('header.notice.update')->middleware('hasPermission:heading_notice_update');
    Route::delete('header-notice/delete/{id}',             [SlidingNoticeController::class, 'delete'])->name('header.notice.delete')->middleware('hasPermission:heading_notice_delete');


    //Product Category
    Route::get('/category',                                 [CategoryController::class, 'index'])->name('category.index')->middleware('hasPermission:category_read');
    Route::get('category/add',                              [CategoryController::class, 'create'])->name('category.create')->middleware('hasPermission:category_create');
    Route::post('category/store',                           [CategoryController::class, 'store'])->name('category.store')->middleware('hasPermission:category_create');
    Route::get('category/update/{id}',                      [CategoryController::class, 'edit'])->name('category.edit')->middleware('hasPermission:category_update');
    Route::put('category/update',                           [CategoryController::class, 'update'])->name('category.update')->middleware('hasPermission:category_update');
    Route::delete('category/delete/{id}',                   [CategoryController::class, 'delete'])->name('category.delete')->middleware('hasPermission:category_delete');
    Route::any('/categories/search',                        [CategoryController::class, 'search'])->name('category.search');



    //Product SubCategory
    Route::get('/subcategory',                              [SubCategoryController::class, 'index'])->name('subcategory.index')->middleware('hasPermission:subcategory_read');
    Route::get('subcategory/add',                           [SubCategoryController::class, 'create'])->name('subcategory.create')->middleware('hasPermission:subcategory_create');
    Route::post('subcategory/store',                        [SubCategoryController::class, 'store'])->name('subcategory.store')->middleware('hasPermission:subcategory_create');
    Route::get('subcategory/update/{id}',                   [SubCategoryController::class, 'edit'])->name('subcategory.edit')->middleware('hasPermission:subcategory_update');
    Route::put('subcategory/update',                        [SubCategoryController::class, 'update'])->name('subcategory.update')->middleware('hasPermission:subcategory_update');
    Route::delete('subcategory/delete/{id}',                [SubCategoryController::class, 'delete'])->name('subcategory.delete')->middleware('hasPermission:subcategory_delete');

    //Products
    Route::get('/products',                                 [ProductController::class, 'index'])->name('product.index')->middleware('hasPermission:product_read');
    Route::get('products/create',                           [ProductController::class, 'create'])->name('product.create')->middleware('hasPermission:product_create');
    Route::post('product/store',                            [ProductController::class, 'store'])->name('product.store')->middleware('hasPermission:product_create');
    Route::get('product/update/{id}',                       [ProductController::class, 'edit'])->name('product.edit')->middleware('hasPermission:product_update');
    Route::post('product/update/{id}',                      [ProductController::class, 'update'])->name('product.update')->middleware('hasPermission:product_update');
    Route::delete('product/delete/{id}',                    [ProductController::class, 'delete'])->name('product.delete')->middleware('hasPermission:product_delete');
    Route::any('/products/search',                          [ProductController::class, 'search'])->name('product.search');

    Route::post('product/change-attribute',                 [ProductController::class, 'changeAttribute'])->name('product.add.attribute');
    Route::post('product/change-attribute-values',          [ProductController::class, 'changeAttributeValues'])->name('product.add.attribute');

    Route::post('product/change-category',                  [ProductController::class, 'changeCategory'])->name('product.add.attribute');

    Route::put('product/renew/notice',                     [ProductController::class, 'renewNoticeUpdate'])->name('product.renew.notice')->middleware('hasPermission:product_read');



    // Customer
    Route::get('/customers',                                [CustomerController::class, 'index'])->name('customer.index')->middleware('hasPermission:customer_read');
    Route::get('/customers/view/{id}',                      [CustomerController::class, 'show'])->name('customer.show')->middleware('hasPermission:customer_read');
    Route::get('customer/create',                           [CustomerController::class, 'create'])->name('customer.create')->middleware('hasPermission:customer_create');
    Route::post('customer/store',                           [CustomerController::class, 'store'])->name('customer.store')->middleware('hasPermission:customer_create');
    Route::get('customer/edit/{id}',                        [CustomerController::class, 'edit'])->name('customer.edit')->middleware('hasPermission:customer_update');
    Route::put('customer/update/{id}',                      [CustomerController::class, 'update'])->name('customer.update')->middleware('hasPermission:customer_update');
    Route::delete('customer/delete/{id}',                   [CustomerController::class, 'delete'])->name('customer.delete')->middleware('hasPermission:customer_delete');


    // Orders
    Route::get('/orders',                                   [OrderController::class, 'index'])->name('order.index')->middleware('hasPermission:order_read');
    Route::get('/order/{id}/link-generate',                 [OrderController::class, 'linkGenerate'])->name('order.guest.link.generate')->middleware('hasPermission:order_view_read');
    Route::get('/order/{id}/view',                          [OrderController::class, 'view'])->name('order.view')->middleware('hasPermission:order_view_read');
    Route::get('order/create',                              [OrderController::class, 'create'])->name('order.create')->middleware('hasPermission:order_create');
    Route::post('order/store',                              [OrderController::class, 'store'])->name('order.store')->middleware('hasPermission:order_create');
    Route::get('order/edit/{id}',                           [OrderController::class, 'edit'])->name('order.edit')->middleware('hasPermission:order_update');
    Route::put('order/update',                              [OrderController::class, 'update'])->name('order.update')->middleware('hasPermission:order_update');
    Route::delete('order/delete/{id}',                      [OrderController::class, 'delete'])->name('order.delete')->middleware('hasPermission:order_delete');

    Route::post('order/review-request/{id}',                [OrderController::class, 'orderReviewRequest'])->name('order.review.request')->middleware('hasPermission:order_review_request');

    Route::get('/order/footprint/{id}',                      [OrderController::class, 'footprint'])->name('order.footprint')->middleware('hasPermission:order_view_read');

    Route::get('/order/filter',                             [OrderController::class, 'orderFilter'])->name('order.filter');
    Route::post('order/add-product',                        [OrderController::class, 'addProduct'])->name('order.add.product');
    Route::post('order/change-status/{id}',                 [OrderController::class, 'changeStatus'])->name('order.change.status');
    Route::get('order/change-product/{id}',                 [OrderController::class, 'changeProduct'])->name('getProductPrice');

    Route::post('/notifications/{id}/read',                 [NotificationController::class, 'markAsRead']);
    Route::get('/notifications/more',                       [NotificationController::class, 'getNotifications']);







    // Product delivery
    Route::get('/product-deliveries',                       [ProductDeliveryController::class, 'index'])->name('product.delivery.index')->middleware('hasPermission:product_delivery_read');
    Route::get('product-deliveries/create',                 [ProductDeliveryController::class, 'create'])->name('product.delivery.create')->middleware('hasPermission:product_delivery_create');
    Route::post('product-deliveries/store',                 [ProductDeliveryController::class, 'store'])->name('product.delivery.store')->middleware('hasPermission:product_delivery_create');
    Route::get('product-deliveries/edit/{id}',              [ProductDeliveryController::class, 'edit'])->name('product.delivery.edit')->middleware('hasPermission:product_delivery_update');
    Route::post('product-deliveries/update/{id}',           [ProductDeliveryController::class, 'update'])->name('product.delivery.update')->middleware('hasPermission:product_delivery_update');
    Route::delete('product-deliveries/delete/{id}',         [ProductDeliveryController::class, 'delete'])->name('product.delivery.delete')->middleware('hasPermission:product_delivery_delete');

    Route::get('product-deliveries/get-customer-email',     [ProductDeliveryController::class, 'getCustomerEmail'])->name('product.delivery.get.customer.email')->middleware('hasPermission:product_delivery_create');



    // Customer 


    // Customer Inquiry / Contact us 
    Route::get('inquires-customer',                         [CustomerInquiryController::class, 'index'])->name('customerInquiry.index')->middleware('hasPermission:customer_inquiry_read');
    Route::get('inquires-customer/{id}',                    [CustomerInquiryController::class, 'view'])->name('customerInquiry.view')->middleware('hasPermission:customer_inquiry_read');
    Route::delete('inquires-customer/{id}',                 [CustomerInquiryController::class, 'delete'])->name('customerInquiry.delete')->middleware('hasPermission:customer_inquiry_delete');

    Route::post('inquires-customer',                        [CustomerInquiryController::class, 'store'])->name('customerInquiry.store')->withoutMiddleware('auth');





    // widget 
    Route::get('/widget/index',             [WidgetController::class, 'index'])->name('widget.index');      // ->middleware('hasPermission:widget_read');
    Route::get('/widget/create',            [WidgetController::class, 'create'])->name('widget.create');    // ->middleware('hasPermission:widget_create');
    Route::post('/widget/store',            [WidgetController::class, 'store'])->name('widget.store');      // ->middleware('hasPermission:widget_create');
    Route::get('/widget/edit/{id}',         [WidgetController::class, 'edit'])->name('widget.edit');        // ->middleware('hasPermission:widget_update');
    Route::put('/widget/update/{id}',       [WidgetController::class, 'update'])->name('widget.update');    // ->middleware('hasPermission:widget_update');
    Route::delete('/widget/delete/{id}',    [WidgetController::class, 'delete'])->name('widget.delete');    // ->middleware('hasPermission:widget_delete');

});
