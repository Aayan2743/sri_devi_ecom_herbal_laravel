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
use Illuminate\Support\Str;
use RuntimeException;

class ShipmozoController extends Controller
{

    public function calculateRates(
        Request $request,
        Order $order,
        ShipmozoService $shipmozo
    ) {
        // Validate package details.
        $validated = $request->validate([
            'weight_g'     => ['required', 'numeric', 'gt:0', 'max:70000'],
            'length_cm'    => ['required', 'numeric', 'gt:0'],
            'width_cm'     => ['required', 'numeric', 'gt:0'],
            'height_cm'    => ['required', 'numeric', 'gt:0'],
            'package_type' => ['required', 'in:SPS,MPS,B2B'],
            'rov_type'     => ['required', 'in:ROV_OWNER,ROV_CARRIER'],
        ]);

        // Validate order status.
        if (! in_array($order->order_status, [
            'confirmed',
            'processing',
            'shipping_cancelled',
            'pending',
            'shipped',
        ])) {
            return response()->json([
                'success' => false,
                'message' => 'Shipping rates are not available for this order status.',
            ], 422);
        }

        // Load delivery address.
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

        // Get Shipmozo shipping method.
        $shippingMethod = ShippingMethod::where('code', 'shipmozo')
            ->where('is_active', true)
            ->first();

        if (! $shippingMethod) {
            return response()->json([
                'success' => false,
                'message' => 'Shipmozo shipping method is not active.',
            ], 422);
        }

        // Get latest shipment attempt.
        $shipment = Shipment::where('order_id', $order->id)
            ->where('shipping_method_id', $shippingMethod->id)
            ->latest('id')
            ->first();

        /*
     * If there is no shipment, or the previous shipment
     * was cancelled, rates can still be calculated.
     *
     * The actual new shipment record is created by pushOrder().
     */
        if ($shipment) {

            if (in_array($shipment->status, [
                'push_pending',
                'push_unknown',
                'assign_unknown',
            ])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Previous shipment operation is pending or unknown. Verify Shipmozo before proceeding.',
                ], 422);
            }

            if ($shipment->status !== 'cancelled' && ! empty($shipment->external_order_id)) {
                return response()->json([
                    'success' => false,
                    'message' => 'This shipment is already pushed. Cancel the existing shipment before creating another shipment attempt.',
                ], 422);
            }
        }

        // Convert payment method.
        $paymentType = strtolower($order->payment_method) === 'cod'
            ? 'COD'
            : 'PREPAID';

        // Prepare rate calculator request.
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

        if ($paymentType === 'COD') {
            $requestData['cod_amount'] = (float) $order->total_amount;
        }

        try {

            // Fetch rates from Shipmozo.
            $result = $shipmozo->post(
                'rate-calculator',
                $requestData
            );

            // Save package details to the current shipment attempt,
            // but do not overwrite a cancelled shipment.
            if ($shipment && $shipment->status !== 'cancelled') {
                $shipment->update([
                    'weight_g'      => $validated['weight_g'],
                    'length_cm'     => $validated['length_cm'],
                    'width_cm'      => $validated['width_cm'],
                    'height_cm'     => $validated['height_cm'],
                    'package_type'  => $validated['package_type'],
                    'rov_type'      => $validated['rov_type'],
                    'rate_response' => $result,
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Shipping rates fetched successfully.',
                'data'    => $result['data'] ?? [],
            ]);

        } catch (ConnectionException $exception) {

            Log::warning('Shipmozo rate calculation connection error', [
                'order_id' => $order->id,
                'message'  => $exception->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Unable to connect to Shipmozo. Please try again.',
            ], 503);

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

        // Validate order status.
        if (! in_array($order->order_status, [
            'confirmed',
            'processing',
            'pending',
            'shipping_cancelled',
        ])) {
            return response()->json([
                'success' => false,
                'message' => 'This order cannot be shipped in its current status.',
            ], 422);
        }

        // Load order relationships.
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

        // Validate HSN codes.
        foreach ($order->items as $item) {
            if (empty($item->hsn_code)) {
                return response()->json([
                    'success' => false,
                    'message' => 'HSN code is missing for product: ' . $item->product_name,
                ], 422);
            }
        }

        // Get active Shipmozo shipping method.
        $shippingMethod = ShippingMethod::where('code', 'shipmozo')
            ->where('is_active', true)
            ->first();

        if (! $shippingMethod) {
            return response()->json([
                'success' => false,
                'message' => 'Shipmozo shipping method is not active.',
            ], 422);
        }

        // Generate a unique merchant order ID (20 characters).
        $merchantOrderId = 'SDH'
        . str_pad((string) $order->id, 10, '0', STR_PAD_LEFT)
        . strtoupper(Str::random(7));

        $paymentType = strtolower($order->payment_method) === 'cod'
            ? 'COD'
            : 'PREPAID';

        // Prepare product details.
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
            ($address->address_line2 ?? '') . ' ' .
            ($address->landmark ?? '')
        );

        // Prepare Shipmozo push-order request.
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

        try {

            /*
         * Create or retrieve the latest shipment attempt.
         * Lock the order to prevent simultaneous pushes.
         */
            $shipment = DB::transaction(function () use (
                $order,
                $shippingMethod,
                $validated
            ) {

                Order::whereKey($order->id)
                    ->lockForUpdate()
                    ->first();

                $shipment = Shipment::where('order_id', $order->id)
                    ->latest('id')
                    ->lockForUpdate()
                    ->first();

                if ($shipment) {

                    // Previous shipment was cancelled.
                    // Create a completely new shipment attempt.
                    if ($shipment->status === 'cancelled') {
                        $shipment = null;
                    }

                    // A push is already in progress or its result is unknown.
                    elseif (in_array($shipment->status, [
                        'push_pending',
                        'push_unknown',
                    ])) {
                        throw new \RuntimeException(
                            'A Shipmozo push is already in progress or its result is unknown. Verify Shipmozo before retrying.'
                        );
                    }

                    // Already successfully pushed.
                    elseif (! empty($shipment->external_order_id)) {
                        throw new \RuntimeException(
                            'ALREADY_PUSHED:' . $shipment->external_order_id
                        );
                    }
                }

                // Check shipping method.
                if (
                    $shipment &&
                    $shipment->shipping_method_id != $shippingMethod->id
                ) {
                    throw new \RuntimeException(
                        'This order already has a shipment with another shipping method.'
                    );
                }

                // Create new attempt or reuse a push_failed attempt.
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

                $shipment->status         = 'push_pending';
                $shipment->current_status = 'push_pending';

                $shipment->save();

                return $shipment;
            });

            // Push order to Shipmozo.
            $result = $shipmozo->post('push-order', $requestData);

            $externalOrderId = $result['data']['order_id'] ?? null;

            $referenceId = $result['data']['refrence_id'] ?? $result['data']['reference_id'] ?? null;

            if (! $externalOrderId) {
                $shipment->update([
                    'status'         => 'push_unknown',
                    'current_status' => 'push_unknown',
                    'api_response'   => $result,
                    'notes'          => 'Shipmozo response did not contain an order ID. Verify the remote order.',
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'Shipmozo response did not contain an order ID. Verify the order in Shipmozo before retrying.',
                ], 422);
            }

            // Save successful Shipmozo response.
            $shipment->update([
                'external_order_id'    => $externalOrderId,
                'external_shipment_id' => $referenceId,
                'api_response'         => $result,
                'status'               => 'pending',
                'current_status'       => 'pending',
                'notes'                => null,
            ]);

            return response()->json([
                'success'           => true,
                'message'           => 'Order successfully pushed to Shipmozo.',
                'shipment_id'       => $shipment->id,
                'external_order_id' => $externalOrderId,
                'reference_id'      => $referenceId,
            ]);

        } catch (ConnectionException $exception) {

            if (isset($shipment)) {
                $shipment->update([
                    'status'         => 'push_unknown',
                    'current_status' => 'push_unknown',
                    'notes'          => 'Shipmozo connection failed. Verify the remote order before retrying.',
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

            $message = $exception->getMessage();

            if (str_starts_with($message, 'ALREADY_PUSHED:')) {
                return response()->json([
                    'success'           => true,
                    'message'           => 'This order has already been pushed to Shipmozo.',
                    'external_order_id' => substr($message, strlen('ALREADY_PUSHED:')),
                ]);
            }

            if (isset($shipment) && empty($shipment->external_order_id)) {
                $shipment->update([
                    'status'         => 'push_failed',
                    'current_status' => 'push_failed',
                    'notes'          => $message,
                ]);
            }

            Log::warning('Shipmozo push order failed', [
                'order_id' => $order->id,
                'message'  => $message,
            ]);

            return response()->json([
                'success' => false,
                'message' => $message,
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

        // Always get the latest shipment attempt.
        $shipment = Shipment::where('order_id', $order->id)
            ->whereHas('shippingMethod', function ($query) {
                $query->where('code', 'shipmozo');
            })
            ->latest('id')
            ->first();

        if (! $shipment || empty($shipment->external_order_id)) {
            return response()->json([
                'success' => false,
                'message' => 'Push this order to Shipmozo before assigning a courier.',
            ], 422);
        }

        if ($shipment->status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => 'This shipment is not available for courier assignment. Current status: '
                . $shipment->status,
            ], 422);
        }

        Log::info('Shipmozo Assign Courier Debug', [
            'laravel_order_id'  => $order->id,
            'shipment_id'       => $shipment->id,
            'external_order_id' => $shipment->external_order_id,
            'shipment_status'   => $shipment->status,
            'courier_id'        => $validated['courier_id'],
        ]);

        try {

            $result = $shipmozo->post('assign-courier', [
                'order_id'   => $shipment->external_order_id,
                'courier_id' => $validated['courier_id'],
            ]);

            $awbNumber   = data_get($result, 'data.awb_number');
            $courierName = data_get($result, 'data.courier');

            if (empty($awbNumber)) {
                $shipment->update([
                    'status'         => 'assign_unknown',
                    'current_status' => 'assign_unknown',
                    'api_response'   => array_merge(
                        $shipment->api_response ?? [],
                        ['assign_courier' => $result]
                    ),
                    'notes'          => 'AWB missing in assignment response. Verify Shipmozo before retrying.',
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'AWB was not returned. Verify the shipment in Shipmozo.',
                ], 422);
            }

            $apiResponse                   = $shipment->api_response ?? [];
            $apiResponse['assign_courier'] = $result;

            DB::transaction(function () use (
                $shipment,
                $order,
                $validated,
                $apiResponse,
                $awbNumber,
                $courierName
            ) {

                $shipment->update([
                    'external_courier_id' => $validated['courier_id'],
                    'courier_name'        => $courierName,
                    'awb_number'          => $awbNumber,
                    'tracking_number'     => $awbNumber,
                    'api_response'        => $apiResponse,
                    'status'              => 'assigned',
                    'current_status'      => 'assigned',
                    'notes'               => null,
                ]);

                $order->update([
                    'order_status' => 'shipped',
                ]);

                ShipmentHistory::create([
                    'shipment_id' => $shipment->id,
                    'action'      => 'courier_assigned',
                    'old_value'   => 'pending',
                    'new_value'   => 'assigned',
                    'reason'      => 'Courier: ' . ($courierName ?? $validated['courier_id'])
                    . ' | AWB: ' . $awbNumber,
                    'changed_by'  => auth()->id(),
                ]);
            });

            return response()->json([
                'success'     => true,
                'message'     => 'Courier assigned successfully.',
                'shipment_id' => $shipment->id,
                'data'        => $result['data'] ?? [],
            ]);

        } catch (ConnectionException $exception) {

            $shipment->update([
                'status'         => 'assign_unknown',
                'current_status' => 'assign_unknown',
                'notes'          => 'Courier assignment connection failed. Verify Shipmozo before retrying.',
            ]);

            Log::warning('Shipmozo courier assignment connection error', [
                'order_id'    => $order->id,
                'shipment_id' => $shipment->id,
                'message'     => $exception->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Connection failed. Verify courier assignment in Shipmozo before retrying.',
            ], 503);

        } catch (RuntimeException $exception) {

            Log::warning('Shipmozo courier assignment failed', [
                'order_id'    => $order->id,
                'shipment_id' => $shipment->id,
                'message'     => $exception->getMessage(),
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

        // Always select the latest shipment attempt.
        $shipment = Shipment::where('order_id', $order->id)
            ->whereHas('shippingMethod', function ($query) {
                $query->where('code', 'shipmozo');
            })
            ->latest('id')
            ->first();

        if (! $shipment || empty($shipment->external_order_id)) {
            return response()->json([
                'success' => false,
                'message' => 'Shipmozo shipment not found.',
            ], 404);
        }

        // Prevent cancelling an already cancelled shipment.
        if ($shipment->status === 'cancelled') {
            return response()->json([
                'success' => false,
                'message' => 'Shipment is already cancelled. You can create a new shipment attempt.',
            ], 422);
        }

        // Only eligible shipment statuses can be cancelled.
        if (! in_array($shipment->status, ['pending', 'assigned'])) {
            return response()->json([
                'success' => false,
                'message' => 'Shipment cannot be cancelled in its current status: '
                . $shipment->status,
            ], 422);
        }

        $apiResponse = $shipment->api_response ?? [];

        $awbNumber = $shipment->awb_number ?? data_get($apiResponse, 'assign_courier.data.awb_number');

        if (empty($awbNumber)) {
            return response()->json([
                'success' => false,
                'message' => 'AWB number not found.',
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
                $oldStatus,
                $validated,
                $apiResponse,
                $awbNumber
            ) {

                $shipment->update([
                    'awb_number'     => $awbNumber,
                    'status'         => 'cancelled',
                    'current_status' => 'cancelled',
                    'api_response'   => $apiResponse,
                    'notes'          => $validated['remarks'],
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
                'success'     => true,
                'message'     => 'Shipment cancelled successfully. You can now create a new shipment attempt.',
                'shipment_id' => $shipment->id,
                'awb_number'  => $awbNumber,
                'data'        => $result['data'] ?? [],
            ]);

        } catch (ConnectionException $exception) {

            DB::transaction(function () use (
                $shipment,
                $oldStatus,
                $validated
            ) {
                $shipment->update([
                    'status'         => 'cancel_unknown',
                    'current_status' => 'cancel_unknown',
                    'notes'          => 'Cancellation result unknown. Verify in Shipmozo dashboard.',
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

            Log::warning('Shipmozo cancellation connection failed', [
                'order_id'    => $order->id,
                'shipment_id' => $shipment->id,
                'error'       => $exception->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Cancellation result is unknown. Verify Shipmozo before retrying.',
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

            Log::warning('Shipmozo cancellation failed', [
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

    public function printLabel_old(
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

    public function printLabel(
        \App\Models\Shipment $shipment,
        \App\Services\Shipping\ShipmozoService $shipmozo
    ) {
        $shipment->load([
            'shippingMethod',
            'order.customer',
            'order.address',
            'order.items',
        ]);

        // Manual Shipping: generate our own printable label.
        if ($shipment->shippingMethod?->code === 'manual') {

            abort_if(
                $shipment->status === 'cancelled',
                404,
                'Cancelled shipments cannot have a shipping label.'
            );

            $order = $shipment->order;

            abort_unless($order && $order->address, 422, 'Delivery address not found.');

            return view('admin.shipments.manual-label', compact(
                'shipment',
                'order'
            ));
        }

        // Existing Shipmozo label generation.
        abort_unless(
            $shipment->shippingMethod?->code === 'shipmozo',
            404,
            'Shipping label not found.'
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

    public function storeManualShipping(Request $request, Order $order)
    {
        $validated = $request->validate([
            'courier_name'    => ['required', 'string', 'max:255'],
            'shipping_charge' => ['required', 'numeric', 'min:0', 'max:999999'],
            'tracking_number' => ['nullable', 'string', 'max:255'],
            'awb_number'      => ['nullable', 'string', 'max:255'],
            'tracking_url'    => ['nullable', 'url', 'max:1000'],
            'shipped_at'      => ['nullable', 'date'],
            'notes'           => ['nullable', 'string', 'max:5000'],
        ]);

        try {
            $shipment = DB::transaction(function () use (
                $order,
                $validated
            ) {
                // Lock the order to prevent duplicate manual shipments.
                $lockedOrder = Order::whereKey($order->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                // Only allow shipping for eligible orders.
                if (! in_array($lockedOrder->order_status, [
                    'pending',
                    'confirmed',
                    'processing',
                    'shipping_cancelled',
                ], true)) {
                    throw new \RuntimeException(
                        'This order cannot be shipped in its current status.'
                    );
                }

                // Get the existing Manual Shipping method.
                $shippingMethod = ShippingMethod::where('code', 'manual')
                    ->where('type', 'manual')
                    ->where('is_active', true)
                    ->first();

                if (! $shippingMethod) {
                    throw new \RuntimeException(
                        'Manual Shipping method is not active.'
                    );
                }

                // Do not create another shipment if an active shipment exists.
                $activeShipment = Shipment::where('order_id', $lockedOrder->id)
                    ->whereNotIn('status', [
                        'cancelled',
                        'push_failed',
                        'assign_failed',
                    ])
                    ->lockForUpdate()
                    ->first();

                if ($activeShipment) {
                    throw new \RuntimeException(
                        'An active shipment already exists for this order. Please check the existing shipment before creating another.'
                    );
                }

                $oldOrderStatus = $lockedOrder->order_status;

                $shippedAt = ! empty($validated['shipped_at'])
                    ? \Illuminate\Support\Carbon::parse($validated['shipped_at'])
                    : now();

                // Create the manual shipment.
                $shipment = Shipment::create([
                    'order_id'           => $lockedOrder->id,
                    'shipping_method_id' => $shippingMethod->id,

                    'courier_name'       => $validated['courier_name'],
                    'shipping_charge'    => $validated['shipping_charge'],

                    'tracking_number'    => $validated['tracking_number'] ?? null,
                    'awb_number'         => $validated['awb_number'] ?? null,
                    'tracking_url'       => $validated['tracking_url'] ?? null,

                    'status'             => 'shipped',
                    'current_status'     => 'shipped',
                    'shipped_at'         => $shippedAt,

                    'notes'              => $validated['notes'] ?? null,
                ]);

                // Update the order status.
                $lockedOrder->update([
                    'order_status' => 'shipped',
                ]);

                // Record shipment history.
                $historyReason = 'Manual Shipping'
                . ' | Courier: ' . $validated['courier_name']
                . ' | Charge: ₹' . number_format(
                    (float) $validated['shipping_charge'],
                    2
                );

                if (! empty($validated['tracking_number'])) {
                    $historyReason .= ' | Tracking: ' . $validated['tracking_number'];
                }

                if (! empty($validated['awb_number'])) {
                    $historyReason .= ' | AWB: ' . $validated['awb_number'];
                }

                ShipmentHistory::create([
                    'shipment_id' => $shipment->id,
                    'action'      => 'manual_shipped',
                    'old_value'   => $oldOrderStatus,
                    'new_value'   => 'shipped',
                    'reason'      => $historyReason,
                    'changed_by'  => auth('web')->id(),
                ]);

                return $shipment;
            });

            return response()->json([
                'success'     => true,
                'message'     => 'Manual shipping details saved successfully.',
                'shipment_id' => $shipment->id,
            ]);

        } catch (\RuntimeException $exception) {
            return response()->json([
                'success' => false,
                'message' => $exception->getMessage(),
            ], 422);
        } catch (\Throwable $exception) {
            report($exception);

            return response()->json([
                'success' => false,
                'message' => 'Unable to save manual shipping. Please try again.',
            ], 500);
        }
    }

    public function cancelManualShipping(Request $request, Order $order)
    {
        $validated = $request->validate([
            'remarks' => ['required', 'string', 'max:1000'],
        ]);

        try {

            DB::transaction(function () use ($order, $validated) {

                // Lock order to prevent simultaneous cancellation.
                Order::whereKey($order->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                // Get latest manual shipment.
                $shipment = Shipment::where('order_id', $order->id)
                    ->whereHas('shippingMethod', function ($query) {
                        $query->where('code', 'manual');
                    })
                    ->latest('id')
                    ->lockForUpdate()
                    ->first();

                if (! $shipment) {
                    throw new \RuntimeException(
                        'Manual shipment not found.'
                    );
                }

                if (in_array($shipment->status, ['cancelled', 'delivered'])) {
                    throw new \RuntimeException(
                        'This shipment cannot be cancelled. Current status: '
                        . $shipment->status
                    );
                }

                $oldStatus = $shipment->status;

                // Cancel shipment.
                $shipment->update([
                    'status'         => 'cancelled',
                    'current_status' => 'cancelled',
                    'notes'          => $validated['remarks'],
                ]);

                // Record shipment history.
                ShipmentHistory::create([
                    'shipment_id' => $shipment->id,
                    'action'      => 'cancelled',
                    'old_value'   => $oldStatus,
                    'new_value'   => 'cancelled',
                    'reason'      => $validated['remarks'],
                    'changed_by'  => auth('web')->id(),
                ]);

                // Intentionally do not update order_status.
            });

            return redirect()
                ->back()
                ->with('success', 'Manual shipment cancelled successfully.');

        } catch (\RuntimeException $exception) {

            return redirect()
                ->back()
                ->withErrors([
                    'shipment' => $exception->getMessage(),
                ]);
        }
    }

}
