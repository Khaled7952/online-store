<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>{{ arabic_text('فاتورة إلكترونية') }}</title>

    <style>
        @page {
            margin: 20px 20px;
        }

        body {
            background-color: #ffffff;
            font-family: 'Amiri', 'DejaVu Sans', sans-serif;
            font-size: 14px;
            color: #000;
            line-height: 1.6;
            direction: rtl;
            text-align: right;
        }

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

        @font-face {
            font-family: 'Amiri';
            src: url('{{ public_path("asset/dashboard/fonts/Amiri/Amiri-Regular.ttf") }}') format('truetype');
            font-weight: normal;
            font-style: normal;
        }

        @font-face {
            font-family: 'Amiri';
            src: url('{{ public_path("asset/dashboard/fonts/Amiri/Amiri-Bold.ttf") }}') format('truetype');
            font-weight: bold;
            font-style: normal;
        }
    </style>
</head>

<body>

    {{-- ✅ Header --}}
    <div class="header">
         <img src="file://{{ public_path('uploads/settings/' . $global_settings->logo_invoice) }}"
     alt="{{ $global_settings->company_name ?? 'Company Logo' }}"
     style="max-width: 200px; height: auto; margin-bottom: 10px;">
        <div class="header-info">
            <p>{{ \Carbon\Carbon::parse($order->created_at)->format('Y-m-d') }} <b>:{{ arabic_text('التاريخ') }}</b></p>
            <p>{{ $order->order_id }} <b>:{{ arabic_text('رقم الفاتورة') }}</b></p>
            <p>{{ arabic_text($global_settings->company_name ?? 'المؤسسة') }} <b>:{{ arabic_text('المؤسسة') }}</b></p>
        </div>
    </div>

    {{-- ✅ Customer Info --}}
    <table style="margin-bottom: 20px; text-align:right;">
        <tr style="text-align:right;">
            <td>{{ arabic_text($order->user_phone ?? ($order->user->mobile ?? '-')) }} <b>:{{ arabic_text('رقم الجوال') }}</b></td>
            <td>{{ arabic_text($order->user->name ?? ($order->user_name ?? '-')) }} <b>:{{ arabic_text('الاسم') }}</b></td>
        </tr>
        <tr style="text-align:right;">
            <td>{{ arabic_text($order->user_email ?? ($order->user->email ?? '-')) }} <b>:{{ arabic_text('البريد الإلكتروني') }}</b></td>
            <td>{{ arabic_text($order->governorate ?? '-') }} <b>:{{ arabic_text('المحافظة') }}</b></td>
        </tr>
        <tr style="text-align:right;">
            <td>{{ arabic_text($order->street ?? '-') }} <b>:{{ arabic_text('العنوان') }}</b></td>
            <td>{{ arabic_text($order->city ?? '-') }} <b>:{{ arabic_text('المدينة') }}</b></td>
        </tr>
    </table>

    {{-- ✅ Products --}}
    <h3 style="margin-bottom: 10px;">{{ arabic_text('المنتجات') }}</h3>
    <table>
        <thead>
            <tr style="text-align:center;">
                <th>{{ arabic_text('الخيارات') }}</th>
                <th>{{ arabic_text('السعر (ر.س)') }}</th>
                <th>{{ arabic_text('الكمية') }}</th>
                <th>{{ arabic_text('اسم المنتج') }}</th>
            </tr>
        </thead>
        <tbody>
            @forelse($order->orderItems as $item)
                <tr style="text-align:center;">
                    <td>
                        @php
                            $attributes = is_string($item->data)
                                ? json_decode($item->data, true)
                                : $item->data ?? [];
                        @endphp
                        @if (!empty($attributes))
                            {{ arabic_text(collect($attributes)->map(fn($attr) => $attr['value'] ?? $attr)->join(' - ')) }}
                        @else
                            -
                        @endif
                    </td>
                    <td>{{ number_format($item->price ?? ($item->product_price ?? 0), 2) }}</td>
                    <td>{{ $item->quantity ?? ($item->product_quantity ?? '-') }}</td>
                    <td>{{ arabic_text($item->product_name ?? ($item->product->name ?? '—')) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" style="text-align:center;color:#999;">{{ arabic_text('لا توجد منتجات') }}</td>
                </tr>
            @endforelse
        </tbody>
    </table>

      {{-- ✅ Totals --}}
    @php
        $hasTax = isset($order->tax_amount) && $order->tax_amount > 0;
    @endphp

    <table style="margin-bottom: 20px; direction: rtl; width: 100%;">
        <tr>
            <td style="text-align:right;">
               {{ arabic_text('ر.س') }} {{ number_format($order->price ?? 0, 2) }}
                <b>:{{ arabic_text('الإجمالي الفرعي') }}</b>
            </td>

            <td style="text-align:right;">
               {{ arabic_text('ر.س') }} {{ number_format($order->shipping_price ?? 0, 2) }}
                <b>:{{ arabic_text('سعر الشحن') }}</b>
            </td>

            @if($hasTax)
                <td style="text-align:right;">
                   {{ arabic_text('ر.س') }} {{ number_format($order->tax_amount ?? 0, 2) }}
                    <b>:{{ arabic_text('الضريبة') }}</b>
                </td>
            @endif

            @if(!$hasTax)
                <td style="color:#007bff; font-weight:bold; text-align:right;">
                   {{ arabic_text('ر.س') }} {{ number_format($order->total_price ?? 0, 2) }}
                    <b>:{{ arabic_text('الإجمالي الكلي') }}</b>
                </td>
            @endif
        </tr>

        @if($hasTax)
            <tr>
                <td colspan="3" style="color:#007bff; font-weight:bold; text-align:right; padding-top:10px;">
                    {{ arabic_text('ر.س') }} {{ number_format($order->total_price ?? 0, 2) }}
                    <b>:{{ arabic_text('الإجمالي الكلي') }}</b>

                </td>
            </tr>
        @endif
    </table>


    {{-- ✅ Footer --}}
    <footer>
        <div class="footer-content">
            <p>{{ $global_settings->commercial_register ?? '—' }} <b>:{{ arabic_text('السجل التجاري') }}</b></p>
            <p>{{ $global_settings->tax_number ?? '—' }} <b>:{{ arabic_text('الرقم الضريبي') }}</b></p>
            <p>{{ $global_settings->phone ?? '—' }} <b>:{{ arabic_text('الهاتف') }}</b></p>
        </div>
    </footer>

</body>
</html>
