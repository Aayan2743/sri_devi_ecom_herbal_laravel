<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Customer extends Authenticatable
{
    use Notifiable;

    protected $table = 'customers';

    protected $fillable = [
        'name',
        'email',
        'mobile',
        'profile_image',
        'password',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password'  => 'hashed',
            'is_active' => 'boolean',
        ];
    }
    public function addresses(): HasMany
    {
        return $this->hasMany(Address::class);
    }
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
    public function returns(): HasMany
    {
        return $this->hasMany(OrderReturn::class, 'customer_id');
    }

    public function wishlist(): HasOne
    {
        return $this->hasOne(Wishlist::class);
    }

    public function cart(): HasOne
    {
        return $this->hasOne(Cart::class);
    }
    public function telecallerCalls(): HasMany
    {
        return $this->hasMany(TelecallerCall::class);
    }

    public function cartItems(): HasManyThrough
    {
        return $this->hasManyThrough(
            CartItem::class,
            Cart::class,
            'customer_id',
            'cart_id',
            'id',
            'id'
        );
    }

    public function wishlistItems(): HasManyThrough
    {
        return $this->hasManyThrough(
            WishlistItem::class,
            Wishlist::class,
            'customer_id',
            'wishlist_id',
            'id',
            'id'
        );
    }

    public function callLogs(): HasMany
    {
        return $this->hasMany(CustomerCallLog::class)
            ->latest();
    }
}
