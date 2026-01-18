<x-mail::message>
# Thank you for shopping with {{ config('app.name') }}

Hello dear customer 👋
Your order has been successfully received.
**Order ID:** {{ $orderId }}

Your electronic invoice is attached below.
We hope to see you again soon 🌸

<x-mail::button :url="config('app.url')">
Visit Our Website
</x-mail::button>

Best regards,
**{{ config('app.name') }}**
{{ config('app.url') }}
</x-mail::message>
