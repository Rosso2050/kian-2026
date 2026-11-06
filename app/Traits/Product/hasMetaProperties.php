<?php
/**
 * Created by PhpStorm.
 * User: bahymali
 * Date: 12/18/18
 * Time: 11:58 AM
 */

namespace App\Traits\Product;


trait hasMetaProperties
{
    public function metaProperties()
    {
        return $this->hasMany('App\Entities\ProductMetaProperty');
    }

    public function hasMetaProperty($key)
    {
        return $this->metaProperties()
                ->byKey($key)->count() > 0;
    }

    public function getHasMetaAttribute()
    {
        return $this->metaProperties()
                ->count() > 0;
    }

}