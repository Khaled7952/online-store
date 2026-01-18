<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Page extends Model
{
    use HasTranslations , Sluggable;

    protected $fillable = ['title', 'slug', 'content', 'image', 'meta_title', 'meta_description', 'meta_keywords'];

    protected $translatable = ['title', 'content', 'meta_title', 'meta_description', 'meta_keywords'];

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'slug_source',
            ]
        ];
    }

     public function getSlugSourceAttribute()
    {
        return $this->getTranslation('title', 'en');
    }

    public function scopeActive($query)
{
    return $query->where('status', 1);
}


    public function getCreatedAtAttribute()
    {
        return date('d-m-Y', strtotime($this->attributes['created_at']));
    }
}
