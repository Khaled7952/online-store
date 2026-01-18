<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductImage extends Model
{
    use HasFactory;

    protected $table = 'product_images';
    protected $fillable = ['file_name' , 'file_size' ,'file_type' ,'product_id' ];
    public $timestamps= false;

    public function product()
{
    return $this->belongsTo(Product::class);
}

}
