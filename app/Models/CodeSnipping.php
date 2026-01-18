<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CodeSnipping extends Model
{
    use HasFactory;
    protected $fillable = ['header_code', 'body_code', 'footer_code'];
}
