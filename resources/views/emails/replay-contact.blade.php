<x-mail::message>
# Hello {{ $clientName }},

{{ $replyMessage }}



<x-mail::button :url="config('app.url')">
Visit Our Website
</x-mail::button>

Best regards,
**{{ config('app.name') }}**
{{ config('app.url') }}

</x-mail::message>
