<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ColorFonts extends Model
{
    use HasFactory;
    protected $table = 'color_fonts';

    protected $fillable = [
        'styles_ar',
        'styles_en',
    ];
}
