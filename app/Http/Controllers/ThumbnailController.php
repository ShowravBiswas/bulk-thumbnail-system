<?php

namespace App\Http\Controllers;

use App\Jobs\ProcessThumbnail;
use App\Models\Thumbnail;
use Illuminate\Http\Request;

class ThumbnailController extends Controller
{
    public function store(Request $request)
    {
        $urls = array_filter(explode("\n", $request->input('image_urls')));
        $user = auth()->user();
        $quota = match ($user->tier) {
            'enterprise' => 200,
            'pro' => 100,
            default => 50,
        };
        $priority = match ($user->tier) {
            'enterprise' => 3,
            'pro' => 2,
            default => 1,
        };

        foreach (array_slice($urls, 0, $quota) as $url) {
            $thumbnail = Thumbnail::create(['image_url' => trim($url)]);
            ProcessThumbnail::dispatch($thumbnail, $priority)->onQueue($priority);
        }

        return back()->with('status', 'Thumbnails queued for processing.');
    }
}
