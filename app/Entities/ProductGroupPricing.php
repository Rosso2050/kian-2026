<?php

namespace App\Entities;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * ProductGroupPricing Model
 *
 * Defines the price, BV points, visibility, and commission settings
 * for a product or package within a specific CountryGroup.
 */
class ProductGroupPricing extends Model
{
    protected $table = 'product_group_pricing';

    protected $fillable = [
        'product_id',
        'country_group_id',
        'price',
        'basic_price',
        'price_discounted',
        'currency_code',
        'product_bv',
        'direct_commission_amount',
        'product_pc',
        'is_visible',
        'is_purchasable',
        'price_valid_from',
        'price_valid_to',
        'updated_by',
    ];

    protected $casts = [
        'price' => 'float',
        'basic_price' => 'float',
        'price_discounted' => 'float',
        'product_bv' => 'float',
        'direct_commission_amount' => 'float',
        'product_pc' => 'float',
        'is_visible' => 'boolean',
        'is_purchasable' => 'boolean',
        'price_valid_from' => 'date',
        'price_valid_to' => 'date',
    ];

    /**
     * Parent product.
     */
    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    /**
     * Country group this pricing belongs to.
     */
    public function countryGroup()
    {
        return $this->belongsTo(CountryGroup::class, 'country_group_id');
    }

    /**
     * Get effective final selling price (considers discount if active).
     */
    public function getFinalPriceAttribute(): float
    {
        if ($this->price_discounted !== null && $this->price_discounted > 0) {
            return (float) $this->price_discounted;
        }
        return (float) $this->price;
    }

    /**
     * Check if this pricing is currently within its validity dates.
     */
    public function isWithinDateWindow(): bool
    {
        $today = Carbon::today();
        if ($this->price_valid_from && $today->lt($this->price_valid_from)) {
            return false;
        }
        if ($this->price_valid_to && $today->gt($this->price_valid_to)) {
            return false;
        }
        return true;
    }

    /**
     * Scope: Visible products only.
     */
    public function scopeVisible($query)
    {
        return $query->where('is_visible', true);
    }

    /**
     * Scope: Purchasable products only.
     */
    public function scopePurchasable($query)
    {
        return $query->where('is_purchasable', true);
    }
}
