<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $primaryKey = 'order_id';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $guarded = [];

    /*----------------------------------------
    | علاقات Relationships
    ----------------------------------------*/
public function orderItems()
{
    return $this->hasMany(OrderItem::class, 'order_id', 'order_id');
}


    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /*----------------------------------------
    | Accessors
    ----------------------------------------*/
    public function getCreatedAtAttribute($value)
    {
        return date('d-m-Y', strtotime($value));
    }

    public function getTotalPriceFormattedAttribute()
    {
        return number_format($this->total_price, 2, '.', ',');
    }

    /*----------------------------------------
    | Scopes
    ----------------------------------------*/
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopePaid($query)
    {
        return $query->where('status', 'paid');
    }

    public function scopeCancelled($query)
    {
        return $query->where('status', 'cancelled');
    }

    public function scopeDelivered($query)
    {
        return $query->where('status', 'delivered');
    }

    /*----------------------------------------
    | وظائف إضافية مستقبلية
    ----------------------------------------*/

    // 🔹 لربط رقم التتبع مع شركة الشحن
    public function hasTrackingNumber(): bool
    {
        return !empty($this->tracking_number);
    }

    // 🔹 لمعرفة إن كان الطلب مدفوع بالفعل
    public function isPaid(): bool
    {
        return $this->status === 'paid';
    }
}
