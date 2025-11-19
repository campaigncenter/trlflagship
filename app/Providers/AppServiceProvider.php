<?php

namespace App\Providers;

use Filament\Actions\CreateAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Resources\Pages\CreateRecord;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use ZanySoft\Zip\Facades\Zip;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Model::shouldBeStrict($this->app->environment('local'));
        Model::automaticallyEagerLoadRelationships();

        Table::configureUsing(function (Table $table) {
            $table->paginated([10, 25, 50]);
        });

        Table::configureUsing(fn (Table $table) => $table->defaultDateTimeDisplayFormat('j. n. Y, H:i'));
        Table::configureUsing(fn (Table $table) => $table->defaultDateDisplayFormat('j. n. Y'));

        // Set default timezone for DateTimePicker
        DateTimePicker::configureUsing(function (DateTimePicker $component): void {
            $component->timezone(auth()->user()?->timezone ?? config('app.timezone'));
        });

        // Set default timezone for TextColumn for datetime attibutes
        TextColumn::configureUsing(function (TextColumn $component): void {
            if (in_array($component->getName(), ['created_at', 'exported_at', 'deleted_at', 'updated_at', 'published_at', 'email_verified_at', 'scheduled_at'])) {
                $component->timezone(auth()->user()?->timezone ?? config('app.timezone'));
            }
        });

        CreateRecord::disableCreateAnother();
        CreateAction::configureUsing(fn (CreateAction $action) => $action->createAnother(false));

        Response::macro('downloadZip', function (array $photos, $fileName) {
            $zipName = Str::slug($fileName.date('Y_m_d_H_i_s').'-'.Str::uuid().'.zip');
            $zipFileRelativePath = 'livewire-tmp/'.$zipName;
            $storage = Storage::disk('local');

            $zip = Zip::create($storage->path($zipFileRelativePath));

            foreach ($photos as $filename) {
                $zip->addFromString($filename, Storage::disk('local')->get($filename));
            }
            $zip->close();

            $headers = [
                'Content-Type' => 'application/zip',
                'Content-Disposition' => 'attachment; filename="'.$fileName,
                'Content-Length' => filesize($storage->path($zipFileRelativePath)),
                'Cache-Control' => 'no-cache, no-store, must-revalidate',
                'Pragma' => 'no-cache',
                'Expires' => '0',
            ];

            return response()->download($storage->path($zipFileRelativePath), $fileName, $headers);
        });
    }
}
