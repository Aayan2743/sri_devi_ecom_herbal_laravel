<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Telecaller extends Authenticatable
{
    use Notifiable;

    protected $table = 'telecallers';

    protected $fillable = [
        'name',
        'email',
        'mobile',
        'password',
        'profile_image',
        'is_active',
        'last_login_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password'      => 'hashed',
            'is_active'     => 'boolean',
            'last_login_at' => 'datetime',
        ];
    }

    public function calls(): HasMany
    {
        return $this->hasMany(TelecallerCall::class);
    }

    public function callLogs(): HasMany
    {
        return $this->hasMany(CustomerCallLog::class)
            ->latest();
    }
}
