<?php

// app/Services/SubmissionService.php
namespace App\Services;

use App\Jobs\ProcessThumbnail;
use App\Models\User;
use Illuminate\Validation\ValidationException;

class SubmissionService
{
    /**
     * Create a new submission, generate image records, and dispatch processing jobs.
     *
     * @param User $user The authenticated user.
     * @param array $urls An array of image URLs.
     * @return \App\Models\Submission
     */
    public function createAndDispatch(User $user, array $urls): \App\Models\Submission
    {
        // 1. Validate the URL count against the user's quota from the config file.
        $this->validateQuota($user, count($urls));

        // 2. Create a parent submission record.
        $submission = $user->submissions()->create();

        // 3. Get the correct queue name from the config file.
        $queueName = config('thumbnail.queues.' . $user->tier, 'low');

        // 4. Create an Image record for each URL and dispatch a job to the correct queue.
        foreach ($urls as $url) {
            if (empty($url)) continue; // Skip empty lines

            $image = $submission->images()->create([
                'url' => trim($url),
                'status' => 'pending',
            ]);

            ProcessThumbnail::dispatch($image)->onQueue($queueName);
        }

        return $submission;
    }

    /**
     * Check if the number of submitted URLs exceeds the user's allowed quota.
     *
     * @param User $user
     * @param int $urlCount
     * @throws ValidationException
     */
    protected function validateQuota(User $user, int $urlCount): void
    {
        $quota = config('thumbnail.quotas.' . $user->tier, 50);

        if ($urlCount > $quota) {
            // This exception will be caught by Laravel and displayed to the user.
            throw ValidationException::withMessages([
                'urls' => "Your tier allows a maximum of {$quota} URLs per submission. You submitted {$urlCount}.",
            ]);
        }
    }
}
