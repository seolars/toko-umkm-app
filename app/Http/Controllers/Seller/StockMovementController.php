<?php

/**
 * Tujuan file: Controller riwayat dan penyesuaian stok manual produk toko oleh Penjual.
 */

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Http\Requests\Seller\AdjustStockRequest;
use App\Models\StockMovement;
use App\Services\StockService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StockMovementController extends Controller
{
    public function __construct(
        private readonly StockService $stockService,
    ) {}

    /**
     * Menampilkan log kronologis mutasi stok produk toko.
     */
    public function index(Request $request): View
    {
        $store = $request->user()->store;
        $movements = $store
            ? StockMovement::with(['product', 'variant', 'creator'])
                ->where('store_id', $store->id)
                ->latest('created_at')
                ->paginate(25)
            : collect();

        return view('seller.stock-movements.index', compact('movements'));
    }

    /**
     * Menampilkan form penyesuaian stok manual.
     */
    public function create(Request $request): View
    {
        $products = $request->user()->store
            ? $request->user()->store->products()->with('variants')->orderBy('name')->get()
            : collect();

        return view('seller.stock-movements.create', compact('products'));
    }

    /**
     * Menyimpan mutasi stok manual secara atomik melalui StockService.
     */
    public function store(AdjustStockRequest $request): RedirectResponse
    {
        $this->stockService->adjustStock(
            store: $request->user()->store,
            actor: $request->user(),
            data: $request->validated(),
        );

        return redirect()
            ->route('seller.stock-movements.index')
            ->with('success', 'Stok berhasil disesuaikan.');
    }
}
