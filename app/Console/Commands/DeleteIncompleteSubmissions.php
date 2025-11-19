<?php

namespace App\Console\Commands;

use App\Actions\DeleteIncompleteSubmissionsAction;
use Illuminate\Console\Command;

class DeleteIncompleteSubmissions extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:delete-incomplete-submissions';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Delete incomplete submissions older than 24 hours';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        (new DeleteIncompleteSubmissionsAction)->handle();
        $this->info('Done');
    }
}
