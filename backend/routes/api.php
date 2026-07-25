<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\WishlistController;
use App\Http\Controllers\Api\CouponController;
use App\Http\Controllers\Api\ReviewController;
use App\Http\Controllers\Api\ContactController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\TrackingController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminProductController;
use App\Http\Controllers\Admin\AdminOrderController;
use App\Http\Controllers\Admin\AdminCustomerController;
use App\Http\Controllers\Admin\AdminCouponController;

Route::prefix('v1')->group(function () {
    Route::get('products',                [ProductController::class, 'index']);
    Route::get('products/featured',       [ProductController::class, 'featured']);
    Route::get('products/sale',           [ProductController::class, 'onSale']);
    Route::get('products/{slug}',         [ProductController::class, 'show']);
    Route::get('products/{slug}/related', [ProductController::class, 'related']);
    Route::get('categories',              [CategoryController::class, 'index']);
    Route::post('coupons/validate',       [CouponController::class,  'validate']);
    Route::post('contact',                [ContactController::class, 'store']);
    Route::get('orders/{number}/track',   [TrackingController::class,'track']);

    Route::prefix('auth')->group(function () {
        Route::post('register',     [AuthController::class, 'register']);
        Route::post('login',        [AuthController::class, 'login']);
        Route::post('otp/request',  [AuthController::class, 'otpRequest']);
        Route::post('otp/verify',   [AuthController::class, 'otpVerify']);
    });

    Route::middleware('auth:sanctum')->group(function () {
        Route::get ('auth/me',              [AuthController::class, 'me']);
        Route::put ('auth/me',              [AuthController::class, 'updateProfile']);
        Route::post('auth/logout',          [AuthController::class, 'logout']);
        Route::post('auth/change-password', [AuthController::class, 'changePassword']);

        Route::get   ('wishlist',      [WishlistController::class, 'index']);
        Route::post  ('wishlist',      [WishlistController::class, 'store']);
        Route::delete('wishlist/{id}', [WishlistController::class, 'destroy']);

        Route::post('orders',       [OrderController::class, 'store']);
        Route::get ('orders',       [OrderController::class, 'myOrders']);
        Route::get ('orders/{id}',  [OrderController::class, 'show']);

        Route::post('products/{slug}/reviews', [ReviewController::class, 'store']);

        Route::post('payments/jazzcash/initiate',  [PaymentController::class, 'jazzCashInitiate']);
        Route::post('payments/jazzcash/web',        [PaymentController::class, 'jazzCashWeb']);
        Route::post('payments/easypaisa/initiate',  [PaymentController::class, 'easypaisaInitiate']);
        Route::post('payments/easypaisa/web',       [PaymentController::class, 'easypaisaWeb']);
        Route::post('payments/proof',               [PaymentController::class, 'uploadProof']);
        Route::get ('payments/status/{number}',     [PaymentController::class, 'status']);
    });

    Route::post('payments/jazzcash/callback',  [PaymentController::class, 'jazzCashCallback']);
    Route::get ('payments/jazzcash/callback',  [PaymentController::class, 'jazzCashCallback']);
    Route::post('payments/easypaisa/callback', [PaymentController::class, 'easypaisaCallback']);

    Route::prefix('admin')->middleware(['auth:sanctum','role:admin|staff'])->group(function () {
        Route::get ('dashboard',         [AdminDashboardController::class, 'index']);
        Route::get ('analytics',         [AdminDashboardController::class, 'analytics']);
        Route::apiResource('products',   AdminProductController::class);
        Route::post('products/{id}/images', [AdminProductController::class, 'uploadImages']);
        Route::get ('orders',            [AdminOrderController::class, 'index']);
        Route::get ('orders/{id}',       [AdminOrderController::class, 'show']);
        Route::patch('orders/{id}',      [AdminOrderController::class, 'update']);
        Route::get ('customers',         [AdminCustomerController::class, 'index']);
        Route::get ('customers/{id}',    [AdminCustomerController::class, 'show']);
        Route::get ('coupons',           [AdminCouponController::class, 'index']);
        Route::post('coupons',           [AdminCouponController::class, 'store']);
        Route::patch('coupons/{id}',     [AdminCouponController::class, 'update']);
        Route::delete('coupons/{id}',    [AdminCouponController::class, 'destroy']);
    });
});
