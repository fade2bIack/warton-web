<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'name',
    'category',
    'image',
    'current_stock',
    'unit',
    'min_stock',
])]
class Ingredient extends Model
{
    public function getStatusAttribute(): string
    {
        if ($this->current_stock <= 0) {
            return 'habis';
        }

        if ($this->current_stock <= $this->min_stock) {
            return 'menipis';
        }

        return 'aman';
    }
}