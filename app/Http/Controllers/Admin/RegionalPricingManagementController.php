<?php

namespace App\Http\Controllers\Admin;

use App\Entities\Category;
use App\Entities\CountryGroup;
use App\Entities\Product;
use App\Entities\ProductGroupPricing;
use App\Http\Controllers\Controller;
use App\Services\CountryGroupService;
use App\Services\CurrencyService;
use App\Services\RegionalPricingService;
use Illuminate\Http\Request;

class RegionalPricingManagementController extends Controller
{
    protected $regionalPricingService;
    protected $countryGroupService;
    protected $currencyService;

    public function __construct(
        RegionalPricingService $regionalPricingService,
        CountryGroupService $countryGroupService,
        CurrencyService $currencyService
    ) {
        $this->regionalPricingService = $regionalPricingService;
        $this->countryGroupService = $countryGroupService;
        $this->currencyService = $currencyService;
    }

    /**
     * Display product pricing table for a country group.
     */
    public function index(Request $request)
    {
        $groups = $this->countryGroupService->getAllGroups();
        $selectedGroupId = $request->get('group_id', optional($this->countryGroupService->getDefaultGroup())->id);
        $selectedGroup = $this->countryGroupService->findGroupById((int)$selectedGroupId)
            ?: $this->countryGroupService->getDefaultGroup();

        $categories = Category::where('id', '>', 0)->get();
        $selectedCatId = $request->get('cat_id');

        $query = Product::where('hide', 0);
        if ($selectedCatId !== null && $selectedCatId !== '') {
            $query->where('product_cat', $selectedCatId);
        }

        if ($request->filled('search')) {
            $s = '%' . $request->search . '%';
            $query->where(function ($q) use ($s) {
                $q->where('product_name', 'like', $s)
                  ->orWhere('product_code', 'like', $s);
            });
        }

        $products = $query->with(['category', 'groupPricings' => function ($q) use ($selectedGroup) {
            $q->where('country_group_id', $selectedGroup->id);
        }])->orderByDesc('id')->paginate(30);

        return view('system.regional_pricing.index', compact('products', 'groups', 'selectedGroup', 'categories', 'selectedCatId'));
    }

    /**
     * Show edit form for a product in a country group.
     */
    public function edit($productId, $groupId)
    {
        $product = Product::with('category')->findOrFail($productId);
        $group = CountryGroup::findOrFail($groupId);
        $pricing = $this->regionalPricingService->getPricing($product, $group);

        return view('system.regional_pricing.edit', compact('product', 'group', 'pricing'));
    }

    /**
     * Update product pricing in a country group.
     */
    public function update(Request $request, $productId, $groupId)
    {
        $product = Product::findOrFail($productId);
        $group = CountryGroup::findOrFail($groupId);

        $data = $request->validate([
            'price' => 'required|numeric|min:0',
            'basic_price' => 'nullable|numeric|min:0',
            'price_discounted' => 'nullable|numeric|min:0',
            'product_bv' => 'required|numeric|min:0',
            'direct_commission_amount' => 'nullable|numeric|min:0',
            'product_pc' => 'nullable|numeric|min:0',
            'is_visible' => 'nullable|boolean',
            'is_purchasable' => 'nullable|boolean',
            'price_valid_from' => 'nullable|date',
            'price_valid_to' => 'nullable|date|after_or_equal:price_valid_from',
        ]);

        $data['currency_code'] = $group->currency_code;
        $data['is_visible'] = $request->has('is_visible');
        $data['is_purchasable'] = $request->has('is_purchasable');

        $this->regionalPricingService->setProductPricing((int)$productId, (int)$groupId, $data, auth()->id());

        return redirect()->route('admin.regional_pricing.index', ['group_id' => $groupId])
            ->with('flash_message', __('lang.saved_successfully'));
    }

    /**
     * Batch copy and initialize prices for a group from Egypt base prices using exchange rate.
     */
    public function batchSync(Request $request)
    {
        $request->validate([
            'target_group_id' => 'required|exists:country_groups,id',
        ]);

        $targetGroupId = (int)$request->target_group_id;
        $count = $this->regionalPricingService->batchInitializeGroupPricing($targetGroupId, null, auth()->id());

        return redirect()->back()
            ->with('flash_message', "تم تهيئة واستنساخ أسعار {$count} منتج/باقة للمجموعة المستهدفة بنجاح.");
    }

    /**
     * Toggle visibility of a product in a country group.
     */
    public function toggleVisibility(Request $request, $productId, $groupId)
    {
        $pricing = ProductGroupPricing::where('product_id', $productId)
            ->where('country_group_id', $groupId)
            ->first();

        if ($pricing) {
            $pricing->is_visible = !$pricing->is_visible;
            $pricing->save();
        } else {
            $product = Product::findOrFail($productId);
            $group = CountryGroup::findOrFail($groupId);
            $this->regionalPricingService->setProductPricing((int)$productId, (int)$groupId, [
                'price' => (float)$product->product_price,
                'currency_code' => $group->currency_code,
                'product_bv' => (float)$product->product_bv,
                'is_visible' => false,
                'is_purchasable' => true,
            ], auth()->id());
        }

        return redirect()->back()->with('flash_message', 'تم تحديث حالة الظهور للمنتج بنجاح.');
    }
}
