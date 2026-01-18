<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VariantAttribute extends Model
{
    use HasFactory;
    protected $guarded = [];

    public function ProductVariant()
    {
        return $this->belongsTo(ProductVariant::class);
    }
    public function attributeValue()
    {
        return $this->belongsTo(AttributeValue::class);
    }

    public function attribute()
{
    return $this->belongsTo(Attribute::class, 'attribute_id');
}



}
