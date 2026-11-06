<?php
/**
 * Created by PhpStorm.
 * User: bahymali
 * Date: 6/29/17
 * Time: 3:14 AM
 */

namespace App\Entities;


use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = [
        'name',
        'status',
        'type',
    ];
    public $timestamps = false;

    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent', 'id');
    }

    public function variations()
    {
        return $this->hasManyThrough(
            ProductVariation::class,
            Product::class,
            'product_cat',
            'product_id',
            'id',
            'id');
    }

    public function children()
    {
        return $this->hasMany(Category::class, 'parent', 'id');
    }

    public function products()
    {
        return $this->hasMany(Product::class, 'product_cat')
            ->where('hide', 0)
            ->orderByDesc('new')
            ->orderByDesc('updated_at')
            ->orderByDesc('id');
    }

    public function sales()
    {
        return $this->hasManyThrough(
            OrderItem::class,
            Product::class,
            'product_cat',
            'product_id'
        );
    }

    /**
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return mixed
     */
    public function scopeRoots($query)
    {
        return $query->where('parent', 0);
    }

    /**
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return mixed
     */
    public function scopeHidden($query)
    {
        return $query->whereDoesntHave('parent')
            ->where('parent', '!=', 0);
    }

    /**
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return mixed
     */
    public function scopeSubCategories($query)
    {
        return $query->whereHas('parent')
            ->where('parent', '!=', 0);
    }

    public function isRoot()
    {
        return $this->parent == 0;
    }
}