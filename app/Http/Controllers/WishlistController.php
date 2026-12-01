<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WishlistController extends Controller
{
    public function index(Request $request): View
    {
        $properties = $request->user()
            ->favoriteProperties()
            ->with('user')
            ->orderByPivot('created_at', 'desc')
            ->paginate(9);

        return view('wishlists.index', compact('properties'));
    }

    public function store(
        Request $request,
        Property $property
    ): RedirectResponse {
        $request->user()
            ->favoriteProperties()
            ->syncWithoutDetaching([$property->id]);

        return back()->with(
            'success',
            'Property added to your wishlist!'
        );
    }

    public function destroy(
        Request $request,
        Property $property
    ): RedirectResponse {
        $request->user()
            ->favoriteProperties()
            ->detach($property->id);

        return back()->with(
            'success',
            'Property removed from your wishlist.'
        );
    }
}
