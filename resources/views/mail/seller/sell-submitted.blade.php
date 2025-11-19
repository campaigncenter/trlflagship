<x-mail::message>
# Your submission has been successfully received.

Thank you for submitting your item. We’ve received the following details:

<x-mail::panel>
Email: {{ $sell->email }}<br>
Brand: {{ $sell->brand_name }}<br>
Product: {{ $sell->product_name }}
</x-mail::panel>

Our team will carefully review your submission and contact you shortly with the next steps.

Warm regards,<br>
{{ config('app.name') }}
</x-mail::message>
