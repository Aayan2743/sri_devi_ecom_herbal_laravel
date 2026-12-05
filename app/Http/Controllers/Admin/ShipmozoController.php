<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Shipment;
use App\Models\ShipmentHistory;
use App\Models\ShippingMethod;
use App\Services\Shipping\ShipmozoService;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class ShipmozoController extends Controller
{
    public function calculateRates(
        Request $request,
        Order $order,
        ShipmozoService $shipmozo
    ) {
        // Validate package details entered by admin.
        $validated = $request->validate([
            'weight_g'     => ['required', 'numeric', 'gt:0'],
            'length_cm'    => ['required', 'numeric', 'gt:0'],
            'width_cm'     => ['required', 'numeric', 'gt:0'],
            'height_cm'    => ['required', 'numeric', 'gt:0'],
            'package_type' => ['required', 'in:SPS,MPS,B2B'],
            'rov_type'     => ['required', 'in:ROV_OWNER,ROV_CARRIER'],
        ]);

        // Only confirmed or processing orders can be shipped.
        if (! in_array($order->order_status, ['confirmed', 'processing', 'shipping_cancelled'])) {
            return response()->json([
                'success' => false,
                'message' => 'Shipping is available only for confirmed or processing orders.',
            ], 422);
        }

        // Load the delivery address.
        $order->loadMissing('address');

        if (! $order->address) {
            return response()->json([
                'success' => false,
                'message' => 'Customer delivery address is not available.',
            ], 422);
        }

        $pickupPincode   = config('services.shipmozo.pickup_pincode');
        $deliveryPincode = $order->address->pincode;

        if (empty($pickupPincode) || empty($deliveryPincode)) {
            return response()->json([
                'success' => false,
                'message' => 'Pickup or delivery pincode is missing.',
            ], 422);
        }

        // Convert website payment method to Shipmozo payment type.
        $paymentType = strtolower($order->payment_method) === 'cod'
            ? 'COD'
            : 'PREPAID';

        $requestData = [
            'pickup_pincode'   => (string) $pickupPincode,
            'delivery_pincode' => (string) $deliveryPincode,
            'payment_type'     => $paymentType,
            'shipment_type'    => 'FORWARD',
            'order_amount'     => (float) $order->total_amount,
            'type_of_package'  => $validated['package_type'],
            'rov_type'         => $validated['rov_type'],
            'weight'           => (float) $validated['weight_g'],
            'dimensions'       => [
                [
                    'no_of_box' => '1',
                    'length'    => (string) $validated['length_cm'],
                    'width'     => (string) $validated['width_cm'],
                    'height'    => (string) $validated['height_cm'],
                ],
            ],
        ];

        // COD amount is required for COD shipments.
        if ($paymentType === 'COD') {
            $requestData['cod_amount'] = (float) $order->total_amount;
        }

        try {
            $result = $shipmozo->post(
                'rate-calculator',
                $requestData
            );

            return response()->json([
                'success' => true,
                'message' => 'Shipping rates fetched successfully.',
                'data'    => $result['data'] ?? [],
            ]);

        } catch (RuntimeException $exception) {

            Log::warning('Shipmozo rate calculation failed', [
                'order_id' => $order->id,
                'message'  => $exception->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => $exception->getMessage(),
            ], 422);
        }
    }

    public function pushOrder(
        Request $request,
        Order $order,
        ShipmozoService $shipmozo
    ) {
        $validated = $request->validate([
            'weight_g'     => ['required', 'numeric', 'gt:0', 'max:70000'],
            'length_cm'    => ['required', 'numeric', 'gt:0'],
            'width_cm'     => ['required', 'numeric', 'gt:0'],
            'height_cm'    => ['required', 'numeric', 'gt:0'],
            'package_type' => ['required', 'in:SPS,MPS,B2B'],
            'rov_type'     => ['required', 'in:ROV_OWNER,ROV_CARRIER'],
        ]);

        if (! in_array($order->order_status, ['confirmed', 'processing'])) {
            return response()->json([
                'success' => false,
                'message' => 'Only confirmed or processing orders can be shipped.',
            ], 422);
        }

        $order->load([
            'customer',
            'address',
            'items.product.category',
        ]);

        if (! $order->customer || ! $order->address || $order->items->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Customer, delivery address or order items are missing.',
            ], 422);
        }

        if (empty($order->customer->email)) {
            return response()->json([
                'success' => false,
                'message' => 'Customer email is required for Shipmozo.',
            ], 422);
        }

        $address = $order->address;

        $pickupPincode = config('services.shipmozo.pickup_pincode');
        $warehouseId   = config('services.shipmozo.warehouse_id');

        if (! $pickupPincode || ! $warehouseId || ! $address->pincode) {
            return response()->json([
                'success' => false,
                'message' => 'Pickup warehouse or delivery pincode configuration is missing.',
            ], 422);
        }

        foreach ($order->items as $item) {
            if (empty($item->hsn_code)) {
                return response()->json([
                    'success' => false,
                    'message' => 'HSN code is missing for product: ' . $item->product_name,
                ], 422);
            }
        }

        $shippingMethod = ShippingMethod::where('code', 'shipmozo')
            ->where('is_active', true)
            ->first();

        if (! $shippingMethod) {
            return response()->json([
                'success' => false,
                'message' => 'Shipmozo shipping method is not active.',
            ], 422);
        }

        // Generate a stable merchant order ID (maximum 20 characters).
        $merchantOrderId = 'SDH' . str_pad(
            (string) $order->id,
            17,
            '0',
            STR_PAD_LEFT
        );

        $paymentType = strtolower($order->payment_method) === 'cod'
            ? 'COD'
            : 'PREPAID';

        $productDetails = $order->items->map(function ($item) {
            return [
                'name'             => $item->product_name,
                'sku_number'       => $item->sku ?: 'NA',
                'quantity'         => (int) $item->quantity,
                'hsn'              => $item->hsn_code,
                'unit_price'       => (float) $item->price,
                'product_category' => $item->product?->category?->name ?? 'Other',
            ];
        })->values()->all();

        $addressLineTwo = trim(
            ($address->address_line2 ?? '') . ' ' . ($address->landmark ?? '')
        );

        $requestData = [
            'order_id'                   => $merchantOrderId,
            'order_date'                 => $order->created_at->format('Y-m-d'),
            'order_type'                 => 'ESSENTIALS',

            'consignee_name'             => $address->name,
            'consignee_phone'            => $address->mobile,
            'consignee_email'            => $order->customer->email,

            'consignee_address_line_one' => $address->address_line1,
            'consignee_address_line_two' => $addressLineTwo ?: $address->address_line1,
            'consignee_pin_code'         => $address->pincode,
            'consignee_city'             => $address->city,
            'consignee_state'            => $address->state,

            'product_detail'             => $productDetails,

            'payment_type'               => $paymentType,
            'weight'                     => (float) $validated['weight_g'],
            'length'                     => (float) $validated['length_cm'],
            'width'                      => (float) $validated['width_cm'],
            'height'                     => (float) $validated['height_cm'],

            'warehouse_id'               => (string) $warehouseId,
            'type_of_package'            => $validated['package_type'],
        ];

        if ($paymentType === 'COD') {
            $requestData['cod_amount'] = (float) $order->total_amount;
        }

        /*
     * Create or lock the local shipment before calling Shipmozo.
     * This prevents simultaneous requests from pushing the same order twice.
     */
        try {
            $shipment = DB::transaction(function () use (
                $order,
                $shippingMethod,
                $validated
            ) {
                $shipment = Shipment::where('order_id', $order->id)
                    ->lockForUpdate()
                    ->first();

                if ($shipment && $shipment->external_order_id) {
                    return $shipment;
                }

                if ($shipment && $shipment->status === 'push_pending') {
                    return $shipment;
                }

                if ($shipment && $shipment->status === 'push_unknown') {
                    return $shipment;
                }

                if ($shipment && $shipment->shipping_method_id != $shippingMethod->id) {
                    throw new \RuntimeException(
                        'This order already has a shipment with another shipping method.'
                    );
                }

                if (! $shipment) {
                    $shipment           = new Shipment();
                    $shipment->order_id = $order->id;
                }

                $shipment->shipping_method_id = $shippingMethod->id;

                $shipment->weight_g  = $validated['weight_g'];
                $shipment->length_cm = $validated['length_cm'];
                $shipment->width_cm  = $validated['width_cm'];
                $shipment->height_cm = $validated['height_cm'];

                $shipment->package_type = $validated['package_type'];
                $shipment->rov_type     = $validated['rov_type'];

                $shipment->status = 'push_pending';
                $shipment->save();

                return $shipment;
            });

            if ($shipment->external_order_id) {
                return response()->json([
                    'success'           => true,
                    'message'           => 'This order has already been pushed to Shipmozo.',
                    'external_order_id' => $shipment->external_order_id,
                ]);
            }

            if ($shipment->status === 'push_pending' &&
                empty($shipment->external_order_id)) {
                // The current request may have just created it.
                // Existing pending requests must not be submitted again.
                if ($shipment->wasRecentlyCreated === false) {
                    return response()->json([
                        'success' => false,
                        'message' => 'A Shipmozo push is already in progress. Please check the shipment before retrying.',
                    ], 409);
                }
            }

            // Push the order to Shipmozo.
            $result = $shipmozo->post('push-order', $requestData);

            $externalOrderId = $result['data']['order_id'] ?? null;
            $referenceId     = $result['data']['refrence_id'] ?? null;

            if (! $externalOrderId) {
                $shipment->update([
                    'status'       => 'push_unknown',
                    'api_response' => $result,
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'Shipmozo response did not contain an order ID. Please verify the order in Shipmozo before retrying.',
                ], 422);
            }

            $shipment->update([
                'external_order_id'    => $externalOrderId,
                'external_shipment_id' => $referenceId,
                'api_response'         => $result,
                'status'               => 'pending',
            ]);

            return response()->json([
                'success'           => true,
                'message'           => 'Order successfully pushed to Shipmozo.',
                'external_order_id' => $externalOrderId,
                'reference_id'      => $referenceId,
            ]);

        } catch (ConnectionException $exception) {

            if (isset($shipment)) {
                $shipment->update([
                    'status' => 'push_unknown',
                    'notes'  => 'Shipmozo connection timed out. Verify the order in Shipmozo before retrying.',
                ]);
            }

            Log::warning('Shipmozo push order connection error', [
                'order_id' => $order->id,
                'message'  => $exception->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Shipmozo connection failed. Verify whether the order was created before retrying.',
            ], 503);

        } catch (\RuntimeException $exception) {

            if (isset($shipment) && ! $shipment->external_order_id) {
                $shipment->update([
                    'status' => 'push_failed',
                    'notes'  => $exception->getMessage(),
                ]);
            }

            Log::warning('Shipmozo push order failed', [
                'order_id' => $order->id,
                'message'  => $exception->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => $exception->getMessage(),
            ], 422);
        }
    }

    public function assignCourier(
        Request $request,
        Order $order,
        ShipmozoService $shipmozo
    ) {
        $validated = $request->validate([
            'courier_id' => ['required', 'string', 'max:100'],
        ]);

        $shipment = Shipment::where('order_id', $order->id)
            ->whereHas('shippingMethod', function ($query) {
                $query->where('code', 'shipmozo');
            })
            ->first();

        if (! $shipment || empty($shipment->external_order_id)) {
            return response()->json([
                'success' => false,
                'message' => 'Push this order to Shipmozo before assigning a courier.',
            ], 422);
        }

        if (! in_array($shipment->status, ['pending'])) {
            return response()->json([
                'success' => false,
                'message' => 'This shipment is not available for courier assignment. Current status: ' . $shipment->status,
            ], 422);
        }

        try {
            $result = $shipmozo->post('assign-courier', [
                'order_id'   => $shipment->external_order_id,
                'courier_id' => $validated['courier_id'],
            ]);

            $apiResponse                   = $shipment->api_response ?? [];
            $apiResponse['assign_courier'] = $result;

            $shipment->update([
                'external_courier_id' => $validated['courier_id'],
                'api_response'        => $apiResponse,
                'status'              => 'assigned',
            ]);

            $order->update([
                'order_status' => 'shipped',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Courier assigned successfully. Order status updated to shipped.',
                'data'    => $result['data'] ?? [],
            ]);

        } catch (ConnectionException $exception) {

            $shipment->update([
                'status' => 'assign_unknown',
                'notes'  => 'Courier assignment connection failed. Verify the shipment in Shipmozo before retrying.',
            ]);

            Log::warning('Shipmozo courier assignment connection error', [
                'order_id' => $order->id,
                'message'  => $exception->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Connection failed. Verify courier assignment in Shipmozo before retrying.',
            ], 503);

        } catch (RuntimeException $exception) {

            Log::warning('Shipmozo courier assignment failed', [
                'order_id' => $order->id,
                'message'  => $exception->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => $exception->getMessage(),
            ], 422);
        }
    }

    public function cancelShipment(
        Request $request,
        Order $order,
        ShipmozoService $shipmozo
    ) {
        $validated = $request->validate([
            'remarks' => ['required', 'string', 'max:1000'],
        ]);

        $shipment = Shipment::where('order_id', $order->id)
            ->whereHas('shippingMethod', function ($query) {
                $query->where('code', 'shipmozo');
            })
            ->first();

        if (! $shipment || empty($shipment->external_order_id)) {
            return response()->json([
                'success' => false,
                'message' => 'Shipmozo shipment not found.',
            ], 404);
        }

        $apiResponse = $shipment->api_response ?? [];

        $awbNumber = $shipment->awb_number ?? data_get($apiResponse, 'assign_courier.data.awb_number');

        if (empty($awbNumber)) {
            return response()->json([
                'success' => false,
                'message' => 'AWB number not found.',
            ], 422);
        }

        if ($shipment->status === 'cancelled') {
            return response()->json([
                'success' => false,
                'message' => 'Shipment is already cancelled.',
            ], 422);
        }

        $oldStatus = $shipment->status;

        try {
            $result = $shipmozo->post('cancel-order', [
                'order_id'   => $shipment->external_order_id,
                'awb_number' => $awbNumber,
            ]);

            $apiResponse['cancel_order'] = $result;

            DB::transaction(function () use (
                $shipment,
                $order,
                $oldStatus,
                $validated,
                $apiResponse,
                $awbNumber
            ) {
                $shipment->update([
                    'awb_number'   => $awbNumber,
                    'status'       => 'cancelled',
                    'api_response' => $apiResponse,
                    'notes'        => $validated['remarks'],
                ]);

                $order->update([
                    'order_status' => 'shipping_cancelled',
                ]);

                ShipmentHistory::create([
                    'shipment_id' => $shipment->id,
                    'action'      => 'cancelled',
                    'old_value'   => $oldStatus,
                    'new_value'   => 'cancelled',
                    'reason'      => $validated['remarks'],
                    'changed_by'  => auth()->id(),
                ]);
            });

            return response()->json([
                'success' => true,
                'message' => 'Shipmozo shipment cancelled successfully.',
                'data'    => $result['data'] ?? [],
            ]);

        } catch (ConnectionException $exception) {

            DB::transaction(function () use (
                $shipment,
                $oldStatus,
                $validated
            ) {
                $shipment->update([
                    'status' => 'cancel_unknown',
                    'notes'  => 'Cancellation result unknown. Verify in Shipmozo dashboard.',
                ]);

                ShipmentHistory::create([
                    'shipment_id' => $shipment->id,
                    'action'      => 'cancel_unknown',
                    'old_value'   => $oldStatus,
                    'new_value'   => 'cancel_unknown',
                    'reason'      => $validated['remarks']
                    . ' | Connection failed; verify cancellation in Shipmozo.',
                    'changed_by'  => auth()->id(),
                ]);
            });

            Log::warning('Shipmozo cancellation connection failed.', [
                'order_id'    => $order->id,
                'shipment_id' => $shipment->id,
                'error'       => $exception->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Cancellation result is unknown. Verify the shipment in Shipmozo before retrying.',
            ], 503);

        } catch (RuntimeException $exception) {

            ShipmentHistory::create([
                'shipment_id' => $shipment->id,
                'action'      => 'cancel_failed',
                'old_value'   => $oldStatus,
                'new_value'   => $oldStatus,
                'reason'      => $validated['remarks']
                . ' | API error: ' . $exception->getMessage(),
                'changed_by'  => auth()->id(),
            ]);

            Log::warning('Shipmozo cancellation failed.', [
                'order_id'    => $order->id,
                'shipment_id' => $shipment->id,
                'error'       => $exception->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => $exception->getMessage(),
            ], 422);
        }
    }

    public function printLabel(
        \App\Models\Shipment $shipment,
        \App\Services\Shipping\ShipmozoService $shipmozo
    ) {
        abort_unless(
            $shipment->shippingMethod?->code === 'shipmozo',
            404,
            'Shipmozo shipment not found.'
        );

        abort_unless(
            ! empty($shipment->awb_number),
            404,
            'AWB number is not available.'
        );

        $response = $shipmozo->get(
            'get-order-label/' . rawurlencode($shipment->awb_number) . '?type_of_label=PDF'
        );

        $labelData = $response['data'][0] ?? null;

        abort_unless(
            ($labelData['type'] ?? null) === 'BASE64',
            502,
            'Shipmozo did not return a Base64 label.'
        );

        $base64Label = $labelData['label'] ?? '';

        if (! preg_match('/^data:image\/png;base64,(.+)$/s', $base64Label, $matches)) {
            abort(502, 'Invalid shipping label image format.');
        }

        $image = base64_decode($matches[1], true);

        abort_unless($image !== false, 502, 'Unable to decode shipping label.');

        return response($image)
            ->header('Content-Type', 'image/png')
            ->header(
                'Content-Disposition',
                'inline; filename="shipping-label-' . $shipment->awb_number . '.png"'
            );
    }

}
