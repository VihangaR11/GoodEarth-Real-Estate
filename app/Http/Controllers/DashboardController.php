<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        // Count only properties belonging to this user.
        $propertyCount = $user->properties()->count();

        // Count properties saved by this user.
        $wishlistCount = $user->favoriteProperties()->count();

        // Count images belonging to this user's properties.
        $imageCount = $user->properties()
            ->withCount('images')
            ->get()
            ->sum('images_count');

        // Fetch the user's latest listings.
        $recentProperties = $user->properties()
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'propertyCount',
            'wishlistCount',
            'imageCount',
            'recentProperties'
        ));
    }
}
