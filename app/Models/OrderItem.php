<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
     protected $primaryKey = 'order_id';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $guarded = [];

    protected $casts = [
        'attributes' => 'array', // عشان ما تحتاج تعمل json_decode يدوي
    ];

    /*----------------------------------------
    | علاقات Relationships
    ----------------------------------------*/
     public function order()
    {
        return $this->belongsTo(Order::class, 'order_id', 'order_id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function variant()
    {
        return $this->belongsTo(ProductVariant::class, 'product_variant_id');
    }

    /*----------------------------------------
    | Accessors
    ----------------------------------------*/
    public function getProductNameAttribute($value)
    {
        return $value ?? 'منتج غير معروف';
    }
}
