<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TelecallerCheckoutPaymentLink extends Model
{
    protected $fillable = [
        'telecaller_checkout_id',
        'generated_by_telecaller_id',
        'token_hash',
        'status',
        'expires_at',
        'used_at',
    ];

    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
            'used_at'    => 'datetime',
        ];
    }

    public function checkout(): BelongsTo
    {
        return $this->belongsTo(
            TelecallerCheckout::class,
            'telecaller_checkout_id'
        );
    }

    public function generatedBy(): BelongsTo
    {
        return $this->belongsTo(
            Telecaller::class,
            'generated_by_telecaller_id'
        );
    }
}
