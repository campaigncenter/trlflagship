<?php

namespace App\Livewire;

use App\Mail\SellerVerifyEmail;
use App\Models\Sell;
use Illuminate\Support\Facades\Mail;
use Livewire\Attributes\Validate;
use Livewire\Component;

class CreateSell extends Component
{
    #[Validate('required|email:rfc,dns|max:255')]
    public string $email = '';

    public function save()
    {
        $this->validate();

        $sell = Sell::create([
            'email' => $this->email,
        ]);

        try {
            Mail::to($sell->email)
                ->send(
                    new SellerVerifyEmail($sell->verification_code)
                );
        } catch (\Exception $e) {
            $sell->delete();

            return redirect()->back()->withErrors(['email' => 'Failed to send verification email.']);
        }

        return redirect()->to('/'.$sell->id);
    }
}
