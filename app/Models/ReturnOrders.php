<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ReturnOrders extends Model
{
     use HasFactory, SoftDeletes;

    protected $fillable = [
        'complaint_id',
        'products',
        'shipping_cost',
        'refund_total',
        'status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'products' => 'array',
            'shipping_cost' => 'decimal:2',
            'refund_total' => 'decimal:2',
        ];
    }

    public function complaint()
    {
        return $this->belongsTo(Contact::class, 'complaint_id');
    }
}
