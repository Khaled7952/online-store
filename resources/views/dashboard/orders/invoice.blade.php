<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <title>Invoice</title>

    <style>
        @page {
            margin: 25px 25px;
        }

        body {
            background-color: #ffffff;
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 14px;
            color: #000;
            line-height: 1.6;
            direction: ltr;
            text-align: left;
        }

        /* ✅ HEADER */
        .header {
            text-align: center;
            margin-bottom: 25px;
        }

        .header img {
            max-width: 110px;
            margin-bottom: 10px;
        }

        .header-info {
            display: flex;
            flex-direction: row;
            justify-content: center;
            align-items: center;
            gap: 80px;
            text-align: center;
            flex-wrap: nowrap;
        }

        .header-info p {
            display: inline-block;
            margin: 0;
            font-size: 14px;
            line-height: 1.4;
            padding-left: 50px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 8px;
        }

        th {
            background-color: #f5f5f5;
        }

        /* ✅ FOOTER */
        footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            font-size: 13px;
            border-top: 1px solid #ddd;
            background: #fff;
            padding: 10px 20px;
            line-height: 1.5;
        }

        .footer-content {
            display: flex;
            flex-direction: row;
            justify-content: center;
            align-items: center;
            gap: 100px;
            text-align: center;
            flex-wrap: nowrap;
        }

        .footer-content p {
            display: inline-block;
            margin: 0;
            font-size: 13px;
            padding-left: 50px;
        }
    </style>
</head>

<body>

    {{-- ✅ HEADER --}}
    <div class="header">
        <img src="file://{{ public_path('uploads/settings/' . $global_settings->logo_invoice) }}"
     alt="{{ $global_settings->company_name ?? 'Company Logo' }}"
     style="max-width: 200px; height: auto; margin-bottom: 10px;">

        <div class="header-info">
            <p><b>Date:</b> {{ \Carbon\Carbon::parse($order->created_at)->format('Y-m-d') }}</p>
            <p><b>Invoice No:</b> {{ $order->order_id }}</p>
            <p><b>Company:</b> {{ $global_settings->company_name ?? 'Company Name' }}</p>
        </div>
    </div>


    {{-- ✅ CUSTOMER INFO --}}
    <table style="margin-bottom: 20px;">
        <tr>
            <td><b>Customer Name:</b> {{ $order->user->name ?? ($order->user_name ?? '-') }}</td>
            <td><b>Phone:</b> {{ $order->user_phone ?? ($order->user->mobile ?? '-') }}</td>
        </tr>
        <tr>
            <td><b>Email:</b> {{ $order->user_email ?? ($order->user->email ?? '-') }}</td>
            <td><b>Governorate:</b> {{ $order->governorate ?? '-' }}</td>
        </tr>
        <tr>
            <td><b>City:</b> {{ $order->city ?? '-' }}</td>
            <td><b>Address:</b> {{ $order->street ?? '-' }}</td>
        </tr>
    </table>

    {{-- ✅ PRODUCTS --}}
    <h3 style="margin-bottom: 10px;">Products</h3>
    <table>
        <thead>
            <tr style="text-align:center;">
                <th>Product Name</th>
                <th>Quantity</th>
                <th>Price (SAR)</th>
                <th>Options</th>
            </tr>
        </thead>
        <tbody>
            @forelse($order->orderItems as $item)
                <tr style="text-align:center;">
                    <td>{{ $item->product_name ?? ($item->product->name ?? '—') }}</td>
                    <td>{{ $item->quantity ?? ($item->product_quantity ?? '-') }}</td>
                    <td>{{ number_format($item->price ?? ($item->product_price ?? 0), 2) }}</td>
                    <td>
                        @php
                            $attributes = is_string($item->data)
                                ? json_decode($item->data, true)
                                : $item->data ?? [];
                        @endphp
                        @if (!empty($attributes))
                            {{ collect($attributes)->map(fn($attr) => $attr['value'] ?? $attr)->join(' - ') }}
                        @else
                            -
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" style="text-align:center;color:#999;">No products found</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- ✅ FOOTER --}}

       {{-- ✅ TOTALS --}}
    @php
        $hasTax = isset($order->tax_amount) && $order->tax_amount > 0;
    @endphp

    <table style="margin-bottom: 20px;">
        <tr>
            <td><b>Subtotal:</b> {{ number_format($order->price ?? 0, 2) }} SAR</td>
            <td><b>Shipping:</b> {{ number_format($order->shipping_price ?? 0, 2) }} SAR</td>

            @if($hasTax)
                <td><b>Tax:</b> {{ number_format($order->tax_amount ?? 0, 2) }} SAR</td>
            @endif

            @if(!$hasTax)
                <td style="color:#007bff; font-weight:bold;">
                    <b>Total:</b> {{ number_format($order->total_price ?? 0, 2) }} SAR
                </td>
            @endif
        </tr>

        @if($hasTax)
            <tr>
                <td colspan="3" style="color:#007bff; font-weight:bold; padding-top:10px;">
                    <b>Total:</b> {{ number_format($order->total_price ?? 0, 2) }} SAR
                </td>
            </tr>
        @endif
    </table>

    <footer>
        <div class="footer-content">
            <p><b>CR:</b> {{ $global_settings->commercial_register ?? '—' }}</p>
            <p><b>VAT:</b> {{ $global_settings->tax_number ?? '—' }}</p>
            <p><b>Phone:</b> {{ $global_settings->phone ?? '—' }}</p>
        </div>
    </footer>

</body>
</html>
