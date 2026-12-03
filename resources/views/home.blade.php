@extends('layouts.app')

@section('title', 'Find Your Place. Feel at Home.')

@section('content')

@php
    $heroProperty = $featuredProperties->first(
        fn ($item) => !empty($item->property_image)
    );

    $categories = [
        [
            'name' => 'Lands',
            'value' => 'land',
            'icon' => '◇',
            'description' => 'Discover the perfect place to build.',
            'class' => 'land'
        ],
        [
            'name' => 'Houses',
            'value' => 'house',
            'icon' => '⌂',
            'description' => 'Find a home that fits your life.',
            'class' => 'house'
        ],
        [
            'name' => 'Apartments',
            'value' => 'apartment',
            'icon' => '▥',
            'description' => 'Explore modern city living.',
            'class' => 'apartment'
        ],
        [
            'name' => 'Commercial',
            'value' => 'commercial',
            'icon' => '▤',
            'description' => 'Create space for your business.',
            'class' => 'commercial'
        ],
    ];
@endphp

{{-- PRIME-INSPIRED PROPERTY HERO --}}

<section class="gep-hero mb-5">

    
<div class="ge-hero-media" aria-hidden="true">

    <img
        src="{{ asset('images/home/hero-house.webp') }}"
        alt="Modern residential property featured by GoodEarth"
        class="ge-hero-photo"
        width="1600"
        height="1000"
        loading="eager"
        fetchpriority="high"
        decoding="async"
    >

    <div class="ge-hero-gradient"></div>

</div>


    <div class="gep-hero-content">

        <span class="gep-kicker">
            DISCOVER REAL ESTATE IN SRI LANKA
        </span>

        <h1 class="gep-hero-title">
            Find your place.
            <span>Feel at home.</span>
        </h1>

        <p class="gep-hero-subtitle">
            Discover inspiring homes, beautiful land,
            contemporary apartments and commercial
            spaces across Sri Lanka.
        </p>

        <div class="gep-hero-actions">
            <a
                href="{{ route('properties.index') }}"
                class="btn gep-button-primary"
            >
                Explore Properties &rarr;
            </a>

            @auth
                <a
                    href="{{ route('properties.create') }}"
                    class="btn gep-button-ghost"
                >
                    List Your Property
                </a>
            @else
                <a
                    href="{{ route('register') }}"
                    class="btn gep-button-ghost"
                >
                    Get Started
                </a>
            @endauth
        </div>

    </div>

    <div class="gep-hero-bottom">
        <span>GOOD EARTH · YOUR PROPERTY JOURNEY</span>
        <span>SCROLL TO EXPLORE ↓</span>
    </div>
</section>

{{-- PROPERTY SEARCH PANEL --}}
<section class="gep-search-wrap mb-5">
    <div class="gep-search-panel">

        <div class="gep-search-heading">
            <span class="gep-section-kicker">
                FIND YOUR PROPERTY
            </span>
            <h2>Where would you like to live?</h2>
        </div>

        <form
            method="GET"
            action="{{ route('properties.index') }}"
            class="gep-search-form"
            role="search"
        >
            <div class="gep-field gep-field-location">
                <label for="gepLocation">Location or keyword</label>
                <input
                    id="gepLocation"
                    type="search"
                    name="search"
                    placeholder="e.g. Colombo, Kandy, Kottawa"
                    autocomplete="off"
                >
            </div>

            <div class="gep-field">
                <label for="gepCategory">Property type</label>
                <select id="gepCategory" name="category">
                    <option value="">All properties</option>
                    <option value="land">Lands</option>
                    <option value="house">Houses</option>
                    <option value="apartment">Apartments</option>
                    <option value="commercial">Commercial</option>
                </select>
            </div>

            <div class="gep-field">
                <label for="gepListingType">Looking to</label>
                <select id="gepListingType" name="listing_type">
                    <option value="">Buy or rent</option>
                    <option value="sale">Buy</option>
                    <option value="rent">Rent</option>
                </select>
            </div>

            <button
                type="submit"
                class="gep-search-submit"
            >
                Search Properties &rarr;
            </button>
        </form>

        <div class="gep-popular">
            <span>Popular searches:</span>

            @foreach(['Colombo', 'Gampaha', 'Kandy', 'Kurunegala'] as $city)
                <a
                    href="{{ route('properties.index', ['search' => $city]) }}"
                >
                    {{ $city }}
                </a>
            @endforeach
        </div>

    </div>
</section>

{{-- CATEGORY DISCOVERY --}}

<section class="gep-section mb-5" aria-labelledby="geCategoryHeading">

    <div class="gep-heading-row">

        <div>
            <span class="gep-section-kicker">
                EXPLORE GOOD EARTH
            </span>

            <h2 class="gep-section-title" id="geCategoryHeading">
                Explore properties by type.
            </h2>

            <p class="gep-section-description">
                Whether you're searching for a family home,
                an investment, or a business location,
                discover the possibilities.
            </p>
        </div>

        <a
            href="{{ route('properties.index') }}"
            class="gep-text-link"
        >
            View All Properties &rarr;
        </a>
    </div>

    @php
        $categories = [
            [
                'name' => 'Lands',
                'value' => 'land',
                'class' => 'land',
                'description' => 'Find the perfect place to build.',
                'icon' => '◇'
            ],
            [
                'name' => 'Houses',
                'value' => 'house',
                'class' => 'house',
                'description' => 'Find a home for your future.',
                'icon' => '⌂'
            ],
            [
                'name' => 'Apartments',
                'value' => 'apartment',
                'class' => 'apartment',
                'description' => 'Discover modern urban living.',
                'icon' => '▥'
            ],
            [
                'name' => 'Commercial',
                'value' => 'commercial',
                'class' => 'commercial',
                'description' => 'Spaces to grow your business.',
                'icon' => '▤'
            ],
        ];
    @endphp

    <div class="row g-3">

        @foreach($categories as $category)

            <div class="col-6 col-lg-3">

                <a
                    href="{{ route('properties.index', [
                        'category' => $category['value']
                    ]) }}"
                    class="ge-photo-category
                           ge-photo-category-{{ $category['class'] }}"
                    aria-label="Explore {{ $category['name'] }}"
                >

                    <div class="ge-photo-category-bg"></div>
                    <div class="ge-photo-category-overlay"></div>

                    <div class="ge-photo-category-content">

                        <span
                            class="ge-photo-category-symbol"
                            aria-hidden="true"
                        >
                            {{ $category['icon'] }}
                        </span>

                        <div>
                            <h3>{{ $category['name'] }}</h3>

                            <p>{{ $category['description'] }}</p>

                            <span class="ge-photo-category-link">
                                Explore Category
                                <span aria-hidden="true">&rarr;</span>
                            </span>
                        </div>

                    </div>

                </a>

            </div>

        @endforeach

    </div>
</section>

{{-- FEATURED / RECENT PROPERTY LISTINGS --}}
<section class="gep-section mb-5">

    <div class="gep-heading-row">
        <div>
            <span class="gep-section-kicker">
                HANDPICK YOUR NEXT ADDRESS
            </span>

            <h2 class="gep-section-title">
                Explore the latest listings.
            </h2>

            <p class="gep-section-description">
                Recently published properties from
                GoodEarth members.
            </p>
        </div>

        <a
            href="{{ route('properties.index') }}"
            class="gep-text-link"
        >
            View All Listings &rarr;
        </a>
    </div>

    <div class="gep-filter-links">
        <a
            href="{{ route('properties.index') }}"
            class="is-active"
        >
            All Properties
        </a>

        <a href="{{ route('properties.index', ['category' => 'land']) }}">
            Lands
        </a>

        <a href="{{ route('properties.index', ['category' => 'house']) }}">
            Houses
        </a>

        <a href="{{ route('properties.index', ['category' => 'apartment']) }}">
            Apartments
        </a>
    </div>

    <div class="row g-4">

        @forelse($featuredProperties as $property)
            <div class="col-md-6 col-xl-4">

                <article class="gep-listing-card h-100">

                    <a
                        href="{{ route('properties.show', $property) }}"
                        class="gep-listing-image-link"
                    >
                        @if($property->property_image)
                            <img
                                src="{{ asset('storage/' . $property->property_image) }}"
                                alt="{{ $property->title }}"
                                loading="lazy"
                            >
                        @else
                            <div class="gep-image-placeholder">
                                <span>⌂</span>
                                <small>GoodEarth Property</small>
                            </div>
                        @endif

                        <span class="gep-listing-type">
                            {{ $property->listing_type === 'rent'
                                ? 'FOR RENT'
                                : 'FOR SALE' }}
                        </span>

                        <span class="gep-listing-category">
                            {{ ucfirst($property->category) }}
                        </span>
                    </a>

                    <div class="gep-listing-body">

                        <p class="gep-listing-location">
                            ⌖ {{ $property->location }}
                        </p>

                        <h3>
                            <a href="{{ route('properties.show', $property) }}">
                                {{ $property->title }}
                            </a>
                        </h3>

                        <div class="gep-listing-price">
                            LKR {{ number_format($property->price, 2) }}
                        </div>

                        <div class="gep-listing-footer">
                            <span>
                                Listed by {{ $property->user->name }}
                            </span>

                            <a href="{{ route('properties.show', $property) }}">
                                View Details &rarr;
                            </a>
                        </div>

                    </div>
                </article>

            </div>

        @empty

            <div class="col-12">
                <div class="gep-empty-state">
                    <h3>Be the first to list a property.</h3>

                    <p>
                        Property advertisements published by
                        GoodEarth members will appear here.
                    </p>

                    <a
                        href="{{ auth()->check()
                            ? route('properties.create')
                            : route('register') }}"
                        class="btn btn-earth"
                    >
                        Get Started
                    </a>
                </div>
            </div>

        @endforelse

    </div>

</section>

{{-- EDITORIAL BRAND SECTION --}}
<section class="gep-story mb-5">

    <div class="row g-0 align-items-stretch">

        <div class="col-lg-6">
           
<div class="gep-story-visual ge-about-photo">

    <img
        src="{{ asset('images/home/about-house.webp') }}"
        alt="Contemporary house surrounded by greenery"
        class="ge-about-image"
        loading="lazy"
        width="1000"
        height="1200"
    >

    <div class="ge-about-shade"></div>

    <div class="ge-about-overlay">
        <span class="ge-about-label">
            GOODEARTH
        </span>

        <h3>
            Spaces that inspire.
            <br>
            Places that matter.
        </h3>

        <span class="ge-about-line"></span>
    </div>

</div>

        </div>

        <div class="col-lg-6">
            <div class="gep-story-copy">

                <span class="gep-section-kicker">
                    MORE THAN A PROPERTY LISTING
                </span>

                <h2>
                    Every great future
                    begins with a place.
                </h2>

                <p>
                    GoodEarth brings property seekers and
                    owners together through a simple platform
                    for discovering, publishing and managing
                    real estate advertisements.
                </p>

                <div class="gep-story-features">
                    <div>
                        <strong>Discover</strong>
                        <span>Explore properties by location and type.</span>
                    </div>

                    <div>
                        <strong>Connect</strong>
                        <span>Reach property owners directly.</span>
                    </div>

                    <div>
                        <strong>Manage</strong>
                        <span>Publish listings and manage your gallery.</span>
                    </div>
                </div>

                <a
                    href="{{ route('properties.index') }}"
                    class="btn gep-button-primary mt-4"
                >
                    Discover Properties &rarr;
                </a>

            </div>
        </div>

    </div>

</section>

{{-- PROPERTY OWNER CALL TO ACTION --}}
<section class="gep-cta mb-4">

    <div>
        <span class="gep-section-kicker">
            FOR PROPERTY OWNERS
        </span>

        <h2>Have a property to share?</h2>

        <p>
            Create a listing, upload your photos,
            choose the perfect cover image and
            reach people searching for property.
        </p>
    </div>

    <a
        href="{{ auth()->check()
            ? route('properties.create')
            : route('register') }}"
        class="btn gep-button-primary"
    >
        List Your Property &rarr;
    </a>

</section>

@endsection
