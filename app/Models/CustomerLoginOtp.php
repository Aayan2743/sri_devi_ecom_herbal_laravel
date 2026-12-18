<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerLoginOtp extends Model
{
    protected $fillable = [
        'mobile',
        'otp_hash',
        'expires_at',
        'verified_at',
        'attempts',
        'last_sent_at',
        'purpose',
        'name',
        'email',
    ];

    protected function casts(): array
    {
        return [
            'expires_at'   => 'datetime',
            'verified_at'  => 'datetime',
            'last_sent_at' => 'datetime',
            'attempts'     => 'integer',
        ];
    }
}
