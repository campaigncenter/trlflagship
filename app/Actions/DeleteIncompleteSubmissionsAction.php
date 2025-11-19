<?php

namespace App\Actions;

use App\Enums\SellStep;
use App\Models\Sell;

class DeleteIncompleteSubmissionsAction
{
    public function handle(): void
    {
        Sell::whereNot('step', SellStep::Submitted)
            ->where('created_at', '<', now()->subHours(24))
            ->delete();

        Sell::where('step', SellStep::Submitted)
            ->where('created_at', '<', now()->subDays(30))
            ->delete();
    }
}
