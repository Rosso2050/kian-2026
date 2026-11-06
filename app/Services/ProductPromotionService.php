<?php

namespace App\Services;

use App\Entities\Product;
use App\Entities\PromotionSetting;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ProductPromotionService
{
    const PROMOTION_PRODUCT_CATEGORY = 8;

    public function promotionalProductsQuery()
    {
        return Product::query()
            ->where('product_cat', self::PROMOTION_PRODUCT_CATEGORY)
            ->where('hide', 0)
            ->orderBy('id');
    }

    public function settings()
    {
        return PromotionSetting::current();
    }

    public function isPromotionActive()
    {
        $settings = $this->settings();

        if (!$settings->promo_expired_at) {
            return false;
        }

        return Carbon::parse($settings->promo_expired_at)->isFuture();
    }

    public function promotionExpiresAt()
    {
        if (!$this->isPromotionActive()) {
            return null;
        }

        return Carbon::parse($this->settings()->promo_expired_at);
    }

    public function promotionContext()
    {
        $expiresAt = $this->promotionExpiresAt();

        return [
            'active' => (bool) $expiresAt,
            'expires_at' => $expiresAt,
            'formatted' => $expiresAt ? $expiresAt->format('Y-m-d H:i') : null,
            'expires_at_iso' => $expiresAt ? $expiresAt->toIso8601String() : null,
            'expires_timestamp' => $expiresAt ? ($expiresAt->timestamp * 1000) : null,
        ];
    }

    public function productHasPromotionalValues(Product $product)
    {
        if (!$this->productIsPromotional($product)) {
            return false;
        }

        $priceChanged = !is_null($product->basic_price)
            && round((float) $product->product_price, 2) !== round((float) $product->basic_price, 2);

        $cashbackChanged = !is_null($product->basic_cashback)
            && round((float) $product->product_cashback, 2) !== round((float) $product->basic_cashback, 2);

        return $priceChanged || $cashbackChanged;
    }

    public function productIsPromotional(Product $product)
    {
        return (int) $product->product_cat === self::PROMOTION_PRODUCT_CATEGORY
            && (int) $product->hide === 0;
    }

    public function shouldShowPromotionNotice(Product $product)
    {
        return $this->isPromotionActive() && $this->productHasPromotionalValues($product);
    }

    public function savePromotions(array $payload)
    {
        return DB::transaction(function () use ($payload) {
            $settings = $this->settings();
            $settings->promo_expired_at = !empty($payload['promo_expired_at'])
                ? Carbon::parse($payload['promo_expired_at'])
                : null;
            $settings->updated_at = now();
            $settings->save();

            foreach ($payload['products'] ?? [] as $productId => $row) {
                $product = Product::where('product_cat', self::PROMOTION_PRODUCT_CATEGORY)
                    ->where('hide', 0)
                    ->where('id', (int) $productId)
                    ->first();

                if (!$product) {
                    continue;
                }

                $updates = [];

                if (is_null($product->basic_price)) {
                    $updates['basic_price'] = $product->product_price;
                }

                if (is_null($product->basic_cashback)) {
                    $updates['basic_cashback'] = $product->product_cashback;
                }

                if (array_key_exists('product_price', $row) && $row['product_price'] !== '' && $row['product_price'] !== null) {
                    $updates['product_price'] = (float) $row['product_price'];
                }

                if (array_key_exists('product_cashback', $row) && $row['product_cashback'] !== '' && $row['product_cashback'] !== null) {
                    $updates['product_cashback'] = (float) $row['product_cashback'];
                }

                if (!empty($updates)) {
                    $product->update($updates);
                }
            }

            return $settings->fresh();
        });
    }

    public function expireIfDue()
    {
        $settings = $this->settings();

        if (!$settings->promo_expired_at) {
            return false;
        }

        if (Carbon::parse($settings->promo_expired_at)->isFuture()) {
            return false;
        }

        return DB::transaction(function () use ($settings) {
            $products = Product::where('product_cat', self::PROMOTION_PRODUCT_CATEGORY)
                ->where('hide', 0)
                ->get();

            foreach ($products as $product) {
                $product->update([
                    'product_price' => $product->basic_price ?? $product->product_price,
                    'product_cashback' => $product->basic_cashback ?? $product->product_cashback,
                ]);
            }

            $settings->promo_expired_at = null;
            $settings->updated_at = now();
            $settings->save();

            return true;
        });
    }
}
