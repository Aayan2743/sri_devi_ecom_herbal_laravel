<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CustomerCallLog extends Model
{
    protected $fillable = [
        'customer_id',
        'telecaller_id',
        'call_type',
        'call_status',
        'lead_source',
        'call_outcome',
        'remarks',
        'next_followup_at',
        'followup_status',
    ];

    protected function casts(): array
    {
        return [
            'next_followup_at' => 'datetime',
        ];
    }

    // Customer who was contacted
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    // Telecaller who made or received the call
    public function telecaller(): BelongsTo
    {
        return $this->belongsTo(Telecaller::class);
    }
}
