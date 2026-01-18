<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShowAndHidden extends Model
{
    use HasFactory;
    protected $fillable = [
        'categories_in_menu',
        'categories',
        'brands',
        'new_arrival',
        'offers',
        'flash_offers',
        'video',
        'features',
        'language',
        'ads',
        'best_seller',
    ];
}
