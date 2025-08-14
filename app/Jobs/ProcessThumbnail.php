<?php

namespace App\Jobs;

use App\Models\Thumbnail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class ProcessThumbnail implements ShouldQueue
{
    use Queueable;

    public $thumbnail;

    public function __construct(Thumbnail $thumbnail, int $priority)
    {
        $this->thumbnail = $thumbnail;
        $this->queue = match ($priority) {
            3 => 'enterprise',
            2 => 'pro',
            default => 'free',
        };
    }

    public function handle()
    {
        sleep(rand(1, 5)); // simulate processing delay
        $this->thumbnail->status = rand(0, 1) ? 'Processed' : 'Failed';
        $this->thumbnail->processed_at = now();
        $this->thumbnail->save();
    }
}
