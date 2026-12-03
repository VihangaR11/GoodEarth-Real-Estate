
@php
    $geUser = auth()->user();

    $geProperties = $geUser->properties()
        ->withCount('images')
        ->get();

    $gePropertyCount = $geProperties->count();

    $geWishlistCount = $geUser
        ->favoriteProperties()
        ->count();

    $gePhotoCount = $geProperties
        ->sum('images_count');
@endphp

<section class="ge-dashboard-overview">

    <div class="ge-dashboard-welcome">
        <div>
            <span class="ge-dashboard-eyebrow">
                YOUR GOODEARTH WORKSPACE
            </span>

            <h1>
                Welcome back,
                <span>{{ $geUser->name }}</span>
            </h1>

            <p>
                Manage your property advertisements,
                explore new opportunities and keep
                track of your favourite listings.
            </p>
        </div>

        <a href="{{ route('properties.create') }}"
           class="btn ge-dashboard-primary-btn">
            + Add New Property
        </a>
    </div>

    <div class="ge-dashboard-stats">

        <a href="{{ route('properties.mine') }}"
           class="ge-dashboard-stat-card">
            <div class="ge-dashboard-stat-top">
                <span>MY PROPERTIES</span>
                <span class="ge-dashboard-stat-icon"
                      aria-hidden="true">⌂</span>
            </div>

            <strong>{{ $gePropertyCount }}</strong>

            <small>
                Advertisements you have published
            </small>
        </a>

        <a href="{{ route('wishlist.index') }}"
           class="ge-dashboard-stat-card">
            <div class="ge-dashboard-stat-top">
                <span>SAVED PROPERTIES</span>
                <span class="ge-dashboard-stat-icon"
                      aria-hidden="true">♡</span>
            </div>

            <strong>{{ $geWishlistCount }}</strong>

            <small>
                Properties in your wishlist
            </small>
        </a>

        <a href="{{ route('properties.mine') }}"
           class="ge-dashboard-stat-card">
            <div class="ge-dashboard-stat-top">
                <span>UPLOADED PHOTOS</span>
                <span class="ge-dashboard-stat-icon"
                      aria-hidden="true">▧</span>
            </div>

            <strong>{{ $gePhotoCount }}</strong>

            <small>
                Photographs across your listings
            </small>
        </a>

    </div>

    <div class="ge-dashboard-actions">
        <div class="ge-dashboard-actions-intro">
            <span class="ge-dashboard-eyebrow">
                QUICK ACCESS
            </span>
            <h2>What would you like to do?</h2>
        </div>

        <div class="ge-dashboard-action-grid">

            <a href="{{ route('properties.create') }}"
               class="ge-dashboard-action-card">
                <span class="ge-dashboard-action-symbol"
                      aria-hidden="true">+</span>
                <strong>List a Property</strong>
                <small>
                    Publish a new advertisement
                </small>
                <span class="ge-dashboard-action-arrow"
                      aria-hidden="true">→</span>
            </a>

            <a href="{{ route('properties.mine') }}"
               class="ge-dashboard-action-card">
                <span class="ge-dashboard-action-symbol"
                      aria-hidden="true">⌂</span>
                <strong>Manage Listings</strong>
                <small>
                    Edit and organize your properties
                </small>
                <span class="ge-dashboard-action-arrow"
                      aria-hidden="true">→</span>
            </a>

            <a href="{{ route('properties.index') }}"
               class="ge-dashboard-action-card">
                <span class="ge-dashboard-action-symbol"
                      aria-hidden="true">⌕</span>
                <strong>Explore Properties</strong>
                <small>
                    Discover available advertisements
                </small>
                <span class="ge-dashboard-action-arrow"
                      aria-hidden="true">→</span>
            </a>

        </div>
    </div>

</section>
