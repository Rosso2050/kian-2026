<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Services\ProductPromotionService;
use Illuminate\Http\Request;

class ProductPromotionController extends Controller
{
    protected $service;

    public function __construct(ProductPromotionService $service)
    {
        $this->service = $service;
        $this->middleware('can:ادارة المنتجات')->only(['index', 'update']);
    }

    public function index()
    {
        $settings = $this->service->settings();
        $products = $this->service->promotionalProductsQuery()->get();

        return view('system.product_promotions.index', [
            'settings' => $settings,
            'products' => $products,
            'promotionActive' => $this->service->isPromotionActive(),
        ]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'promo_expired_at' => 'nullable|date',
            'products' => 'nullable|array',
            'products.*.product_price' => 'nullable|numeric|min:0',
            'products.*.product_cashback' => 'nullable|numeric|min:0',
        ]);

        $this->service->savePromotions([
            'promo_expired_at' => $request->input('promo_expired_at'),
            'products' => $request->input('products', []),
        ]);

        return redirect()
            ->route('admin.product_promotions.index')
            ->with('flash_message', __('lang.product_promotions_saved'));
    }
}
