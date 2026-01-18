<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class FooterMenu extends Model
{
    use HasFactory;
    use HasTranslations;

    protected $fillable = ['part_one_name', 'part_two_name', 'part_one_links', 'part_two_links'];

    public $translatable = ['part_one_name', 'part_two_name'];

    protected $casts = [
        'part_one_links' => 'array',
        'part_two_links' => 'array',
    ];
}
