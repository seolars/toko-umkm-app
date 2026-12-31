<?php

/**
 * Tujuan file: Definisi seluruh web route TokoKita dengan middleware auth dan RBAC per peran.
 */

use App\Http\Controllers\Admin\AuditLogController as AdminAuditLogController;
use App\Http\Controllers\Admin\BannerController as AdminBannerController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\CityController as AdminCityController;
use App\Http\Controllers\Admin\CourierController as AdminCourierController;
use App\Http\Controllers\Admin\PaymentController as AdminPaymentController;
use App\Http\Controllers\Admin\PayoutRequestController as AdminPayoutRequestController;
use App\Http\Controllers\Admin\PlatformSettingController as AdminPlatformSettingController;
use App\Http\Controllers\Admin\ReviewAnalyticsController as AdminReviewAnalyticsController;
use App\Http\Controllers\Admin\SellerPerformanceController as AdminSellerPerformanceController;
use App\Http\Controllers\Admin\ShippingRateController as AdminShippingRateController;
use App\Http\Controllers\Admin\StoreController as AdminStoreController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Buyer\AddressController as BuyerAddressController;
use App\Http\Controllers\Buyer\CartController as BuyerCartController;
use App\Http\Controllers\Buyer\ComplaintController as BuyerComplaintController;
use App\Http\Controllers\Buyer\OrderController as BuyerOrderController;
use App\Http\Controllers\Buyer\ReviewController as BuyerReviewController;
use App\Http\Controllers\Buyer\WishlistController as BuyerWishlistController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExcelReportController;
use App\Http\Controllers\PdfReportController;
use App\Http\Controllers\ProductDetailController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Seller\ComplaintController as SellerComplaintController;
use App\Http\Controllers\Seller\ExpenseController as SellerExpenseController;
use App\Http\Controllers\Seller\OrderController as SellerOrderController;
use App\Http\Controllers\Seller\ProductController as SellerProductController;
use App\Http\Controllers\Seller\ProductVariantController as SellerProductVariantController;
use App\Http\Controllers\Seller\StockMovementController as SellerStockMovementController;
use App\Http\Controllers\Seller\StoreController as SellerStoreController;
use App\Http\Controllers\Seller\VoucherController as SellerVoucherController;
use App\Http\Controllers\Seller\WalletController as SellerWalletController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Rute utama aplikasi TokoKita. Menggunakan konvensi kebab-case untuk URL
| dan pembatasan akses berbasis peran melalui middleware auth + role.
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/products/{product}', [ProductDetailController::class, 'show'])->name('products.show');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/metrics', [DashboardController::class, 'metrics'])->name('dashboard.metrics');
    Route::post('/dashboard/refresh', [DashboardController::class, 'refresh'])->name('dashboard.refresh');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// =========================================================================
// RUTE ADMIN PLATFORM
// =========================================================================
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::resource('categories', AdminCategoryController::class);
        Route::resource('cities', AdminCityController::class);
        Route::resource('banners', AdminBannerController::class);
        Route::resource('couriers', AdminCourierController::class);
        Route::resource('shipping-rates', AdminShippingRateController::class);
        Route::resource('payments', AdminPaymentController::class)
            ->only(['index', 'show', 'update']);
        Route::resource('platform-settings', AdminPlatformSettingController::class)
            ->only(['index', 'edit', 'update']);
        Route::resource('stores', AdminStoreController::class)
            ->only(['index', 'show', 'update']);
        Route::resource('users', AdminUserController::class)
            ->only(['index', 'show', 'update']);
        Route::resource('payout-requests', AdminPayoutRequestController::class)
            ->only(['index', 'show', 'update']);
        Route::resource('audit-logs', AdminAuditLogController::class)
            ->only(['index', 'show']);
        Route::get('reports', [PdfReportController::class, 'adminIndex'])->name('reports.index');
        Route::get('reports/{code}/pdf', [PdfReportController::class, 'adminReport'])->name('reports.pdf');
        Route::get('reports/{code}/excel', [ExcelReportController::class, 'adminReport'])->name('reports.excel');
        Route::get('review-analytics', [AdminReviewAnalyticsController::class, 'index'])->name('review-analytics.index');
        Route::put('review-analytics/{review}', [AdminReviewAnalyticsController::class, 'update'])->name('review-analytics.update');
        Route::get('seller-performance', [AdminSellerPerformanceController::class, 'index'])->name('seller-performance.index');
    });

// =========================================================================
// RUTE PENJUAL / TOKO UMKM
// =========================================================================
Route::middleware(['auth', 'role:seller'])
    ->prefix('seller')
    ->name('seller.')
    ->group(function () {
        Route::get('store', [SellerStoreController::class, 'show'])->name('store.show');
        Route::get('store/edit', [SellerStoreController::class, 'edit'])->name('store.edit');
        Route::put('store', [SellerStoreController::class, 'update'])->name('store.update');

        Route::resource('products', SellerProductController::class);
        Route::resource('product-variants', SellerProductVariantController::class);
        Route::resource('vouchers', SellerVoucherController::class);
        Route::resource('expenses', SellerExpenseController::class);
        Route::resource('stock-movements', SellerStockMovementController::class)
            ->only(['index', 'create', 'store']);
        Route::resource('orders', SellerOrderController::class)
            ->only(['index', 'show', 'update']);
        Route::resource('complaints', SellerComplaintController::class)
            ->only(['index', 'show', 'update']);
        Route::resource('wallet', SellerWalletController::class)
            ->only(['index', 'store']);
        Route::get('orders/{order}/invoice-pdf', [PdfReportController::class, 'sellerInvoice'])->name('orders.invoice-pdf');
        Route::get('orders/{order}/packing-slip-pdf', [PdfReportController::class, 'sellerPackingSlip'])->name('orders.packing-slip-pdf');
        Route::get('reports', [PdfReportController::class, 'sellerIndex'])->name('reports.index');
        Route::get('reports/{code}/pdf', [PdfReportController::class, 'sellerReport'])->name('reports.pdf');
        Route::get('reports/{code}/excel', [ExcelReportController::class, 'sellerReport'])->name('reports.excel');
    });

// =========================================================================
// RUTE PEMBELI UMUM
// =========================================================================
Route::middleware(['auth', 'role:buyer'])
    ->prefix('buyer')
    ->name('buyer.')
    ->group(function () {
        Route::resource('user-addresses', BuyerAddressController::class)
            ->except(['show']);
        Route::resource('cart-items', BuyerCartController::class)
            ->only(['index', 'store', 'update', 'destroy']);
        Route::resource('wishlists', BuyerWishlistController::class)
            ->only(['index', 'store', 'destroy']);
        Route::resource('orders', BuyerOrderController::class)
            ->only(['index', 'show', 'update']);
        Route::resource('complaints', BuyerComplaintController::class)
            ->only(['index', 'create', 'store', 'show']);
        Route::resource('reviews', BuyerReviewController::class);
        Route::get('orders/{order}/invoice-pdf', [PdfReportController::class, 'buyerInvoice'])->name('orders.invoice-pdf');
    });

require __DIR__.'/auth.php';
