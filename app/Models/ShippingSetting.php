<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShippingSetting extends Model
{
    use HasFactory;
    protected $table = 'shipping_settings';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = ['id', 'sender_id', 'sender_name', 'sender_email', 'sender_phone', 'sender_country', 'sender_governorate', 'sender_city', 'sender_district', 'sender_street', 'sender_building_no', 'sender_postcode', 'sender_secondary_number', 'sender_lat', 'sender_lng', 'shipping_provider', 'api_base_url', 'api_token', 'is_active'];
}
