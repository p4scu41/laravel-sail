<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class BookUpdateStock implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(public int $bookId)
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        sleep(rand(1, 5));
        Log::info('BookUpdateStock', ['BookId' => $this->bookId]);
    }
}
