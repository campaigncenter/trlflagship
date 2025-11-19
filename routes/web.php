<?php

use App\Enums\SellStep;
use App\Models\Sell;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('step1');
});

Route::get('/{sell}', function (Sell $sell) {
    return match ($sell->step) {
        SellStep::Step2 => view('step2', compact('sell')),
        SellStep::Step3 => view('step3', compact('sell')),
        default => view('thanks'),
    };
});
