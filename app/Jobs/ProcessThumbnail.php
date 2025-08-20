<?php

namespace App\Jobs;

use App\Models\Image;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ProcessThumbnail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public Image $image)
    {
        //
    }

    public function handle(): void
    {
        // 1. Simulate processing delay (2 to 10 seconds)
        sleep(rand(2, 10));

        // 2. Simulate success/failure (90% chance of success)
        $isSuccess = rand(1, 100) <= 90;

        // 3. Update the image record in the database
        $this->image->update([
            'status' => $isSuccess ? 'processed' : 'failed',
            'processed_at' => now(),
        ]);

        // In a real app, you would broadcast an event here for real-time updates
        // event(new ThumbnailStatusUpdated($this->image));
    }
}
