@extends('layouts.app')

@section('title', 'Explore Properties | GoodEarth')

@section('content')
@php
    $categories = [
        'land' => 'Land',
        'house' => 'Houses',
        'apartment' => 'Apartments',
        'commercial' => 'Commercial',
    ];

    $listingTypes = [
        'sale' => 'For Sale',
        'rent' => 'For Rent',
    ];

    $sortOptions = [
        'newest' => 'Newest First',
        'price_low' => 'Price: Low to High',
        'price_high' => 'Price: High to Low',
    ];

    $search = request('search', '');
    $category = request('category', '');
    $listingType = request('listing_type', '');
    $minPrice = request('min_price', '');
    $maxPrice = request('max_price', '');
    $sort = request('sort', 'newest');

    $activeFilters = array_filter([
        'search' => $search,
        'category' => $category,
        'listing_type' => $listingType,
        'min_price' => $minPrice,
        'max_price' => $maxPrice,
    ], fn ($value) => $value !== '' && $value !== null);

    $hasFilters = count($activeFilters) > 0;

    $currency = fn ($price) => 'LKR ' .
        number_format((float) $price, 0);
@endphp

<div class="ge-explore-page">

    {{-- INTRODUCTION --}}
    <section class="ge-explore-heading">
        <div>
            <span class="ge-explore-eyebrow">
                THE GOODEARTH COLLECTION
            </span>

            <h1>Find a place to <em>call yours.</em></h1>

            <p>
                Explore houses, apartments, land and commercial
                properties. Discover your next opportunity
                with GoodEarth.
            </p>
        </div>

        @auth
            <a href="{{ route('properties.create') }}"
               class="btn ge-explore-add-btn">
                <span aria-hidden="true">+</span>
                List a Property
            </a>
        @endauth
    </section>

    {{-- SEARCH BAR --}}
    <section class="ge-explore-search-shell">
        <form method="GET"
              action="{{ route('properties.index') }}"
              class="ge-explore-search-form">

            <label for="geSearch"
                   class="visually-hidden">
                Search properties
            </label>

            <span class="ge-explore-search-symbol"
                  aria-hidden="true">
                &#9906;
            </span>

            <input
                id="geSearch"
                type="search"
                name="search"
                class="form-control ge-explore-search-input"
                value="{{ $search }}"
                placeholder="Search by title, city or location..."
            >

            {{-- Preserve the other filters on search --}}
            @foreach ([
                'category' => $category,
                'listing_type' => $listingType,
                'min_price' => $minPrice,
                'max_price' => $maxPrice,
                'sort' => $sort,
            ] as $key => $value)
                @if ($value !== '')
                    <input type="hidden"
                           name="{{ $key }}"
                           value="{{ $value }}">
                @endif
            @endforeach

            <button type="submit"
                    class="btn ge-explore-search-btn">
                Search Properties
            </button>
        </form>
    </section>

    <div class="ge-explore-layout">

        {{-- FILTER SIDEBAR --}}
        <aside class="ge-explore-sidebar">

            <div class="ge-explore-mobile-filter-toggle">
                <button
                    class="btn ge-explore-filter-toggle"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#geExploreFilters"
                    aria-expanded="false"
                    aria-controls="geExploreFilters">
                    Filters &amp; Preferences
                    @if ($hasFilters)
                        <span class="ge-filter-count">
                            {{ count($activeFilters) }}
                        </span>
                    @endif
                </button>
            </div>

            <div class="collapse ge-explore-filters"
                 id="geExploreFilters">

                <div class="ge-explore-filter-card">

                    <div class="ge-explore-filter-header">
                        <div>
                            <span class="ge-explore-filter-kicker">
                                REFINE YOUR SEARCH
                            </span>
                            <h2>Filters</h2>
                        </div>

                        <a href="{{ route('properties.index') }}"
                           class="ge-explore-clear">
                            Clear all
                        </a>
                    </div>

                    <form method="GET"
                          action="{{ route('properties.index') }}">

                        <input type="hidden"
                               name="search"
                               value="{{ $search }}">

                        <input type="hidden"
                               name="sort"
                               value="{{ $sort }}">

                        {{-- PROPERTY CATEGORY --}}
                        <div class="ge-explore-filter-group">
                            <label for="geCategory"
                                   class="form-label">
                                Property Category
                            </label>

                            <select name="category"
                                    id="geCategory"
                                    class="form-select">
                                <option value="">
                                    All Categories
                                </option>

                                @foreach ($categories as $value => $label)
                                    <option
                                        value="{{ $value }}"
                                        @selected($category === $value)>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- LISTING TYPE --}}
                        <div class="ge-explore-filter-group">
                            <label for="geListingType"
                                   class="form-label">
                                Listing Type
                            </label>

                            <select name="listing_type"
                                    id="geListingType"
                                    class="form-select">
                                <option value="">
                                    Sale &amp; Rent
                                </option>

                                @foreach ($listingTypes as $value => $label)
                                    <option
                                        value="{{ $value }}"
                                        @selected($listingType === $value)>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- PRICE RANGE --}}
                        <div class="ge-explore-filter-group">
                            <label class="form-label">
                                Price Range (LKR)
                            </label>

                            <div class="ge-explore-price-fields">
                                <div>
                                    <label for="geMinPrice"
                                           class="ge-explore-small-label">
                                        Minimum
                                    </label>

                                    <input
                                        id="geMinPrice"
                                        type="number"
                                        name="min_price"
                                        min="0"
                                        step="1"
                                        value="{{ $minPrice }}"
                                        placeholder="Min price"
                                        class="form-control"
                                    >
                                </div>

                                <div>
                                    <label for="geMaxPrice"
                                           class="ge-explore-small-label">
                                        Maximum
                                    </label>

                                    <input
                                        id="geMaxPrice"
                                        type="number"
                                        name="max_price"
                                        min="0"
                                        step="1"
                                        value="{{ $maxPrice }}"
                                        placeholder="Max price"
                                        class="form-control"
                                    >
                                </div>
                            </div>
                        </div>

                        <button type="submit"
                                class="btn ge-explore-apply-btn w-100">
                            Apply Filters
                        </button>
                    </form>

                    <div class="ge-explore-filter-footnote">
                        Discover properties that match your
                        needs and budget.
                    </div>

                </div>
            </div>
        </aside>

        {{-- PROPERTY RESULTS --}}
        <div class="ge-explore-results">

            {{-- RESULTS TOOLBAR --}}
            <div class="ge-explore-toolbar">
                <div>
                    <span class="ge-explore-results-kicker">
                        AVAILABLE PROPERTIES
                    </span>

                    <h2>
                        Explore Listings
                        <span class="ge-explore-result-count">
                            {{ $properties->total() }}
                        </span>
                    </h2>

                    <p>
                        {{ $properties->total() }}
                        {{ \Illuminate\Support\Str::plural(
                            'property',
                            $properties->total()
                        ) }}
                        found
                    </p>
                </div>

                <form method="GET"
                      action="{{ route('properties.index') }}"
                      class="ge-explore-sort-form">

                    @foreach ([
                        'search' => $search,
                        'category' => $category,
                        'listing_type' => $listingType,
                        'min_price' => $minPrice,
                        'max_price' => $maxPrice,
                    ] as $key => $value)
                        @if ($value !== '')
                            <input type="hidden"
                                   name="{{ $key }}"
                                   value="{{ $value }}">
                        @endif
                    @endforeach

                    <label for="geSort">
                        Sort by
                    </label>

                    <select
                        name="sort"
                        id="geSort"
                        class="form-select"
                        onchange="this.form.submit()">

                        @foreach ($sortOptions as $value => $label)
                            <option value="{{ $value }}"
                                    @selected($sort === $value)>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>

                    <noscript>
                        <button type="submit"
                                class="btn btn-outline-secondary btn-sm">
                            Sort
                        </button>
                    </noscript>
                </form>
            </div>

            {{-- ACTIVE FILTERS --}}
            @if ($hasFilters)
                <div class="ge-explore-active-filters">
                    <span class="ge-explore-active-label">
                        Active filters:
                    </span>

                    @foreach ($activeFilters as $key => $value)
                        @php
                            $filterLabel = match ($key) {
                                'search' => 'Search: ' . $value,
                                'category' => $categories[$value] ?? ucfirst($value),
                                'listing_type' => $listingTypes[$value] ?? ucfirst($value),
                                'min_price' => 'Min: ' . $currency($value),
                                'max_price' => 'Max: ' . $currency($value),
                                default => $value,
                            };

                            $removeUrl = route(
                                'properties.index',
                                array_filter(
                                    array_merge(
                                        request()->except(['page', $key]),
                                        []
                                    ),
                                    fn ($v) => $v !== '' && $v !== null
                                )
                            );
                        @endphp

                        <a href="{{ $removeUrl }}"
                           class="ge-explore-filter-chip">
                            {{ $filterLabel }}
                            <span aria-hidden="true">&times;</span>
                            <span class="visually-hidden">
                                Remove filter
                            </span>
                        </a>
                    @endforeach

                    <a href="{{ route('properties.index') }}"
                       class="ge-explore-reset-link">
                        Reset
                    </a>
                </div>
            @endif

            {{-- PROPERTY GRID --}}
            @if ($properties->count() > 0)

                <div class="ge-explore-property-grid">

                    @foreach ($properties as $property)
                        <article class="ge-explore-property-card">

                            <div class="ge-explore-property-media">

                                <a href="{{ route('properties.show', $property) }}"
                                   aria-label="View {{ $property->title }}">

                                    @if ($property->property_image)
                                        <img
                                            src="{{ asset('storage/' . $property->property_image) }}"
                                            alt="Photograph of{{ $property->title }}"
                                            loading="lazy"
                                            decoding="async"
                                            width="640"
                                            height="430"
                                        >
                                    @else
                                        <div class="ge-explore-image-placeholder">
                                            <span aria-hidden="true">
                                                &#8962;
                                            </span>
                                            <small>GoodEarth Property</small>
                                        </div>
                                    @endif
                                </a>

                                <div class="ge-explore-card-badges">
                                    <span class="ge-explore-type-badge">
                                        {{ ($property->listing_type ?? 'sale') === 'rent'
                                            ? 'For Rent'
                                            : 'For Sale' }}
                                    </span>

                                    @if ($property->category)
                                        <span class="ge-explore-category-badge">
                                            {{ ucfirst($property->category) }}
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <div class="ge-explore-property-content">

                                <div class="ge-explore-property-location">
                                    <span aria-hidden="true">&#9679;</span>
                                    {{ $property->location }}
                                </div>

                                <h3>
                                    <a href="{{ route('properties.show', $property) }}">
                                        {{ $property->title }}
                                    </a>
                                </h3>

                                <p class="ge-explore-property-description">
                                    {{ \Illuminate\Support\Str::limit(
                                        strip_tags($property->description ?? ''),
                                        92
                                    ) }}
                                </p>

                                <div class="ge-explore-property-price">
                                    {{ $currency($property->price) }}

                                    @if (($property->listing_type ?? 'sale') === 'rent')
                                        <span> / rental</span>
                                    @endif
                                </div>

                                <div class="ge-explore-property-footer">

                                    <span class="ge-explore-property-owner">
                                        Listed by
                                        <strong>
                                            {{ $property->user?->name ?? 'GoodEarth User' }}
                                        </strong>
                                    </span>

                                    <a href="{{ route('properties.show', $property) }}"
                                       class="ge-explore-view-link">
                                        View Details
                                        <span aria-hidden="true">&rarr;</span>
                                    </a>

                                </div>
                            </div>

                        </article>
                    @endforeach

                </div>

                {{-- PAGINATION --}}
                @if ($properties->hasPages())
                    <div class="ge-explore-pagination">
                        {{ $properties->withQueryString()->links() }}
                    </div>
                @endif

            @else

                {{-- EMPTY STATE --}}
                <div class="ge-explore-empty">
                    <div class="ge-explore-empty-icon"
                         aria-hidden="true">
                        &#8962;
                    </div>

                    <h3>No matching properties found</h3>

                    <p>
                        Try adjusting your search or removing
                        some filters to discover more listings.
                    </p>

                    <a href="{{ route('properties.index') }}"
                       class="btn ge-explore-apply-btn">
                        View All Properties
                    </a>
                </div>

            @endif
        </div>
    </div>
</div>
@endsection
