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
            'online'     => 'ONL-ORD',
            default      => throw new \InvalidArgumentException('Invalid order type'),
        };

        $date = now()->format('Ymd');
        $base = "{$prefix}-{$date}-";

        return DB::transaction(function () use ($base) {

            $lastOrder = Order::query()
                ->where('order_number', 'like', $base . '%')
                ->orderByRaw('CAST(SUBSTRING_INDEX(order_number, "-", -1) AS UNSIGNED) DESC')
                ->lockForUpdate()
                ->first();

            $nextNumber = $lastOrder
                ? ((int) substr($lastOrder->order_number, -2)) + 1
                : 1;

            return $base . str_pad($nextNumber, 2, '0', STR_PAD_LEFT);
        });
    }
}
