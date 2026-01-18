<x-mail::message>
# شكراً لتسوقك من {{ config('app.name') }}

مرحباً عميلنا العزيز 👋
تم استلام طلبك بنجاح، ورقم الطلب الخاص بك هو **{{ $orderId }}**.

تم إصدار فاتورتك الإلكترونية ويمكنك تحميلها من المرفقات أدناه.
نتمنى لك يوماً سعيداً 🌸

<x-mail::button :url="config('app.url')">
العودة إلى المتجر
</x-mail::button>

تحياتنا،
**{{ config('app.name') }}**
{{ config('app.url') }}
</x-mail::message>
