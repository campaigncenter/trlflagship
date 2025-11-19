<x-layouts.app
        title="Sell your designer piece effortlessly in three simple steps"
        description="Sell your designer piece effortlessly in three simple steps and extend their lifecycle!"
>
    <x-hero class="bg-landing">
        Sell your designer piece effortlessly in three simple steps
    </x-hero>
    <x-content>
        <x-step>Step 2 of 3</x-step>
        <div class="text-lg text-balance">
            We have sent you a verification code.
            Please check your inbox and enter the code below. If you don't see the email, please check your spam folder.
        </div>
        <div class="flex flex-col justify-center grow">
            <flux:card class="flex flex-col justify-center grow">
                <livewire:validate-seller-email :sell="$sell" />
            </flux:card>
        </div>
    </x-content>
</x-layouts.app>