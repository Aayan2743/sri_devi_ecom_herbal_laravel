
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Shipping Label - {{ $order->order_number }}</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f3f4f6;
            margin: 0;
            padding: 25px;
            color: #111827;
        }

        .label {
            background: white;
            width: 100%;
            max-width: 700px;
            margin: 0 auto;
            padding: 25px;
            border: 2px solid #111;
        }

        .top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid #111;
            padding-bottom: 15px;
        }

        .brand {
            font-size: 24px;
            font-weight: bold;
        }

        .order-number {
            font-size: 14px;
            font-weight: bold;
            text-align: right;
        }

        .section {
            padding: 18px 0;
            border-bottom: 1px dashed #555;
        }

        .heading {
            font-size: 13px;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 10px;
            letter-spacing: .5px;
        }

        .address {
            font-size: 15px;
            line-height: 1.7;
        }

        .tracking {
            text-align: center;
            padding: 20px 0;
            border-bottom: 2px solid #111;
        }

        .tracking-number {
            font-size: 24px;
            font-weight: bold;
            letter-spacing: 2px;
            overflow-wrap: anywhere;
        }

        .details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            padding: 18px 0;
        }

        .detail-label {
            color: #555;
            font-size: 12px;
            margin-bottom: 5px;
        }

        .detail-value {
            font-weight: bold;
            font-size: 14px;
        }

        .footer {
            text-align: center;
            padding-top: 18px;
            font-size: 12px;
        }

        .print-button {
            display: block;
            margin: 20px auto;
            padding: 12px 30px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        @media print {
            body {
                background: white;
                padding: 0;
            }

            .label {
                max-width: none;
                width: 100%;
                border: 2px solid #111;
            }

            .print-button {
                display: none;
            }

            @page {
                size: A5 portrait;
                margin: 8mm;
            }
        }
    </style>
</head>

<body>

@php
    $address = $order->address;

    $trackingNumber = $shipment->awb_number
        ?: $shipment->tracking_number
        ?: 'Not Assigned';
@endphp

<div class="label">

    <div class="top">
        <div>
            <div class="brand">SRI DEVI HERBALS</div>
            <small>Shipping Label</small>
        </div>

        <div class="order-number">
            ORDER<br>
            {{ $order->order_number }}
        </div>
    </div>

    {{-- FROM --}}
    <div class="section">
        <div class="heading">From / Sender</div>

        <div class="address">
            <strong>Sri Devi Herbals</strong><br>
            {{ config('app.name') }}<br>
            {{ config('shipping.sender_address', 'Please configure sender address') }}<br>
            Mobile: {{ config('shipping.sender_mobile', 'Please configure sender mobile') }}
        </div>
    </div>

    {{-- TO --}}
    <div class="section">
        <div class="heading">Ship To / Delivery Address</div>

        <div class="address">
            <strong>{{ $address->name }}</strong><br>
            Mobile: {{ $address->mobile }}<br>

            {{ $address->address_line1 }}<br>

            @if($address->address_line2)
                {{ $address->address_line2 }}<br>
            @endif

            @if($address->landmark)
                {{ $address->landmark }}<br>
            @endif

            {{ $address->city }},
            {{ $address->state }} -
            {{ $address->pincode }}<br>

            {{ $address->country }}
        </div>
    </div>

    {{-- TRACKING --}}
    <div class="tracking">
        <div class="heading">Courier / Tracking Number</div>

        <div class="detail-value">
            {{ $shipment->courier_name ?? 'Manual Courier' }}
        </div>

        <div class="tracking-number">
            {{ $trackingNumber }}
        </div>
    </div>

    {{-- DETAILS --}}
    <div class="details">

        <div>
            <div class="detail-label">ORDER DATE</div>
            <div class="detail-value">
                {{ $order->created_at?->format('d-m-Y') }}
            </div>
        </div>

        <div>
            <div class="detail-label">PAYMENT TYPE</div>
            <div class="detail-value">
                {{ strtoupper($order->payment_method ?? 'PREPAID') }}
            </div>
        </div>

        <div>
            <div class="detail-label">PACKAGE WEIGHT</div>
            <div class="detail-value">
                {{ $shipment->weight_g ? $shipment->weight_g . ' g' : 'N/A' }}
            </div>
        </div>

        <div>
            <div class="detail-label">SHIPPING CHARGE</div>
            <div class="detail-value">
                ₹{{ number_format((float) $shipment->shipping_charge, 2) }}
            </div>
        </div>

        <div>
            <div class="detail-label">AWB NUMBER</div>
            <div class="detail-value">
                {{ $shipment->awb_number ?? 'N/A' }}
            </div>
        </div>

        <div>
            <div class="detail-label">ORDER STATUS</div>
            <div class="detail-value">
                {{ strtoupper($shipment->status) }}
            </div>
        </div>

    </div>

    <div class="footer">
        Thank you for shopping with Sri Devi Herbals.
        <br>
        Handle with care.
    </div>

</div>

<button class="print-button" onclick="window.print()">
    Print Shipping Label
</button>

</body>
</html>
