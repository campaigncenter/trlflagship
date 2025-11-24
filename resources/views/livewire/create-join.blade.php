<form wire:submit="save" class="flex flex-col justify-center text-center gap-8">
    <flux:field>
        <flux:label class="sr-only">Your Email</flux:label>
        <flux:input wire:model="email" type="email" autocomplete="email" inputmode="email" class:input="text-center border-t-transparent border-r-transparent border-l-transparent rounded-none border-b-black! text-black! placeholder:text-black! placeholder:text-sm!" placeholder="Your Email" required/>
        <flux:error name="email" />
    </flux:field>

    <div class="sr-only" aria-hidden="true">
        <label for="phone">Leave this field empty</label>
        <input
                type="tel"
                id="phone"
                name="phone"
                wire:model.defer="phone"
                autocomplete="off"
                tabindex="-1"
        />
    </div>

    <flux:field>
        <flux:label class="text-lg text-black">Which categories interest you?</flux:label>
        <flux:checkbox.group wire:model="interests" variant="pills">
            <div class="flex gap-4 *:gap-x-2 justify-center text-center w-full">
                @foreach (App\Enums\InterestEnum::cases() as $interest)
                    <flux:checkbox label="{{ $interest->getLabel() }}" value="{{ $interest->value }}" />
                @endforeach
            </div>
        </flux:checkbox.group>
        <flux:error name="interests" />
    </flux:field>

    <flux:field>
        <flux:label class="text-lg text-black">Choose where to use your 50 € gift card:</flux:label>
        <div class="grid place-items-center [&_ui-radio-group]:justify-center">
            <flux:radio.group wire:model="gift">
                @foreach (App\Enums\GiftEnum::cases() as $gift)
                    <flux:radio label="{{ $gift->getLabel() }}" value="{{ $gift->value }}" />
                @endforeach
            </flux:radio.group>
        </div>
        <flux:error name="gift" />
    </flux:field>

    <div class="grid place-items-center text-left text-sm">
        <flux:field variant="inline">
            <flux:checkbox wire:model="wants_newsletter" />
            <flux:label class="text-sm">I'd like to receive TheRealLuxury newsletter</flux:label>
            <flux:error name="wants_newsletter" />
        </flux:field>
    </div>

    <div class="grid place-items-center">
        <flux:button type="submit" class="bg-black! text-white! border-none! rounded-none px-14! text-sm!">Become a member</flux:button>
        <flux:error name="isActive" />
    </div>
</form>