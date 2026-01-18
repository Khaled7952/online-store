<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = ['name', 'mobile', 'password', 'country_id', 'governorate_id', 'city_id', 'is_active', 'is_mobile_verified', 'mobile_verified_at'];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = ['password', 'remember_token'];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'mobile_verified_at' => 'datetime',
            'is_mobile_verified' => 'boolean',
            'is_active' => 'boolean',
            'password' => 'hashed',
        ];
    }

    public function getStatusTranslated()
    {
        return $this->is_active ? __('dashboard.active') : __('dashboard.inactive');
    }

    // Relation For Locations

    public function country()
    {
        return $this->belongsTo(Country::class, 'country_id');
    }

    public function contacts()
{
    return $this->hasMany(Contact::class, 'user_id')->withTrashed();
}


    public function governorate()
    {
        return $this->belongsTo(Governrate::class, 'governorate_id');
    }
    public function city()
    {
        return $this->belongsTo(City::class, 'city_id');
    }

    public function orders()
    {
        return $this->hasMany(Order::class, 'user_id');
    }

    public function wishlists()
    {
        return $this->hasMany(Wishlist::class, 'user_id');
    }

    // user & cart
    public function cart()
    {
        return $this->hasOne(Cart::class, 'user_id');
    }

    public function reviews()
    {
        return $this->hasMany(ProductPreview::class, 'user_id');
    }

    // accessors
    public function getCreatedAtAttribute($value)
    {
        return date('d/m/Y h:i a', strtotime($value));
    }

    public function getMobileVerifiedAtAttribute($value)
    {
        return $value ? date('d/m/Y H:i a', strtotime($value)) : null;
    }

    public function coupons()
    {
        return $this->belongsToMany(Coupon::class, 'coupon_user')->withTimestamps();
    }
}
