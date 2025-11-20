<?php

namespace App\Filament\Widgets;

use App\Models\Setting;
use Filament\Widgets\Widget;

class SettingsToggle extends Widget
{
    protected string $view = 'filament.widgets.settings-toggle';
    public bool $state = true;

    public function mount(): void
    {
        $this->state = Setting::first()?->is_active ?? false;
    }

    public function updatedState(bool $value): void
    {
        $setting = Setting::firstOrFail();
        $setting->update(['is_active' => $value]);

        \Filament\Notifications\Notification::make()
             ->title('Setting updated')
             ->success()
             ->send();
    }
}
