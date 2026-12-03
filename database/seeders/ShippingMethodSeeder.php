<?php
namespace Database\Seeders;

use App\Models\ShippingMethod;
use Illuminate\Database\Seeder;

class ShippingMethodSeeder extends Seeder
{
    public function run(): void
    {
        $shippingMethods = [
            [
                'name'       => 'Shiprocket',
                'code'       => 'shiprocket',
                'type'       => 'api',
                'provider'   => 'shiprocket',
                'is_active'  => true,
                'sort_order' => 1,
            ],
            [
                'name'       => 'DTDC',
                'code'       => 'dtdc',
                'type'       => 'api',
                'provider'   => 'dtdc',
                'is_active'  => true,
                'sort_order' => 2,
            ],
            [
                'name'       => 'Manual Shipping',
                'code'       => 'manual',
                'type'       => 'manual',
                'provider'   => null,
                'is_active'  => true,
                'sort_order' => 3,
            ],
        ];

        foreach ($shippingMethods as $method) {
            ShippingMethod::updateOrCreate(
                ['code' => $method['code']],
                $method
            );
        }
    }
}
