<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class HeaderMenu extends Model
{
    use HasTranslations;

    protected $fillable = [
        'name',
        'url',
        'parent_id',
        'target',
        'order',
        'is_active',
    ];

    public $translatable = ['name'];

    public function parent()
    {
        return $this->belongsTo(HeaderMenu::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(HeaderMenu::class, 'parent_id')->orderBy('order', 'asc');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function activeChildren()
{
    return $this->hasMany(HeaderMenu::class, 'parent_id')
                ->where('is_active', true)
                ->orderBy('order', 'asc');
}

}
