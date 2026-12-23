<?php

use App\Http\Controllers\Admin\AttributeController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CouponController;
use App\Http\Controllers\Admin\CouponUsageController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ProductImageController;
use App\Http\Controllers\Admin\ProductVariantController;
use App\Http\Controllers\Admin\ShipmentController;
use App\Http\Controllers\Admin\ShipmentHistoryController;
use App\Http\Controllers\Admin\ShipmozoController;
use App\Http\Controllers\Admin\ShippingMethodController;
use App\Http\Controllers\Admin\TelecallerController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\Customer\WishlistController;
use App\Http\Controllers\Frontend\AddressController;
use App\Http\Controllers\Frontend\CheckoutController;
use App\Http\Controllers\Frontend\CustomerAccountController;
use App\Http\Controllers\Frontend\CustomerAuthController;
use App\Http\Controllers\Frontend\CustomerOrderController;
use App\Http\Controllers\Frontend\CustomerProfileController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\OrderConfirmationController;
use App\Http\Controllers\Frontend\OrderController;
use App\Http\Controllers\Frontend\PayUController;
use App\Http\Controllers\Frontend\ProductControllers;
use App\Http\Controllers\Frontend\RazorpayController;
use App\Http\Controllers\Telecaller\AuthController as TelecallerAuthController;
use App\Http\Controllers\Telecaller\CheckoutController as TelecallerCheckoutController;
use App\Http\Controllers\Telecaller\CustomerCallLogController;
use App\Http\Controllers\Telecaller\CustomerController as TelecallerCustomerController;
use App\Http\Controllers\Telecaller\DashboardController as TelecallerDashboardController;

/*
|--------------------------------------------------------------------------
| Frontend Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])
    ->name('home');

Route::get('/categories', [CategoryController::class, 'all_categories'])
    ->name('categories.index');

Route::get('/category/{slug}', [CategoryController::class, 'show'])
    ->name('category.show');

Route::get('/product/{slug}', [ProductControllers::class, 'show'])
    ->name('product.show');

Route::get('/our-story', function () {
    return view('frontend.our-story');
})->name('our-story');

Route::get('/bath-powder-story', function () {
    return view('frontend.bath-powder');
})->name('bath-powder.story');

Route::get('/contact-us', function () {
    return view('frontend.contact');
})->name('contact');

Route::post('/contact-us', [App\Http\Controllers\ContactController::class, 'store'])
    ->name('contact.store');

Route::get('/demo-product', function () {
    return view('frontend.products.show');
})->name('demo.product');

/*
|--------------------------------------------------------------------------
| Cart Routes
|--------------------------------------------------------------------------
*/

Route::post('/cart/add', [CartController::class, 'add'])
    ->name('cart.add');

Route::get('/cart', [CartController::class, 'index'])
    ->name('cart.index');

Route::patch('/cart/update', [CartController::class, 'update'])
    ->name('cart.update');

Route::patch('/cart/update/{key}', [CartController::class, 'update'])
    ->name('cart.update');

Route::delete('/cart/remove/{key}', [CartController::class, 'remove'])
    ->name('cart.remove');

Route::get('/checkout/payment/{token}', [
    TelecallerCheckoutController::class,
    'showPaymentPage',
])->name('checkout.payment.show');

Route::post(
    '/checkout/payment/{token}/razorpay/order',
    [TelecallerCheckoutController::class, 'createRazorpayOrder']
)->name('checkout.payment.razorpay.order');

Route::post(
    '/checkout/payment/{token}/razorpay/verify',
    [TelecallerCheckoutController::class, 'verifyRazorpayPayment']
)->name('checkout.payment.razorpay.verify');

Route::get('/checkout/payment-success/{order}', [
    TelecallerCheckoutController::class,
    'paymentSuccess',
])->name('checkout.payment.success');

/*
|--------------------------------------------------------------------------
| Customer Guest Routes
|--------------------------------------------------------------------------
*/

Route::middleware('guest:customer')->group(function () {

    Route::get('/register', [CustomerAuthController::class, 'showRegister'])
        ->name('customer.register');

    Route::post('/register', [CustomerAuthController::class, 'register'])
        ->name('customer.register.submit');

    Route::get('/login', [CustomerAuthController::class, 'showLogin'])
        ->name('customer.login');

    Route::post('/login', [CustomerAuthController::class, 'login'])
        ->name('customer.login.submit');

    Route::post('/login/send-otp', [
        CustomerAuthController::class,
        'sendOtp',
    ])->name('customer.otp.send');

    Route::post('/login/verify-otp', [
        CustomerAuthController::class,
        'verifyOtp',
    ])->name('customer.otp.verify');

    Route::post('/register/verify-otp', [
        CustomerAuthController::class,
        'verifyRegistrationOtp',
    ])->name('customer.register.verify');

});

/*
|--------------------------------------------------------------------------
| Customer Authenticated Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth:customer')->group(function () {

    Route::get('/my-account', [CustomerProfileController::class, 'index'])
        ->name('customer.profile');

    Route::get('/checkout', [CheckoutController::class, 'index'])
        ->name('checkout.index');

    Route::post('/checkout/apply-coupon', [CheckoutController::class, 'applyCoupon'])
        ->name('checkout.apply-coupon');

    Route::post('/checkout/remove-coupon', [CheckoutController::class, 'removeCoupon'])
        ->name('checkout.remove-coupon');

    Route::post('/checkout/place-order', [OrderController::class, 'store'])
        ->name('checkout.place-order');

    Route::get('/my-account/orders/{orderNumber}', [OrderConfirmationController::class, 'show'])
        ->name('customer.orders.confirmation');

    // Wishlist
    Route::post('/wishlist/{product}', [WishlistController::class, 'store'])
        ->name('wishlist.store');

    Route::delete('/wishlist/{product}', [WishlistController::class, 'destroy'])
        ->name('wishlist.destroy');

    // Razorpay

    Route::post('/razorpay/create/{orderNumber}', [
        RazorpayController::class,
        'createOrder',
    ])->name('razorpay.create');

    Route::post('/razorpay/verify', [
        RazorpayController::class,
        'verifyPayment',
    ])->name('razorpay.verify');

    Route::get('/razorpay/pay/{orderNumber}', [
        RazorpayController::class,
        'showPaymentPage',
    ])->name('razorpay.pay');

    // PayU

    Route::get('/payu/pay/{orderNumber}', [PayUController::class, 'pay'])
        ->name('payu.pay');

});

/*
|--------------------------------------------------------------------------
| Customer Account Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth:customer')
    ->prefix('my-account')
    ->name('customer.')
    ->group(function () {

        // Addresses

        Route::get('/addresses', [AddressController::class, 'index'])
            ->name('addresses.index');

        Route::post('/addresses', [AddressController::class, 'store'])
            ->name('addresses.store');

        Route::put('/addresses/{id}', [AddressController::class, 'update'])
            ->name('addresses.update');

        Route::delete('/addresses/{id}', [AddressController::class, 'destroy'])
            ->name('addresses.destroy');

        Route::patch('/addresses/{id}/default', [AddressController::class, 'setDefault'])
            ->name('addresses.default');

        // Orders

        Route::get('/orders', [
            CustomerOrderController::class,
            'index',
        ])->name('orders.index');

        Route::get('/my-orders/{order}/tracking', [
            CustomerOrderController::class,
            'tracking',
        ])->name('orders.tracking');

        Route::get('/my-orders/{order}', [
            CustomerOrderController::class,
            'show',
        ])->name('orders.show');

        // Customer Account Details

        Route::get('/my-account/details', [
            CustomerAccountController::class,
            'edit',
        ])->name('account.edit');

        Route::put('/my-account/details', [
            CustomerAccountController::class,
            'updateProfile',
        ])->name('account.update');

        Route::put('/my-account/password', [
            CustomerAccountController::class,
            'updatePassword',
        ])->name('account.password.update');

        // Wishlist Routes
        Route::post('/wishlist/{product}', [WishlistController::class, 'store'])
            ->name('wishlist.store');

        Route::delete('/wishlist/{product}', [WishlistController::class, 'destroy'])
            ->name('wishlist.destroy');

        Route::get('/wishlist', [WishlistController::class, 'index'])
            ->name('wishlist.index');

    });

/*
|--------------------------------------------------------------------------
| PayU Public Response Routes
|--------------------------------------------------------------------------
*/

Route::post('/payu/response', [PayUController::class, 'response'])
    ->name('payu.response');

Route::get('/payu/result/{orderNumber}', [PayUController::class, 'result'])
    ->name('payu.result');

/*
|--------------------------------------------------------------------------
| Customer Logout
|--------------------------------------------------------------------------
*/

Route::post('/logout', [CustomerAuthController::class, 'logout'])
    ->middleware('auth:customer')
    ->name('customer.logout');

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Public Admin Login

        Route::get('/login', [AuthController::class, 'showLogin'])
            ->name('login');

        Route::post('/login', [AuthController::class, 'login'])
            ->name('login.submit');

        Route::post('/login/send-otp', [AuthController::class, 'sendOtp'])
            ->name('otp.send');

        Route::post('/login/verify-otp', [AuthController::class, 'verifyOtp'])
            ->name('otp.verify');

        /*
        |--------------------------------------------------------------------------
        | Protected Admin Routes
        |--------------------------------------------------------------------------
        */

        Route::middleware('admin')->group(function () {

            // Dashboard

            Route::get('/dashboard', [DashboardController::class, 'index'])
                ->name('dashboard');

            Route::post('/logout', [AuthController::class, 'logout'])
                ->name('logout');

            // Categories

            Route::resource('categories', CategoryController::class)
                ->except(['show']);

            Route::post('/categories/bulk-upload', [CategoryController::class, 'bulkUpload'])
                ->name('categories.bulk-upload');

            // Products

            Route::get('/products', function () {
                return 'Products module coming soon';
            })->name('products.index');

            Route::resource('products', ProductController::class)
                ->except(['show']);

            // Attributes

            Route::resource('attributes', AttributeController::class)
                ->except(['show']);

            Route::post(
                'attributes/{attribute}/values',
                [AttributeController::class, 'storeValue']
            )->name('attributes.values.store');

            Route::put(
                'attributes/{attribute}/values/{value}',
                [AttributeController::class, 'updateValue']
            )->name('attributes.values.update');

            Route::delete(
                'attributes/{attribute}/values/{value}',
                [AttributeController::class, 'destroyValue']
            )->name('attributes.values.destroy');

            // Brands

            Route::resource('brands', BrandController::class)
                ->except(['show']);

            // Product Variations

            Route::get(
                'product-variants',
                [ProductVariantController::class, 'index']
            )->name('product-variants.index');

            Route::get(
                'products/{product}/variants',
                [ProductVariantController::class, 'manage']
            )->name('products.variants.manage');

            Route::post(
                'products/{product}/variants',
                [ProductVariantController::class, 'store']
            )->name('products.variants.store');

            Route::put(
                'products/{product}/variants/{variant}',
                [ProductVariantController::class, 'update']
            )->name('products.variants.update');

            Route::delete(
                'products/{product}/variants/{variant}',
                [ProductVariantController::class, 'destroy']
            )->name('products.variants.destroy');

            // Product Images

            Route::get('/product-images', [ProductImageController::class, 'index'])
                ->name('product-images.index');

            Route::get('/products/{product}/images', [ProductImageController::class, 'manage'])
                ->name('products.images.manage');

            Route::post('/products/{product}/images', [ProductImageController::class, 'store'])
                ->name('products.images.store');

            Route::put('/products/{product}/images/{image}', [ProductImageController::class, 'update'])
                ->name('products.images.update');

            Route::patch('/products/{product}/images/{image}/primary', [ProductImageController::class, 'setPrimary'])
                ->name('products.images.primary');

            Route::delete('/products/{product}/images/{image}', [ProductImageController::class, 'destroy'])
                ->name('products.images.destroy');

            // Banners

            Route::resource(
                'banners',
                \App\Http\Controllers\Admin\BannerController::class
            )->except(['show']);

            Route::patch(
                'banners/{banner}/toggle-status',
                [\App\Http\Controllers\Admin\BannerController::class, 'toggleStatus']
            )->name('banners.toggle-status');

            // Pages

            Route::resource(
                'pages',
                \App\Http\Controllers\Admin\PageController::class
            )->except(['show']);

            Route::patch(
                'pages/{page}/toggle-status',
                [\App\Http\Controllers\Admin\PageController::class, 'toggleStatus']
            )->name('pages.toggle-status');

            // Blog Categories

            Route::resource(
                'blog-categories',
                \App\Http\Controllers\Admin\BlogCategoryController::class
            )->except(['show']);

            Route::patch(
                'blog-categories/{blogCategory}/toggle-status',
                [\App\Http\Controllers\Admin\BlogCategoryController::class, 'toggleStatus']
            )->name('blog-categories.toggle-status');

            // Orders

            Route::get('/orders', [AdminOrderController::class, 'index'])
                ->name('orders.index');

            Route::get('/orders/{order}', [AdminOrderController::class, 'show'])
                ->name('orders.show');

            Route::patch('/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])
                ->name('orders.update-status');

            Route::post('/orders/{order}/manual-shipping', [
                ShipmozoController::class,
                'storeManualShipping',
            ])->name('orders.manual-shipping');

            Route::post(
                '/orders/{order}/manual-shipping/cancel',
                [ShipmozoController::class, 'cancelManualShipping']
            )->name('orders.manual-shipping.cancel');

            // Shipping Methods

            Route::get('/shipping-methods', [ShippingMethodController::class, 'index'])
                ->name('shipping-methods.index');

            Route::get('/shipping-methods/create', [ShippingMethodController::class, 'create'])
                ->name('shipping-methods.create');

            Route::post('/shipping-methods', [ShippingMethodController::class, 'store'])
                ->name('shipping-methods.store');

            Route::get('/shipping-methods/{shippingMethod}/edit', [ShippingMethodController::class, 'edit'])
                ->name('shipping-methods.edit');

            Route::put('/shipping-methods/{shippingMethod}', [ShippingMethodController::class, 'update'])
                ->name('shipping-methods.update');

            Route::patch('/shipping-methods/{shippingMethod}/toggle-status', [ShippingMethodController::class, 'toggleStatus'])
                ->name('shipping-methods.toggle-status');

            // Shipments

            Route::get('/shipments', [ShipmentController::class, 'index'])
                ->name('shipments.index');

            Route::get('/shipments/create', [ShipmentController::class, 'create'])
                ->name('shipments.create');

            Route::post('/shipments', [ShipmentController::class, 'store'])
                ->name('shipments.store');

            // Coupons

            Route::get('/coupons', [CouponController::class, 'index'])
                ->name('coupons.index');

            Route::get('/coupons/create', [CouponController::class, 'create'])
                ->name('coupons.create');

            Route::post('/coupons', [CouponController::class, 'store'])
                ->name('coupons.store');

            Route::get('/coupons/{coupon}/edit', [CouponController::class, 'edit'])
                ->name('coupons.edit');

            Route::put('/coupons/{coupon}', [CouponController::class, 'update'])
                ->name('coupons.update');

            Route::patch('/coupons/{coupon}/toggle-status', [CouponController::class, 'toggleStatus'])
                ->name('coupons.toggle-status');

            Route::delete('/coupons/{coupon}', [CouponController::class, 'destroy'])
                ->name('coupons.destroy');

            // Coupon Usage

            Route::get('/coupon-usages', [CouponUsageController::class, 'index'])
                ->name('coupon-usages.index');

            // Shipmozo Integration

            Route::post(
                '/orders/{order}/shipmozo/rates',
                [ShipmozoController::class, 'calculateRates']
            )->name('orders.shipmozo.rates');

            Route::post(
                '/orders/{order}/shipmozo/push',
                [ShipmozoController::class, 'pushOrder']
            )->name('orders.shipmozo.push');

            Route::post(
                '/orders/{order}/shipmozo/assign',
                [ShipmozoController::class, 'assignCourier']
            )->name('orders.shipmozo.assign');

            Route::post(
                '/orders/{order}/shipmozo/cancel',
                [ShipmozoController::class, 'cancelShipment']
            )->name('orders.shipmozo.cancel');

            // Shipment History and Labels

            Route::get(
                '/shipments/{shipment}/history',
                [ShipmentHistoryController::class, 'show']
            )->name('shipments.history');

            Route::get(
                '/shipments/{shipment}/label',
                [ShipmozoController::class, 'printLabel']
            )->name('shipments.label');

            /*
            |--------------------------------------------------------------------------
            | TCAF - Telecaller, Customer & Affiliate Framework
            |--------------------------------------------------------------------------
            |
            | Customer management routes will be added here.
            |
            */

            Route::get('/customers', [CustomerController::class, 'index'])
                ->name('customers.index');
            Route::get('/customers/{customer}', [CustomerController::class, 'show'])
                ->name('customers.show');

            Route::resource('telecallers', TelecallerController::class)
                ->except(['show', 'destroy']);

            Route::patch(
                'telecallers/{telecaller}/toggle-status',
                [TelecallerController::class, 'toggleStatus']
            )->name('telecallers.toggle-status');

        });

    });

// Telecaller Authentication and Dashboard
Route::prefix('telecaller')
    ->name('telecaller.')
    ->group(function () {

        Route::get('/login', [TelecallerAuthController::class, 'showLogin'])
            ->name('login');

        Route::post('/login', [TelecallerAuthController::class, 'login'])
            ->name('login.submit');

        Route::post('/logout', [TelecallerAuthController::class, 'logout'])
            ->middleware('telecaller')
            ->name('logout');

        Route::post('/login/send-otp', [
            TelecallerAuthController::class,
            'sendOtp',
        ])->name('otp.send');

        Route::post('/login/verify-otp', [
            TelecallerAuthController::class,
            'verifyOtp',
        ])->name('otp.verify');

        Route::middleware('telecaller')->group(function () {

            Route::get('/dashboard', [TelecallerDashboardController::class, 'index'])
                ->name('dashboard');

            // Customer Management
            Route::get('/customers', [TelecallerCustomerController::class, 'index'])
                ->name('customers.index');

// Customer Cart
            Route::get('/customers/{customer}/cart', [TelecallerCustomerController::class, 'cart'])
                ->name('customers.cart');

// Customer Wishlist
            Route::get('/customers/{customer}/wishlist', [TelecallerCustomerController::class, 'wishlist'])
                ->name('customers.wishlist');

// Customer Orders
            Route::get('/customers/{customer}/orders', [TelecallerCustomerController::class, 'orders'])
                ->name('customers.orders');

// Customer Addresses
            Route::get('/customers/{customer}/addresses', [TelecallerCustomerController::class, 'addresses'])
                ->name('customers.addresses');

// Customer Details
            Route::get('/customers/{customer}', [TelecallerCustomerController::class, 'show'])
                ->name('customers.show');

            Route::post('/customers/{customer}/addresses', [TelecallerCustomerController::class, 'storeAddress'])
                ->name('customers.addresses.store');

            Route::put('/customers/{customer}/addresses/{address}', [TelecallerCustomerController::class, 'updateAddress'])
                ->name('customers.addresses.update');

            Route::get('/my-orders', [
                TelecallerCheckoutController::class,
                'myOrders',
            ])->name('orders.index');

            Route::get(
                '/customers/{customer}/checkout/create',
                [TelecallerCheckoutController::class, 'create']
            )->name('customers.checkout.create');

            // Telecaller Checkout Drafts

            Route::get('/checkout/drafts', [
                TelecallerCheckoutController::class,
                'drafts',
            ])->name('checkout.drafts');

            Route::post('/checkout/drafts', [
                TelecallerCheckoutController::class,
                'saveDraft',
            ])->name('checkout.drafts.store');

            Route::get('/checkout/drafts/{checkout}/edit', [
                TelecallerCheckoutController::class,
                'editDraft',
            ])->name('checkout.drafts.edit');

            Route::put('/checkout/drafts/{checkout}', [
                TelecallerCheckoutController::class,
                'updateDraft',
            ])->name('checkout.drafts.update');

            Route::get('/checkout/drafts/{checkout}/edit',
                [TelecallerCheckoutController::class, 'editDraft']
            )->name('checkout.drafts.edit');

            Route::put('/checkout/drafts/{checkout}',
                [TelecallerCheckoutController::class, 'updateDraft']
            )->name('checkout.drafts.update');

            Route::post(
                '/checkout/drafts/{checkout}/generate-payment-link',
                [TelecallerCheckoutController::class, 'generatePaymentLink']
            )->name('checkout.drafts.payment-link');

            Route::post('/customers/lookup', [
                CustomerCallLogController::class,
                'lookupCustomer',
            ])->name('customers.lookup');

            Route::post('/customers/register', [
                CustomerCallLogController::class,
                'registerCustomer',
            ])->name('customers.register');

            Route::post('/customers/call-log', [
                CustomerCallLogController::class,
                'storeCall',
            ])->name('customers.call-log.store');

            Route::get('/calling-records', [
                CustomerCallLogController::class,
                'index',
            ])->name('calling-records.index');

            Route::post('/customers/lookup', [CustomerCallLogController::class, 'lookupCustomer'])
                ->name('customers.lookup');

            Route::post('/customers/register', [CustomerCallLogController::class, 'registerCustomer'])
                ->name('customers.register');

            Route::post('/customers/call-log', [CustomerCallLogController::class, 'storeCall'])
                ->name('customers.call-log.store');

        });
    });
