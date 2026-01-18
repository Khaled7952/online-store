<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Slider extends Model
{
    use HasTranslations;
    protected $translatable = ['note'];
    protected $fillable = ['id','file_name'];


    public function getFileNameAttribute($file_name)
    {
        return 'uploads/sliders/'.$file_name;
    }
    public function getCreatedAtAttribute()
    {
        return date('d-m-Y',strtotime($this->attributes['created_at']));
    }
}
