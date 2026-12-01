<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use App\Models\PropertyImage;
use Illuminate\Support\Facades\DB;

class PropertyController extends Controller
{
    public function index(Request $request) {
         $filters = $request->validate([
        'search' => ['nullable', 'string', 'max:150'],
        'category' => [
            'nullable',
            'in:house,apartment,land,commercial'
        ],
        'listing_type' => ['nullable', 'in:sale,rent'],
        'min_price' => ['nullable', 'numeric', 'min:0'],
        'max_price' => [
            'nullable',
            'numeric',
            'min:0',
            'gte:min_price'
        ],
        'sort' => [
            'nullable',
            'in:newest,price_low,price_high'
        ],
    ]);

    $query = Property::query()->with('user');

    if (!empty($filters['search'])) {

        $search = trim($filters['search']);

        $query->where(function ($q) use ($search) {

            $q->where('title', 'like', '%' . $search . '%')
              ->orWhere('location', 'like', '%' . $search . '%');

        });
    }

    if (!empty($filters['category'])) {
        $query->where(
            'category',
            $filters['category']
        );
    }

    if (!empty($filters['listing_type'])) {
        $query->where(
            'listing_type',
            $filters['listing_type']
        );
    }

    if (isset($filters['min_price'])
        && $filters['min_price'] !== '') {

        $query->where(
            'price',
            '>=',
            $filters['min_price']
        );
    }

    if (isset($filters['max_price'])
        && $filters['max_price'] !== '') {

        $query->where(
            'price',
            '<=',
            $filters['max_price']
        );
    }

    $sort = $filters['sort'] ?? 'newest';

    switch ($sort) {

        case 'price_low':
            $query->orderBy('price', 'asc')
                  ->orderBy('id', 'desc');
            break;

        case 'price_high':
            $query->orderBy('price', 'desc')
                  ->orderBy('id', 'desc');
            break;

        default:
            $query->latest();
            break;
    }

    $properties = $query
        ->paginate(9)
        ->withQueryString();

    return view(
        'properties.index',
        compact('properties')
    );
    }

    public function myListings(): View
    {
        $properties = auth()->user()
            ->properties()
            ->latest()
            ->paginate(9);

        return view('properties.my-listings', compact('properties'));
    }

    public function create(): View
    {
        return view('properties.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->rules(true));

        $images = $request->file('images');

        unset($data['images']);

        $property = auth()->user()->properties()->create([
            ...$data,
            'listing_date' => now()->toDateString(),
        ]);

        foreach ($images as $index => $image) {
            $path = $image->store('properties', 'public');

            $property->images()->create([
                'image_path' => $path,
                'is_primary' => $index === 0,
                'sort_order' => $index,
            ]);

            if ($index === 0) {
                $property->update(['property_image' => $path]);
            }
        }

        return redirect()
            ->route('properties.show', $property)
            ->with('success', 'Property published successfully!');
    }

    public function show(Property $property): View
    {
        $property->load(['user', 'images']);

        return view('properties.show', compact('property'));
    }

    public function edit(Property $property): View
    {
        abort_unless(
            $property->user_id === auth()->id(),
            403,
            'You cannot edit another user\'s listing.'
        );

        return view('properties.edit', compact('property'));
    }

    public function update(
        Request $request,
        Property $property
    ): RedirectResponse {
        abort_unless($property->user_id === auth()->id(), 403);

        $data = $request->validate($this->rules(false));

        unset($data['images']);

        $property->update($data);

        if ($request->hasFile('images')) {
            $nextOrder = (int) $property->images()
                ->max('sort_order') + 1;

            foreach ($request->file('images') as $image) {
                $path = $image->store('properties', 'public');

                $isPrimary = !$property->property_image;

                $property->images()->create([
                    'image_path' => $path,
                    'is_primary' => $isPrimary,
                    'sort_order' => $nextOrder++,
                ]);

                if ($isPrimary) {
                    $property->update(['property_image' => $path]);
                }
            }
        }

        return redirect()
            ->route('properties.show', $property)
            ->with('success', 'Property updated successfully!');
    }

    public function destroy(Property $property): RedirectResponse
    {
         // Only the listing owner can delete the property.
    abort_unless(
        $property->user_id === auth()->id(),
        403,
        'You are not authorized to delete this property.'
    );

    // Collect gallery paths before deleting database records.
    $imagePaths = $property->images()
        ->pluck('image_path')
        ->filter()
        ->all();

    // Some older properties may store a cover image
    // outside the property_images gallery records.
    if (!empty($property->property_image)) {
        $imagePaths[] = $property->property_image;
    }

    $imagePaths = array_values(array_unique($imagePaths));

    // Delete dependent data and the property together.
    DB::transaction(function () use ($property) {

        // Remove this property from all users' wishlists.
        DB::table('wishlists')
            ->where('property_id', $property->id)
            ->delete();

        // Delete gallery database records.
        $property->images()->delete();

        // Delete the property itself.
        $property->delete();
    });

    // Only remove files after the DB transaction succeeded.
    // Never delete a file still referenced by another record.
    foreach ($imagePaths as $path) {

        $usedByGallery = PropertyImage::where(
            'image_path',
            $path
        )->exists();

        $usedAsCover = Property::where(
            'property_image',
            $path
        )->exists();

        if (!$usedByGallery && !$usedAsCover) {
            Storage::disk('public')->delete($path);
        }
    }

    return redirect()
        ->route('properties.mine')
        ->with(
            'success',
            'Property and its associated data were deleted successfully.'
        );
    }

public function destroyImage(
    Property $property,
    PropertyImage $image
): RedirectResponse {

    // Only the property owner can delete images.
    abort_unless(
        $property->user_id === auth()->id(),
        403,
        'Unauthorized action.'
    );

    // Ensure this image belongs to this property.
    abort_unless(
        $image->property_id === $property->id,
        404
    );

    // Prevent removing the last remaining image.
    if ($property->images()->count() <= 1) {
        return back()->withErrors([
            'images' => 'A property must have at least one image. Upload another image before removing the last one.',
        ]);
    }

    $deletedPath = $image->image_path;

    $wasPrimary = $image->is_primary
        || $property->property_image === $deletedPath;

    // Delete this gallery record.
    $image->delete();

    if ($wasPrimary) {
        // Select the next available image.
        $nextImage = $property->images()
            ->orderBy('sort_order')
            ->first();

        if ($nextImage) {
            // Keep only one primary image.
            $property->images()->update([
                'is_primary' => false,
            ]);

            $nextImage->update([
                'is_primary' => true,
            ]);

            $property->update([
                'property_image' => $nextImage->image_path,
            ]);
        }
    }

    // Remove the physical file if no other record uses it.
    $stillUsed = \App\Models\PropertyImage::where(
        'image_path',
        $deletedPath
    )->exists();

    if (
        !$stillUsed
        && !Property::where(
            'property_image',
            $deletedPath
        )->exists()
    ) {
        Storage::disk('public')->delete($deletedPath);
    }

    return redirect()
        ->route('properties.edit', $property)
        ->with('success', 'Photo removed successfully.');
}

public function setPrimaryImage(
    Property $property,
    PropertyImage $image
): RedirectResponse {

    // Only the owner can change the cover photo.
    abort_unless(
        $property->user_id === auth()->id(),
        403,
        'You cannot manage another user\'s property.'
    );

    // Confirm that the selected image belongs to this property.
    abort_unless(
        $image->property_id === $property->id,
        404
    );

    DB::transaction(function () use ($property, $image) {

        // Remove the primary status from all gallery photos.
        $property->images()->update([
            'is_primary' => false,
        ]);

        // Make the selected photo primary.
        $image->update([
            'is_primary' => true,
        ]);

        // Update the cover image used by listing cards.
        $property->update([
            'property_image' => $image->image_path,
        ]);
    });

    return redirect()
        ->route('properties.edit', $property)
        ->with('success', 'Primary photo updated successfully!');
}

    private function rules(bool $creating): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'category' => [
                'required',
                Rule::in(['house', 'apartment', 'land', 'commercial']),
            ],
            'listing_type' => [
                'required',
                Rule::in(['sale', 'rent']),
            ],
            'description' => ['required', 'string', 'max:5000'],
            'location' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0', 'max:9999999999999.99'],
            'contact_number' => [
                'required', 'string', 'max:20',
                'regex:/^\+?[0-9 ]{9,20}$/',
            ],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'images' => [
                $creating ? 'required' : 'sometimes',
                'array',
                $creating ? 'min:1' : 'min:1',
                'max:6',
            ],
            'images.*' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:4096',
            ],
        ];
    }
}
