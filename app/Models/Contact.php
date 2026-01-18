<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Contact extends Model
{
    use HasFactory , SoftDeletes;

    protected $fillable = [
    'user_id',
    'name',
    'email',
    'phone',
    'order_number',
    'products',
    'attachment',
    'message',
    'admin_reply',
    'is_read',
    'replay_status',
    'complaint_number',
    'return_address',
];


    protected function casts(): array
    {
        return [
            'is_read' => 'boolean',
            'replay_status' => 'boolean',
            'products' => 'array',

        ];
    }

    public static function searchContact($keyword)
    {
        return self::when($keyword, function ($query) use ($keyword) {
            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'like', '%' . $keyword . '%')->orWhere('phone', 'like', '%' . $keyword . '%');
            });
        });
    }

    public function scopeRead($query)
    {
        return $query->where('is_read', 1);
    }

    public function scopeUnread($query)
    {
        return $query->where('is_read', 0);
    }

    public function scopeAnswered($query)
    {
        return $query->where('replay_status', 1);
    }

    public function scopeUnanswered($query)
    {
        return $query->where('replay_status', 0);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function getUpdatedAtAttribute($value)
    {
        return date('d-m-Y H:i:s a', strtotime($value));
    }

    public function returnOrder()
{
    return $this->hasOne(ReturnOrders::class, 'complaint_id');
}

}
