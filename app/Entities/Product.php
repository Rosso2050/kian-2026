<?php
/**
 * Created by PhpStorm.
 * User: bahymali
 * Date: 6/29/17
 * Time: 3:02 AM
 */

namespace App\Entities;

use App\Traits\Product\hasMetaProperties;
use App\Traits\Product\isPackage;
use Hemp\Presenter\Presentable;
use Illuminate\Database\Eloquent\Model;

/*
 * Product v1
 * Base Components:
 * - Variations:
 *  - Attributes
 *  - Stock
 * - (if) Card:
 *  - Coupons
 * */

class Product extends Model
{
    use Presentable, hasMetaProperties, isPackage;

    protected $fillable = [
        'product_name',
        'product_desc',
        'product_html',
        'product_cat',
        'product_type',
        'product_code',
        'product_price',
        'basic_price',
        'product_cost',
        'product_price_discounted',
        'product_bv',
        'new',
        'hide',
        'hide_stock',
        'product_cashback',
        'basic_cashback',
        'has_medical_card',
        'has_course',
        'number_of_selective_recorded_courses',
        'rank_renew_point',
    ];
    protected $connection = 'mysql';

    protected $defaultPresenter = 'lol';

    public $timestamps = false;

    protected $dates = ['timestamp'];

    protected static function boot()
    {
        parent::boot();

        // Keep updated_at fresh even though full Laravel timestamps are disabled.
        static::saving(function (Product $product) {
            $product->updated_at = now();
        });
    }

    public $productTypes = [
        0 => "NF",
        1 => "clothes",
        2 => "electronics",
        3 => "cards",
        4 => "packages"
    ];

    public function package_pc()
    {
     return $this->hasMany(PackagePc::class,'package_id');
    }
    public function package_product()
    {
     return $this->hasMany(PackageProduct::class,'package_id');
    }
    public function package_recorded_courses()
    {
     return $this->hasMany(PackageRecordedCourse::class,'package_id');
    }
    public function scopeHasMetaProperties($query)
    {
        return $query->whereHas('metaProperties');
    }

    public function scopeVisible($query)
    {
        return $query->where('hide', 0);
    }

    public function scopeNew($query)
    {
        return $query->where('new', 1);
    }

    public function scopeFeatured($query)
    {
        return $query->whereHas('feature');
    }

    public function scopeOfCategory($query, $category_id)
    {
        return $query->where('product_cat', $category_id);
    }

    public function feature()
    {
        return $this->hasOne('App\Entities\ProductFeature');
    }

    public function shop()
    {
        return $this->belongsTo('App\Entities\Shop');
    }

    public function category()
    {
        return $this->belongsTo('App\Entities\Category', 'product_cat');
    }

    public function images()
    {
        return $this->belongsToMany(Image::class, 'product_images')->orderBy('id','desc');
    }

    public function coupons()
    {
        return $this
            ->hasMany('App\Entities\Coupon', 'product_id', 'id')
            ->where('status', 1);
    }

    public function userCards()
    {
        return $this->hasMany(UserCard::class, 'product_id');
    }

    public function allCoupons()
    {
        return $this
            ->hasMany('App\Entities\Coupon', 'product_id', 'id');
    }

    public function variations()
    {
        return $this->hasMany('App\Entities\ProductVariation')->with(['images','attributes']);
    }
    public function attributes()
    {
        return $this->hasMany(ProductAttribute::class);
    }

    public function stock()
    {
        return $this->hasManyThrough(
            'App\Entities\ProductVariationStock',
            'App\Entities\ProductVariation',
            null,
            'variation_id'
        );
    }

    public function orders()
    {
        return $this->hasManyThrough(
            'App\Entities\Order',
            'App\Entities\OrderItem',
            'product_id',
            'order_id'
        );
    }

    public function sales()
    {
        return $this->hasMany('App\Entities\OrderItem');
    }

    public function pcTransactions()
    {
        return $this->hasManyThrough('Transaction', 'OrderItem');
    }

    public function featured_variation(){
        $variation = $this->variations()
            ->whereHas('featured')
            ->first();
        return $variation;
    }
    public function defaultImage()
    {
        $placeholder = collect();
        $placeholder->url = 'placeholder.jpg';
        $placeholder->put('url', 'placeholder.jpg');

        $variation = $this->variations()
            ->whereHas('featured')
            ->first();

        if (!$variation)
            return $placeholder;

        $image = $variation->images()
//            ->latest('id')
            ->first();

        if (!$image)
            $image = $this->images()
                ->latest('id')
                ->first();

        if ($image)
            return $image;

        //return placeholder

        return $placeholder;
    }

    /**
     * @param null $user
     * @return float
     */
    public function bv($user = null)
    {
        if (!$user || !$this->hasMetaProperty('dual_bv'))
            return (float)$this->product_bv;

        $morphBv = $this
            ->metaProperties()
            ->byKey('dual_bv')
            ->first();

        if (!$morphBv)
            return (float)0;

        return isset($morphBv->metadata['user_type_' . $user->type]) ?
            (float)$morphBv->metadata['user_type_' . $user->type] : (float)0;
    }

    /**
     * Regional pricing records for this product across all country groups.
     */
    public function groupPricings()
    {
        return $this->hasMany(ProductGroupPricing::class, 'product_id');
    }

    /**
     * Get pricing record for a specific country group.
     */
    public function pricingForGroup($groupId = null)
    {
        if ($groupId === null && function_exists('current_country_group')) {
            $groupId = current_country_group();
        }
        if ($groupId instanceof \App\Entities\CountryGroup) {
            $groupId = $groupId->id;
        }
        if (!$groupId) {
            return null;
        }

        // Check already eager-loaded relation first
        if ($this->relationLoaded('groupPricings')) {
            return $this->groupPricings->firstWhere('country_group_id', $groupId);
        }

        return $this->groupPricings()->where('country_group_id', $groupId)->first();
    }

    /**
     * Get final selling price for a country group (with fallback to default product price).
     */
    public function getPriceForGroup($groupId = null): float
    {
        $pricing = $this->pricingForGroup($groupId);
        if ($pricing) {
            return (float) $pricing->final_price;
        }
        return (float) ($this->product_price_discounted ?: $this->product_price);
    }

    /**
     * Get basic/original price before discount for a country group.
     */
    public function getBasicPriceForGroup($groupId = null): float
    {
        $pricing = $this->pricingForGroup($groupId);
        if ($pricing && $pricing->basic_price) {
            return (float) $pricing->basic_price;
        }
        return (float) ($this->basic_price ?: $this->product_price);
    }

    /**
     * Get currency code for a country group.
     */
    public function getCurrencyCodeForGroup($groupId = null): string
    {
        if ($groupId === null && function_exists('current_currency_code')) {
            return current_currency_code();
        }
        if ($groupId instanceof \App\Entities\CountryGroup) {
            return $groupId->effective_currency_code;
        }
        if ($groupId) {
            $group = \App\Entities\CountryGroup::find($groupId);
            return $group ? $group->effective_currency_code : 'EGP';
        }
        return 'EGP';
    }

    /**
     * Get BV points for a country group (with fallback to default product BV).
     */
    public function getBvForGroup($groupId = null, $user = null): float
    {
        $pricing = $this->pricingForGroup($groupId);
        if ($pricing && $pricing->product_bv !== null) {
            return (float) $pricing->product_bv;
        }
        return (float) $this->bv($user);
    }

    /**
     * Check if product is visible in a country group.
     */
    public function isVisibleInGroup($groupId = null): bool
    {
        $pricing = $this->pricingForGroup($groupId);
        if ($pricing) {
            return (bool) $pricing->is_visible && !$this->hide;
        }
        return !$this->hide;
    }

    /**
     * Check if product is purchasable in a country group.
     */
    public function isPurchasableInGroup($groupId = null): bool
    {
        $pricing = $this->pricingForGroup($groupId);
        if ($pricing) {
            return (bool) $pricing->is_purchasable && (bool) $pricing->is_visible;
        }
        return true;
    }
}
