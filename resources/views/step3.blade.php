<x-layouts.app
        title="Sell your designer piece effortlessly in three simple steps"
        description="Sell your designer piece effortlessly in three simple steps and extend their lifecycle!"
>
    <x-hero class="bg-landing">
        Sell your designer piece effortlessly in three simple steps
    </x-hero>
    <x-content>
        <x-step>Step 3 of 3</x-step>
        <div class="text-lg">
            About your fashion piece.
        </div>
        <div class="flex flex-col justify-center grow">
            <flux:card class="flex flex-col justify-center grow">
                <livewire:product-details :sell="$sell" />
            </flux:card>
        </div>
    </x-content>
</x-layouts.app>