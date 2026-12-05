<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Shipment;

class ShipmentHistoryController extends Controller
{
    public function show(Shipment $shipment)
    {
        $shipment->load([
            'order.customer',
            'shippingMethod',
            'histories.changedBy',
        ]);

        $histories = $shipment->histories()
            ->with('changedBy')
            ->latest()
            ->get();

        return view('admin.shipments.history', compact(
            'shipment',
            'histories'
        ));
    }
}
