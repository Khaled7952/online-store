<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Config;
use Spatie\Translatable\HasTranslations;

class Product extends Model
{
    use HasFactory , HasTranslations , SoftDeletes;

     public $translatable = [
        'name',
        'desc',
        'small_desc',
        'meta_title',
        'meta_description',
        'meta_keywords',
    ];
    public $guarded = [];

    // relationships
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }
    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }
    public function productPreviews()
    {
        return $this->hasMany(ProductPreview::class);
    }
    public function tags()
    {
        return $this->belongsToMany(Tag::class ,'product_tags','product_id' , 'tag_id');
    }

    public function variants()
    {
        return $this->hasMany(ProductVariant::class);
    }


    // functions
    public function getStatusTranslated()
    {
        if(Config::get('app.locale') == 'ar'){
            return $this->status == 1 ? 'مفعل' : 'غير مفعل';
        }else{
            return $this->status == 1 ? 'Active' : 'Inactive';
        }
    }
    public function hasVariantsTranslated()
    {
        if(Config::get('app.locale') == 'ar'){
            return $this->has_variants == 1 ? 'يوجد متغيرات' : 'لا يوجد متغيرات';
        }else{
            return $this->has_variants == 1 ? 'Yes Variants' : 'No Variants';
        }
    }
    public function isSimple()
    {
        return !$this->has_variants;
    }

    // accessores

    public function getCreatedAtAttribute($value)
    {
        return date('d/m/Y H:i a', strtotime($value));
    }

    public function getUpdatedAtAttribute($value)
    {
        return date('d/m/Y H:i a', strtotime($value));
    }
    public function PriceAttribute()
    {
        return $this->has_variants == 0 ? number_format($this->price, 2) : '';
    }
    public function quantityAttribute()
    {
        return $this->has_variants == 0 ? $this->quantity : '';
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status' , 1);
    }
    public function scopeInactive($query)
    {
        return $query->where('status' , 0);
    }


    // Price
    public function getPriceAfterDiscount()
{
    if ($this->has_discount) {
        return $this->price - $this->discount;
    }
    return $this->price;
}

public function discountPercentage()
{
    if ($this->variants()->exists() || !$this->discount || $this->price == 0) {
        return '🔥';
    }
    return round(($this->discount / $this->price) * 100, 2) . '%';
}


}

