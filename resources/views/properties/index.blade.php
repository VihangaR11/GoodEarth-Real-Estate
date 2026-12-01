@extends('layouts.app')

@section('title', 'Explore Properties')

@section('content')

{{-- Page Header --}}
<div class="d-flex justify-content-between
            align-items-end flex-wrap gap-3 mb-4">

    <div>
        <div class="eyebrow">GoodEarth Marketplace</div>

        <h1 class="page-title mt-2">
            Explore Properties
        </h1>

        <p class="muted mb-0">
            Find your ideal property across Sri Lanka.
        </p>
    </div>

    @auth
        <a
            href="{{ route('properties.create') }}"
            class="btn btn-earth"
        >
            + Add Property
        </a>
    @endauth

</div>

<div class="row g-4">

    {{-- Search and Filter Sidebar --}}
    <div class="col-lg-3">

        <div class="soft-card p-4">

            <div class="eyebrow mb-2">
                Refine Results
            </div>

            <h2 class="h5 fw-bold mb-4">
                Search & Filters
            </h2>

            <form
                action="{{ route('properties.index') }}"
                method="GET"
                role="search"
            >

                {{-- Keyword Search --}}
                <div class="mb-3">

                    <label
                        class="form-label fw-semibold"
                        for="search"
                    >
                        Search
                    </label>

                    <input
                        type="search"
                        class="form-control"
                        id="search"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Title or location"
                    >

                </div>

                {{-- Category --}}
                <div class="mb-3">

                    <label
                        class="form-label fw-semibold"
                        for="category"
                    >
                        Property Category
                    </label>

                    <select
                        class="form-select"
                        id="category"
                        name="category"
                    >

                        <option value="">
                            All Categories
                        </option>

                        @foreach([
                            'house' => 'Houses',
                            'apartment' => 'Apartments',
                            'land' => 'Land',
                            'commercial' => 'Commercial',
                        ] as $value => $label)

                            <option
                                value="{{ $value }}"
                                @selected(request('category') === $value)
                            >
                                {{ $label }}
                            </option>

                        @endforeach

                    </select>

                </div>

                {{-- Listing Type --}}
                <div class="mb-3">

                    <label
                        class="form-label fw-semibold"
                        for="listing_type"
                    >
                        Listing Type
                    </label>

                    <select
                        class="form-select"
                        id="listing_type"
                        name="listing_type"
                    >
                        <option value="">Sale or Rent</option>

                        <option
                            value="sale"
                            @selected(request('listing_type') === 'sale')
                        >
                            For Sale
                        </option>

                        <option
                            value="rent"
                            @selected(request('listing_type') === 'rent')
                        >
                            For Rent
                        </option>
                    </select>

                </div>

                {{-- Price Range --}}
                <div class="mb-3">

                    <label
                        class="form-label fw-semibold"
                        for="min_price"
                    >
                        Minimum Price (LKR)
                    </label>

                    <input
                        type="number"
                        class="form-control"
                        id="min_price"
                        name="min_price"
                        min="0"
                        step="0.01"
                        value="{{ request('min_price') }}"
                        placeholder="Minimum"
                    >

                </div>

                <div class="mb-3">

                    <label
                        class="form-label fw-semibold"
                        for="max_price"
                    >
                        Maximum Price (LKR)
                    </label>

                    <input
                        type="number"
                        class="form-control"
                        id="max_price"
                        name="max_price"
                        min="0"
                        step="0.01"
                        value="{{ request('max_price') }}"
                        placeholder="Maximum"
                    >

                </div>

                {{-- Sorting --}}
                <div class="mb-4">

                    <label
                        class="form-label fw-semibold"
                        for="sort"
                    >
                        Sort Results
                    </label>

                    <select
                        class="form-select"
                        id="sort"
                        name="sort"
                    >

                        <option
                            value="newest"
                            @selected(request('sort', 'newest') === 'newest')
                        >
                            Newest First
                        </option>

                        <option
                            value="price_low"
                            @selected(request('sort') === 'price_low')
                        >
                            Lowest Price
                        </option>

                        <option
                            value="price_high"
                            @selected(request('sort') === 'price_high')
                        >
                            Highest Price
                        </option>

                    </select>

                </div>

                <div class="d-grid gap-2">

                    <button
                        type="submit"
                        class="btn btn-earth"
                    >
                        Apply Filters
                    </button>

                    <a
                        href="{{ route('properties.index') }}"
                        class="btn btn-outline-secondary"
                    >
                        Clear Filters
                    </a>

                </div>

            </form>

        </div>

    </div>

    {{-- Property Results --}}
    <div class="col-lg-9">

        <div class="d-flex justify-content-between
                    align-items-center flex-wrap gap-2 mb-3">

            <div>

                <h2 class="h5 fw-bold mb-1">
                    Available Properties
                </h2>

                <p class="muted small mb-0">
                    {{ $properties->total() }}
                    {{ $properties->total() === 1
                        ? 'property found'
                        : 'properties found' }}
                </p>

            </div>

            <span class="small muted">
                Showing {{ $properties->firstItem() ?? 0 }}
                -
                {{ $properties->lastItem() ?? 0 }}
                of {{ $properties->total() }}
            </span>

        </div>

        <div class="row g-4">

            @forelse($properties as $property)

                <div class="col-md-6 col-xl-4">

                    <div class="soft-card ge-property-card
                                h-100 overflow-hidden">

                        <a
                            href="{{ route('properties.show', $property) }}"
                            class="text-decoration-none"
                        >

                            <div class="position-relative">

                                @if($property->property_image)

                                    <img
                                        src="{{ asset('storage/' . $property->property_image) }}"
                                        alt="{{ $property->title }}"
                                        class="ge-property-image w-100"
                                        loading="lazy"
                                    >

                                @else

                                    <div
                                        class="ge-property-image d-flex
                                               align-items-center
                                               justify-content-center muted"
                                    >
                                        No Image Available
                                    </div>

                                @endif

                                <span class="badge bg-success
                                             position-absolute
                                             top-0 start-0 m-3">
                                    {{ $property->listing_type === 'rent'
                                        ? 'For Rent'
                                        : 'For Sale' }}
                                </span>

                            </div>

                        </a>

                        <div class="p-3 p-xl-4">

                            <div class="eyebrow mb-2">
                                {{ ucfirst($property->category) }}
                            </div>

                            <h3 class="h6 fw-bold mb-2">

                                <a
                                    href="{{ route('properties.show', $property) }}"
                                    class="text-dark text-decoration-none"
                                >
                                    {{ $property->title }}
                                </a>

                            </h3>

                            <p class="muted small mb-3">
                                {{ $property->location }}
                            </p>

                            <div class="price-head mb-3">
                                LKR {{ number_format($property->price, 2) }}
                            </div>

                            <div class="d-flex justify-content-between
                                        align-items-center gap-2">

                                <span class="muted small">
                                    {{ $property->user->name }}
                                </span>

                                <a
                                    href="{{ route('properties.show', $property) }}"
                                    class="btn btn-outline-earth btn-sm"
                                >
                                    View
                                </a>

                            </div>

                        </div>

                    </div>

                </div>

            @empty

                <div class="col-12">

                    <div class="soft-card p-5 text-center">

                        <h3 class="h5 fw-bold">
                            No Matching Properties
                        </h3>

                        <p class="muted">
                            No advertisements match your current
                            search criteria. Try changing the
                            category or price range.
                        </p>

                        <a
                            href="{{ route('properties.index') }}"
                            class="btn btn-earth"
                        >
                            View All Properties
                        </a>

                    </div>

                </div>

            @endforelse

        </div>

        {{-- Pagination --}}
        @if($properties->hasPages())

            <div class="mt-4 d-flex justify-content-center">
                {{ $properties->links() }}
            </div>

        @endif

    </div>

</div>

@endsection
