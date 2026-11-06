<?php

namespace App\Services;

use App\Entities\CountryGroup;
use App\Entities\CountryGroupAdminLog;
use App\Entities\Product;
use App\Entities\ProductGroupPricing;
use App\Entities\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * RegionalPricingService
 *
 * Resolves localized prices, BV points, PC, and visibility
 * for products and packages based on the user's or visitor's CountryGroup.
 */
class RegionalPricingService
{
    protected $countryGroupService;
    protected $currencyService;

    public function __construct(CountryGroupService $countryGroupService, CurrencyService $currencyService)
    {
        $this->countryGroupService = $countryGroupService;
        $this->currencyService = $currencyService;
    }

    /**
     * Resolve CountryGroup model from argument (group ID, group model, user, or null).
     */
    public function resolveGroup($groupOrUser = null): CountryGroup
    {
        if ($groupOrUser instanceof CountryGroup) {
            return $groupOrUser;
        }

        if ($groupOrUser instanceof User) {
            return $this->countryGroupService->getUserCountryGroup($groupOrUser);
        }

        if (is_numeric($groupOrUser)) {
            $group = $this->countryGroupService->findGroupById((int)$groupOrUser);
            if ($group) {
                return $group;
            }
        }

        return $this->countryGroupService->getDefaultGroup();
    }

    /**
     * Get the ProductGroupPricing record for a product and group.
     */
    public function getPricing($product, $groupOrUser = null): ?ProductGroupPricing
    {
        $productId = $product instanceof Product ? $product->id : (int)$product;
        $group = $this->resolveGroup($groupOrUser);

        if (!$group) {
            return null;
        }

        return ProductGroupPricing::where('product_id', $productId)
            ->where('country_group_id', $group->id)
            ->first();
    }

    /**
     * Get localized selling price for a product in a country group.
     */
    public function getPrice(Product $product, $groupOrUser = null): float
    {
        $pricing = $this->getPricing($product, $groupOrUser);
        if ($pricing) {
            return (float) $pricing->final_price;
        }

        // Fallback to product default price
        return (float) ($product->product_price_discounted ?: $product->product_price);
    }

    /**
     * Get currency code for product pricing in a country group.
     */
    public function getCurrencyCode(Product $product, $groupOrUser = null): string
    {
        $pricing = $this->getPricing($product, $groupOrUser);
        if ($pricing && !empty($pricing->currency_code)) {
            return $pricing->currency_code;
        }

        $group = $this->resolveGroup($groupOrUser);
        return $group ? $group->currency_code : 'EGP';
    }

    /**
     * Get localized BV (Business Volume) points for a product.
     */
    public function getBv(Product $product, $groupOrUser = null, ?User $user = null): float
    {
        $pricing = $this->getPricing($product, $groupOrUser);
        if ($pricing && $pricing->product_bv !== null) {
            return (float) $pricing->product_bv;
        }

        return (float) $product->bv($user);
    }

    /**
     * Check if a product is visible in a country group.
     */
    public function isVisible(Product $product, $groupOrUser = null): bool
    {
        if ($product->hide) {
            return false;
        }

        $pricing = $this->getPricing($product, $groupOrUser);
        if ($pricing) {
            return (bool) $pricing->is_visible && $pricing->isWithinDateWindow();
        }

        // Fallback: visible if no group-specific hiding applies
        return true;
    }

    /**
     * Check if a product is purchasable in a country group.
     */
    public function isPurchasable(Product $product, $groupOrUser = null): bool
    {
        if (!$this->isVisible($product, $groupOrUser)) {
            return false;
        }

        $pricing = $this->getPricing($product, $groupOrUser);
        if ($pricing) {
            return (bool) $pricing->is_purchasable;
        }

        return true;
    }

    /**
     * Get all visible products for a specific group, optionally filtered by category.
     */
    public function getVisibleProductsForGroup($groupOrUser = null, $categoryId = null): Collection
    {
        $group = $this->resolveGroup($groupOrUser);

        $query = Product::where('hide', 0);
        if ($categoryId) {
            $query->where('product_cat', $categoryId);
        }

        $products = $query->get();

        return $products->filter(function ($product) use ($group) {
            return $this->isVisible($product, $group);
        });
    }

    /**
     * Set or update regional pricing for a product in a country group.
     */
    public function setProductPricing(int $productId, int $groupId, array $data, ?int $adminId = null): ProductGroupPricing
    {
        $pricing = DB::transaction(function () use ($productId, $groupId, $data, $adminId) {
            $existing = ProductGroupPricing::where('product_id', $productId)
                ->where('country_group_id', $groupId)
                ->first();

            $data['updated_by'] = $adminId ?: (auth()->check() ? auth()->id() : null);

            if ($existing) {
                $oldValues = $existing->toArray();
                $existing->update($data);
                $pricing = $existing->fresh();

                CountryGroupAdminLog::logAction(
                    'product_pricing',
                    $pricing->id,
                    'updated',
                    $oldValues,
                    $pricing->toArray(),
                    "Updated pricing for product #{$productId} in group #{$groupId}"
                );
            } else {
                $data['product_id'] = $productId;
                $data['country_group_id'] = $groupId;
                $pricing = ProductGroupPricing::create($data);

                CountryGroupAdminLog::logAction(
                    'product_pricing',
                    $pricing->id,
                    'created',
                    null,
                    $pricing->toArray(),
                    "Created pricing for product #{$productId} in group #{$groupId}"
                );
            }

            return $pricing;
        });

        return $pricing;
    }

    /**
     * Bulk initialize pricing for a new group by copying products from Egypt group
     * or converting prices using exchange rates.
     */
    public function batchInitializeGroupPricing(int $targetGroupId, ?int $sourceGroupId = null, ?int $adminId = null): int
    {
        $targetGroup = $this->countryGroupService->findGroupById($targetGroupId);
        if (!$targetGroup) {
            return 0;
        }

        $targetCurrency = $this->currencyService->findByCode($targetGroup->currency_code);
        $rateToEgp = $targetCurrency ? (float)$targetCurrency->exchange_rate_to_egp : 1.0;

        $products = Product::where('hide', 0)->get();
        $count = 0;

        DB::transaction(function () use ($products, $targetGroup, $rateToEgp, $adminId, &$count) {
            foreach ($products as $product) {
                $priceInEgp = (float) ($product->product_price_discounted ?: $product->product_price);
                // Convert price from EGP to target currency: price / rateToEgp
                $targetPrice = $rateToEgp > 0 ? round($priceInEgp / $rateToEgp, 2) : $priceInEgp;

                ProductGroupPricing::updateOrCreate(
                    [
                        'product_id' => $product->id,
                        'country_group_id' => $targetGroup->id,
                    ],
                    [
                        'price' => $targetPrice,
                        'basic_price' => $product->basic_price && $rateToEgp > 0 ? round($product->basic_price / $rateToEgp, 2) : null,
                        'currency_code' => $targetGroup->currency_code,
                        'product_bv' => $product->product_bv,
                        'direct_commission_amount' => null, // use group plan default
                        'is_visible' => true,
                        'is_purchasable' => true,
                        'updated_by' => $adminId ?: (auth()->check() ? auth()->id() : null),
                    ]
                );
                $count++;
            }
        });

        return $count;
    }
}
