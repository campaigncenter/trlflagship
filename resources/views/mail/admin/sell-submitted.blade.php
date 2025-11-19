<x-mail::message>
# New Sell Form Submitted

Login to the admin panel to review the sell form and process it.

{{ $sell->email }}

{{ $sell->brand_name }}

{{ $sell->product_name }}

<x-mail::button :url="route('filament.admin.pages.dashboard')">
Open Admin Panel
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
