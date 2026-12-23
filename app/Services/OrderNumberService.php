<?php
namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\DB;

class OrderNumberService
{
    public function generate(string $type): string
    {
        $prefix = match ($type) {
            'telecaller' => 'TEL-ORD',
            'online', 'customer' => 'CUS-ORD',
            default      => throw new \InvalidArgumentException('Invalid order type'),
        };

        return DB::transaction(function () use ($prefix) {

            // Lock the latest order to generate a shared count
            $lastOrder = Order::query()
                ->where(function ($query) {
                    $query->where('order_number', 'like', 'CUS-ORD-%')
                        ->orWhere('order_number', 'like', 'TEL-ORD-%');
                })
                ->orderByDesc('id')
                ->lockForUpdate()
                ->first();

            $nextNumber = $lastOrder
                ? ((int) substr($lastOrder->order_number, -4)) + 1
                : 1;

            return $prefix . '-' . now()->format('Ymd') . '-' .
            str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
        });
    }
}
