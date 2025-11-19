<form wire:submit="save" class="space-y-8">
    <flux:input wire:model="email" type="email" autocomplete="email" inputmode="email" label="Email" />

    <flux:button type="submit" class="bg-black! text-white! border-none!">Send validation code</flux:button>
</form>