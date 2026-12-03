<?php

namespace App\Livewire;

use App\Enums\GiftEnum;
use App\Enums\InterestEnum;
use App\Mail\ThanksMailWithGiftCard;
use App\Models\Join;
use App\Models\Setting;
use App\Services\ShopifyGiftCardService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Livewire\Component;
use Livewire\Features\SupportRedirects\Redirector;

class CreateJoin extends Component
{
    /**
     * Value in EUR of the Shopify gift card issued for online gifts.
     */
    private const int GIFT_CARD_AMOUNT = 200;

    public string $email = '';

    public array $interests = [];

    public bool $wants_newsletter = false;

    private Join $join;

    // honeypot
    public string $phone = '';

    public function save(): RedirectResponse|Redirector
    {
        if (! empty($this->phone)) {
            throw ValidationException::withMessages([
                'isActive' => 'Looks like you are a bot.',
            ]);
        }

        if (! Setting::first()?->is_active) {
            throw ValidationException::withMessages([
                'isActive' => 'New joins are currently disabled.',
            ]);
        }

        $validated = $this->validate([
            'email' => [
                'required',
                'email:rfc,dns',
                'max:255',
                Rule::unique('joins', 'email')->where('gift', GiftEnum::Both200->value),
            ],
            'interests' => 'required|array|min:1|in:'.implode(',', array_column(InterestEnum::cases(), 'value')),
            'wants_newsletter' => 'nullable|boolean',
        ], [
            'email.required' => 'Please enter your email address.',
            'email.unique' => 'This email address was already used.',
            'interests.required' => 'Please select at least one interest.',
        ]);

        $this->join = Join::create([
            'email' => $validated['email'],
            'interests' => $validated['interests'],
            'gift' => GiftEnum::Both200->value,
            'wants_newsletter' => $validated['wants_newsletter'],
        ]);

        try {
            $this->saveGiftCard();

            Mail::to($this->join->email)
                ->send(
                    new ThanksMailWithGiftCard($this->join, $this->join->gift->getLabel())
                );
        } catch (\Exception $e) {
            Log::error($e->getMessage());

            $this->join->delete();

            return redirect()->back()->withErrors(['email' => 'Failed to send Thank You email.']);
        }

        return redirect()->to('/'.$this->join->id);
    }

    private function saveGiftCard(): void
    {
        $this->join->gift_card = match ($this->join->gift) {
            GiftEnum::Online, GiftEnum::Both200 => $this->createShopifyGiftCard(),
            GiftEnum::Store => $this->getUniqueLocalGiftCard('ST'),
            GiftEnum::Authentication => $this->getUniqueLocalGiftCard('AU'),
        };

        $this->join->save();
    }

    private function createShopifyGiftCard(): string
    {
        return app(ShopifyGiftCardService::class)->createGiftCard(
            self::GIFT_CARD_AMOUNT,
            "Flagship {$this->join->gift->value} - {$this->join->email}",
        );
    }

    /**
     * Generate a code that is only tracked in this app, unique among existing joins.
     */
    private function getUniqueLocalGiftCard(string $prefix): string
    {
        do {
            $giftCard = $this->getRandomGiftCard($prefix);
        } while (Join::query()->where('gift_card', $giftCard)->exists());

        return $giftCard;
    }

    private function getRandomGiftCard(string $prefix): string
    {
        $code = strtoupper(implode('-', str_split(substr(uniqid(), 0, 12), 4)));

        return $prefix.'-'.$code;
    }
}
