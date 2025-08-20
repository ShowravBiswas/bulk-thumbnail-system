<?php

// app/Http/Controllers/SubmissionController.php
namespace App\Http\Controllers;

use App\Services\SubmissionService;
use Illuminate\Http\Request;

class SubmissionController extends Controller
{
    public function __construct(protected SubmissionService $submissionService)
    {
        // The service is automatically injected by Laravel's service container.
    }

    /**
     * Handle the form submission for creating new thumbnails.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'urls' => ['required', 'string'],
        ]);

        // Extract URLs from the textarea, filtering out any empty lines.
        $urls = array_filter(explode("\n", trim($validated['urls'])));

        // Let the service handle all the complex logic!
        $this->submissionService->createAndDispatch($request->user(), $urls);

        return redirect()->route('dashboard')->with('success', 'Your images have been submitted for processing!');
    }
}
