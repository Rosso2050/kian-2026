<?php

namespace App\Entities;

use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    protected $table = 'expenses';
    protected $fillable = [
        'category',
        'description',
        'amount',
        'file',
        'created_at',
    ];
}
