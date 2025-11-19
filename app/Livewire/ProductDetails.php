<?php

namespace App\Livewire;

use App\Enums\SellStep;
use App\Mail\AdminSellSubmitted;
use App\Mail\SellerSellSubmitted;
use App\Models\Brand;
use App\Models\Sell;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithFileUploads;

class ProductDetails extends Component
{
    use WithFileUploads;

    private SellStep $step = SellStep::Step3;

    private Sell $sell;

    public string $sellId = '';

    #[Validate('required|string|max:255')]
    public string $productName = '';

    #[Validate('required|string|max:255')]
    public string $brandName = '';

    #[Validate(['photos' => 'array|min:4', 'photos.*' => 'image|max:30720'])]
    public $photos = [];

    public array $brands;

    public function mount(Sell $sell): void
    {
        $this->sell = $sell;
        $this->sellId = $sell->id;
        $this->productName = $sell->product_name ?? '';
        $this->brandName = $sell->brand_name ?? '';
        $this->photos = $sell->photos ?? [];
        $this->brands = Cache::remember('brands', 120, function () {
            return Brand::orderBy('name')->get()->pluck('name')->toArray();
        });
    }

    public function removePhoto($index)
    {
        $photo = $this->photos[$index];
        $photo->delete();
        unset($this->photos[$index]);
        $this->photos = array_values($this->photos);
    }

    public function save()
    {
        $this->validateStep();
        $this->validate();

        $photos = [];
        foreach ($this->photos as $photo) {
            // 'original_filename' => $photo->getClientOriginalName(),
            $photos[] = $photo->store(path: 'photos');
        }

        $this->sell->product_name = $this->productName;
        $this->sell->brand_name = $this->brandName;
        $this->sell->photos = $photos;
        $this->sell->step = SellStep::Submitted;
        $this->sell->save();

        $this->sell->refresh();

        Mail::to(config('services.notifications.admin_email'))
            ->send(new AdminSellSubmitted($this->sell));

        Mail::to($this->sell->email)
            ->send(new SellerSellSubmitted($this->sell));

        $this->redirect('/'.$this->sell->id, navigate: true);
    }

    private function validateStep()
    {
        $this->sell = Sell::where('id', $this->sellId)->where('step', $this->step)->firstOrFail();

        if (! $this->sell) {
            $this->redirect('/'.$this->sellId, navigate: true);
        }
    }

    protected function messages(): array
    {
        return [
            'productName.required' => 'Please enter the product name.',
            'productName.string' => 'The product name must be a valid string.',
            'productName.max' => 'The product name must not be longer than 255 characters.',
            'brandName.required' => 'Please select a brand.',
            'brandName.string' => 'The brand name must be a valid string.',
            'brandName.max' => 'The brand name must not be longer than 255 characters.',

            'photos.array' => 'Please upload your photos again.',
            'photos.min' => 'Please upload at least 4 photos.',
            'photos.*.image' => 'Each file must be an image.',
            'photos.*.max' => 'Each photo must not be larger than 30 MB.',

            'terms.required' => 'You must accept the terms.',
            'terms.accepted' => 'Please accept the terms to continue.',
        ];
    }
}
