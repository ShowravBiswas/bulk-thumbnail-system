<?php

namespace App\Http\Controllers;

use App\Models\Image;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Inertia\Inertia;

class DashboardController extends Controller
{
    // public function index(Request $request)
    // {
    //     $user = Auth::user();
    //     $images = Image::whereHas('submission', function ($query) use ($user) {
    //         $query->where('user_id', $user->id);
    //     })
    //         ->when($request->status, function ($query, $status) {
    //             return $query->where('status', $status);
    //         })
    //         ->latest()
    //         ->paginate(20);

    //     $images->getCollection()->transform(function ($image) {
    //         $image->created_at_human = $image->created_at->diffForHumans();
    //         return $image;
    //     });

    //     return Inertia::render('Dashboard', [
    //         'images' => $images
    //     ]);
    // }

    public function index(Request $request)
    {
        $user = $request->user();

        $images = Cache::remember(
            "user_{$user->id}_images_{$request->status}",
            60,
            fn() =>
            Image::with(['submission:id,user_id'])
                ->whereHas('submission', fn($q) => $q->where('user_id', $user->id))
                ->when($request->status, fn($q, $status) => $q->where('status', $status))
                ->latest()
                ->paginate(15)
        );

        // map instead of transform for better performance
        $images->getCollection()->transform(fn($image) => [
            'id' => $image->id,
            'url' => $image->url,
            'status' => $image->status,
            'created_at_human' => $image->created_at->diffForHumans(),
        ]);

        return Inertia::render('Dashboard', [
            'images' => $images
        ]);
    }
}
