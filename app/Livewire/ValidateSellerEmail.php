<?php

namespace App\Livewire;

use App\Enums\SellStep;
use App\Mail\SellerVerifyEmail;
use App\Models\Sell;
use App\Service\ObfuscateEmail;
use App\Service\VerificationCode;
use Flux\Flux;
use Illuminate\Support\Facades\Mail;
use Livewire\Attributes\Validate;
use Livewire\Component;

class ValidateSellerEmail extends Component
{
    private SellStep $step = SellStep::Step2;

    #[Validate('required|string')]
    public string $code = '';

    public string $obfuscatedEmail = '';

    private Sell $sell;

    public string $sellId = '';

    public function mount(Sell $sell): void
    {
        $this->sell = $sell;
        $this->sellId = $sell->id;

        $this->obfuscatedEmail = (new ObfuscateEmail($sell->email))->get();
    }

    public function change()
    {
        $this->sell = Sell::where('id', $this->sellId)->where('step', SellStep::Step2)->firstOrFail();

        $this->sell->delete();

        Flux::toast(
            text: 'Please enter a new email to continue.',
            heading: 'Email Successfully Removed',
            variant: 'success',
        );

        $this->redirect('/', navigate: true);
    }

    public function resend()
    {
        $this->sell = Sell::where('id', $this->sellId)->where('step', SellStep::Step2)->firstOrFail();

        $waitTime = round(60 - $this->sell->updated_at->diffInSeconds(now()));

        if ($waitTime > 0) {
            Flux::toast(
                text: 'Please wait '.$waitTime.' seconds more before resending the verification email.',
                heading: 'Not sent',
                variant: 'warning',
            );

            return;
        }

        try {
            $this->sell->verification_code = (new VerificationCode)->get();
            $this->sell->save();

            Mail::to($this->sell->email)
                ->send(
                    new SellerVerifyEmail($this->sell->verification_code)
                );

            Flux::toast(
                text: 'Verification email resent.',
                heading: 'Sent',
                variant: 'success',
            );
        } catch (\Exception $e) {
            Flux::toast(
                text: 'Could not send verification email.',
                heading: 'Not sent',
                variant: 'danger',
            );
        }
    }

    public function save()
    {
        $this->validate();
        $this->validateStep();
        $code = $this->sell->verification_code;
        $updatedAt = $this->sell->updated_at;

        $this->validate([
            'code' => function ($attribute, $value, $fail) use ($code, $updatedAt) {
                if ($updatedAt->diffInSeconds(now()) > 15 * 60) {
                    $fail('The code has expired.');
                }

                if ($code !== $value) {
                    $fail('The code is invalid.');
                }
            },
        ]);

        $this->sell->step = SellStep::Step3;
        $this->sell->save();

        $this->redirect('/'.$this->sell->id, navigate: false);
    }

    private function validateStep()
    {
        $this->sell = Sell::where('id', $this->sellId)->where('step', $this->step)->firstOrFail();

        if (! $this->sell) {
            $this->redirect('/'.$this->sellId, navigate: true);
        }
    }
}
