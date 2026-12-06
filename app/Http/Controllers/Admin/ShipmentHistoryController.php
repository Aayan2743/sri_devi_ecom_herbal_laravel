<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Shipment;

class ShipmentHistoryController extends Controller
{

    public function show(Shipment $shipment)
    {
        // Load the order and all its shipment attempts.
        $shipment->load([
            'order.customer',
            'order.shipments.shippingMethod',
            'order.shipments.histories.changedBy',
            'shippingMethod',
            'histories.changedBy',
        ]);

        // Get every shipment attempt for this order.
        $shipments = $shipment->order->shipments
            ->sortBy('id')
            ->values();

        // Keep compatibility with your existing Blade view.
        $histories = $shipment->histories()
            ->with('changedBy')
            ->oldest()
            ->get();

        return view('admin.shipments.history', compact(
            'shipment',
            'shipments',
            'histories'
        ));
    }

}
