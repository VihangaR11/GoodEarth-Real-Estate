@php
    $geListingType = strtolower(
        (string) ($property->listing_type ?? 'sale')
    );

    $geCategory = ucfirst(
        (string) ($property->category ?? 'Property')
    );

    $geLocation = $property->location ?: 'Location not specified';
@endphp

<section class="ge-detail-overview">

    <nav aria-label="Breadcrumb"
         class="ge-detail-breadcrumb">
        <a href="{{ route('home') }}">Home</a>
        <span aria-hidden="true">/</span>

        <a href="{{ route('properties.index') }}">
            Explore Properties
        </a>
        <span aria-hidden="true">/</span>

        <span aria-current="page">
            Property Details
        </span>
    </nav>

    <div class="ge-detail-heading">

        <div class="ge-detail-heading-main">

            <div class="ge-detail-labels">
                <span class="ge-detail-listing-badge">
                    {{ $geListingType === 'rent'
                        ? 'For Rent'
                        : 'For Sale' }}
                </span>

                <span class="ge-detail-category-badge">
                    {{ $geCategory }}
                </span>
            </div>

            <h1>{{ $property->title }}</h1>

            <p class="ge-detail-location">
                <span aria-hidden="true">⌖</span>
                {{ $geLocation }}
            </p>

        </div>

        <div class="ge-detail-price-area">
            <span class="ge-detail-price-label">
                {{ $geListingType === 'rent'
                    ? 'RENTAL PRICE'
                    : 'ASKING PRICE' }}
            </span>

            <div class="ge-detail-price">
                <small>LKR</small>
                {{ number_format((float) $property->price, 0) }}
            </div>
        </div>

    </div>

</section>
