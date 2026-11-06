<?php

namespace App\Entities;

use Illuminate\Database\Eloquent\Model;

class Promo extends Model
{
    protected $fillable = ['title', 'attributes', 'status', 'description'];
}
