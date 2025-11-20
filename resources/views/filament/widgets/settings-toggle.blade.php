<x-filament-widgets::widget>
    <x-filament::section>
        <label class="flex gap-4">
            <span class="block pt-0.5">
                <x-filament::input.checkbox wire:model.live="state" />
            </span>

            <span class="block">
                <span class="block text-base font-medium">
                    Allow new users to Join
                </span>
                <span class="block text-sm text-gray-500">
                    If unchecked, users will be redirected to therealluxury.com page
                </span>
            </span>
        </label>
    </x-filament::section>
</x-filament-widgets::widget>
