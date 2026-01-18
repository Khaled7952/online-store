<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Setting extends Model
{
    use HasFactory , HasTranslations;
    protected $fillable = ['company_name', 'email', 'phone', 'whatsapp', 'address', 'google_map', 'logo_header', 'logo_footer', 'logo_invoice', 'branches', 'commercial_register', 'tax_number', 'tax_percentage', 'social_links', 'features', 'video_link', 'video_background'];

    public $translatable = ['company_name', 'address', ];

    protected $casts = [
        'branches' => 'array',
        'social_links' => 'array',
        'features' => 'array',
        'tax_percentage' => 'decimal:2',
    ];
}
