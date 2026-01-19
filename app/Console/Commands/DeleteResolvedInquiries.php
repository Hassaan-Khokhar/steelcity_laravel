<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Inquiry;
use Carbon\Carbon;

class DeleteResolvedInquiries extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'inquiries:cleanup';

    /**
     * The console command description.
     */
    protected $description = 'Delete resolved inquiries older than 3 days';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $threeDaysAgo = Carbon::now()->subDays(3);

        $deleted = Inquiry::where('status', 'Resolved')
            ->where('created_at', '<', $threeDaysAgo)
            ->delete();

        $this->info("Deleted {$deleted} resolved inquiries older than 3 days.");

        return Command::SUCCESS;
    }
}
