<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductVariant extends Model
{
    protected $fillable = ['product_id', 'stock', 'price', 'discount_price', 'weight', 'length', 'width', 'height'];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function VariantAttributes()
    {
        return $this->hasMany(VariantAttribute::class, 'product_variant_id');
    }
}
