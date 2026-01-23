<?php

namespace App\Livewire;

use App\Enums\GiftEnum;
use App\Enums\InterestEnum;
use App\Mail\ThanksMailWithGiftCard;
use App\Models\Join;
use App\Models\Setting;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Livewire\Component;

class CreateJoin extends Component
{
    public string $email = '';
    public array $interests = [];
    //public string $gift = GiftEnum::Online->value;
    public bool $wants_newsletter = false;
    private Join $join;

    // honeypot
    public string $phone = '';

    public function save()
    {
        if (! empty($this->phone)) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'isActive' => 'Looks like you are a bot.',
            ]);
        }

        if (! Setting::first()?->is_active) {
            throw \Illuminate\Validation\ValidationException::withMessages([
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
            //'gift' => 'required|string|in:'.implode(',', array_column(GiftEnum::cases(), 'value')),
            'wants_newsletter' => 'nullable|boolean',
        ], [
            'email.required' => 'Please enter your email address.',
            'email.unique' => 'This email address was already used.',
            'interests.required' => 'Please select at least one interest.',
            //'gift.required' => 'Please select a gift option.',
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
            $this->join->delete();

            return redirect()->back()->withErrors(['email' => 'Failed to send Thank You email.']);
        }

        return redirect()->to('/'.$this->join->id);
    }

    private function saveGiftCard(): void
    {
        $this->join->gift_card = match ($this->join->gift) {
            GiftEnum::Online => $this->getUniqueGiftCard('GC'),
            GiftEnum::Both200 => $this->getUniqueGiftCard('GC'),
            GiftEnum::Store => $this->getUniqueGiftCard('ST'),
            GiftEnum::Authentication => $this->getUniqueGiftCard('AU'),
        };

        $this->join->save();
    }

    private function getUniqueGiftCard(string $prefix): string
    {
        $foundUniqueCode = false;

        while (!$foundUniqueCode) {
            $giftCard = $this->getRandomGiftCard($prefix);

            //if (in_array($this->join->gift, [GiftEnum::Online->value, GiftEnum::Both200->value])) {
                $foundUniqueCode = !DB::connection('cscart')->table('cscart_gift_certificates')->where('gift_cert_code', $giftCard)->exists();

                if ($foundUniqueCode) {
                    $insertData = [
                        "company_id" => 0,
                        "gift_cert_code" => $giftCard,
                        "sender" => "TheRealLuxury",
                        "recipient" => $this->join->email,
                        "send_via" => "E",
                        "amount" => 200,
                        "email" => $this->join->email,
                        "address" => "",
                        "address_2" => "",
                        "city" => "",
                        "state" => "",
                        "country" => "",
                        "zipcode" => "",
                        "status" => "A",
                        "timestamp" => now()->timestamp,
                        "phone" => "",
                        "order_ids" => "",
                        "template" => "default.tpl",
                        "message" => "",
                        "products" => "",
                    ];

                    DB::connection('cscart')
                        ->table('cscart_gift_certificates')
                        ->insert($insertData);
                }
//            } else {
//                // check local database for unique gift card
//                // $foundUniqueCode = !Join::where('gift_card', $giftCard)->exists();
//            }
        }

        return $giftCard;
    }

    private function getRandomGiftCard($prefix): string
    {
        $code = strtoupper(
            implode(
                '-',
                str_split(
                    substr(
                        uniqid(),
                        0,
                        12
                    ),
                    4
                )
            )
        );

        return $prefix.'-'.$code;
    }
}
