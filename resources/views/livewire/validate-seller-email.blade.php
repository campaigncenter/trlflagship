<form wire:submit="save" class="space-y-8">
        <flux:field>
            <flux:label>Email</flux:label>
            <div class="flex gap-4">
                <flux:input wire:model="obfuscatedEmail" readonly variant="filled"/>
                <flux:button wire:click="change" variant="ghost">Change</flux:button>
            </div>

            <flux:error name="email" />
        </flux:field>


    <flux:input wire:model="code" label="Enter Verification Code" />

    <div class="flex gap-4">
        <flux:button type="submit" class="bg-black! text-white! border-none!">Verify</flux:button>
        <flux:button wire:click="resend" variant="ghost">Resend</flux:button>
    </div>
</form>
