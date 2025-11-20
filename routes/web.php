<?php

use App\Models\Join;
use App\Models\Setting;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $isEnabled = Setting::query()->first()?->is_active ?? true;

    if (!$isEnabled) {
        return redirect('https://therealluxury.com');
    }

    return view('landing');
});

Route::get('/{join}', function (Join $join) {
    return view('thanks');
});
