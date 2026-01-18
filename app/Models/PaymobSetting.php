<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymobSetting extends Model
{
        protected $fillable = [
        'status',
        'base_url',
        'hmac',
        'api_key',
        'secret_key',
        'public_key',
        'integration_id',
        'iframe_id',
    ];

}
