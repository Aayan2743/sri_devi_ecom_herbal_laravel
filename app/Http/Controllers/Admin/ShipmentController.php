<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Shipment;
use App\Models\ShipmentHistory;
use App\Models\ShippingMethod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ShipmentController extends Controller
{
    public function index(Request $request)
    {
        $query = Shipment::query()
            ->with([
                'order:id,order_number,customer_id',
                'order.customer:id,name,email',
                'shippingMethod:id,name,code',
            ]);

        // Search by order number, tracking number or AWB
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('tracking_number', 'like', "%{$search}%")
                    ->orWhere('awb_number', 'like', "%{$search}%")
                    ->orWhereHas('order', function ($orderQuery) use ($search) {
                        $orderQuery->where('order_number', 'like', "%{$search}%");
                    });
            });
        }

        // Filter by shipment status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by courier
        if ($request->filled('shipping_method_id')) {
            $query->where('shipping_method_id', $request->shipping_method_id);
        }

        $shipments = $query
            ->latest()
            ->paginate(15)
            ->withQueryString();
        $shippingMethods = \App\Models\ShippingMethod::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get(['id', 'name']);

        return view('admin.shipments.index', compact('shipments', 'shippingMethods'));
    }

    public function create()
    {
        $orders = Order::query()
            ->with('customer:id,name,email')
            ->latest()
            ->limit(100)
            ->get(['id', 'order_number', 'customer_id', 'total_amount']);

        $shippingMethods = ShippingMethod::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get(['id', 'name', 'type']);

        return view('admin.shipments.create', compact(
            'orders',
            'shippingMethods'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'order_id'           => ['required', 'exists:orders,id'],

            'shipping_method_id' => [
                'required',
                'exists:shipping_methods,id',
            ],

            'tracking_number'    => ['nullable', 'string', 'max:255'],
            'awb_number'         => ['nullable', 'string', 'max:255'],
            'courier_name'       => ['nullable', 'string', 'max:255'],

            'shipping_charge'    => ['required', 'numeric', 'min:0'],

            'notes'              => ['nullable', 'string'],
        ]);

        $shippingMethod = ShippingMethod::query()
            ->where('is_active', true)
            ->findOrFail($validated['shipping_method_id']);

        DB::transaction(function () use ($validated, $shippingMethod) {

            $shipment = \App\Models\Shipment::create([
                'order_id'           => $validated['order_id'],
                'shipping_method_id' => $shippingMethod->id,
                'tracking_number'    => $validated['tracking_number'] ?? null,
                'awb_number'         => $validated['awb_number'] ?? null,
                'courier_name'       => $validated['courier_name'] ?? $shippingMethod->name,
                'status'             => 'pending',
                'shipping_charge'    => $validated['shipping_charge'],
                'notes'              => $validated['notes'] ?? null,
            ]);

            ShipmentHistory::create([
                'shipment_id' => $shipment->id,
                'action'      => 'shipment_created',
                'old_value'   => null,
                'new_value'   => $shippingMethod->name,
                'reason'      => 'Initial shipment created by admin.',
                'changed_by'  => auth()->id(),
            ]);
        });

        return redirect()
            ->route('admin.shipments.index')
            ->with('success', 'Shipment created successfully.');
    }
}
