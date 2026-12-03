
@extends('layouts.app')

@section('title', $property->title)

@section('content')

@include('properties.partials.detail-overview')


@php
    $galleryImages = $property->images
        ->sortBy('sort_order')
        ->values();

    $primaryPath = $property->property_image;

    $mapLocation = (
        $property->latitude !== null &&
        $property->longitude !== null
    )
        ? $property->latitude . ',' . $property->longitude
        : $property->location . ', Sri Lanka';

    $isOwner = auth()->check()
        && auth()->id() === $property->user_id;

    $isWishlisted = auth()->check()
        ? auth()->user()->favoriteProperties()
            ->where('properties.id', $property->id)
            ->exists()
        : false;
@endphp

{{-- Breadcrumb and Page Header --}}
<div class="mb-4">

    <a class="small text-earth text-decoration-none"
       href="{{ route('properties.index') }}">
        &larr; Back to properties
    </a>

    <div class="eyebrow mt-3">
        {{ ucfirst($property->category) }}
        &middot;
        {{ $property->listing_type === 'rent' ? 'For Rent' : 'For Sale' }}
    </div>

    <h1 class="page-title mt-2">
        {{ $property->title }}
    </h1>

    <div class="muted">
        &#8962; {{ $property->location }}
    </div>

</div>

<div class="row g-4">

    {{-- Main Property Content --}}
    <div class="col-lg-8">

        <div class="soft-card overflow-hidden mb-4">

            {{-- Main Primary Image --}}
            @if($primaryPath)

                <button
                    type="button"
                    class="p-0 border-0 bg-transparent w-100 position-relative"
                    data-bs-toggle="modal"
                    data-bs-target="#propertyGalleryModal"
                    data-gallery-index="{{ max(0, $galleryImages->search(fn ($image) => $image->image_path === $primaryPath)) }}"
                    aria-label="Open property photo gallery"
                >

                    <img
                        class="property-hero-image w-100"
                        src="{{ asset('storage/' . $primaryPath) }}"
                        alt="{{ $property->title }}"
                        style="object-fit:cover;max-height:480px;"
                    >

                    <span
                        class="badge bg-dark bg-opacity-75
                               position-absolute bottom-0 end-0 m-3 p-2"
                    >
                        View Photo Gallery
                    </span>

                </button>

            @else

                <div class="property-hero-image d-flex
                            align-items-center justify-content-center muted">
                    No image available
                </div>

            @endif

            <div class="p-4 p-md-5">

                {{-- Price and Publishing Details --}}
                <div class="d-flex align-items-start
                            justify-content-between flex-wrap gap-3">

                    <div>

                        <div class="eyebrow mb-2">
                            Property Price
                        </div>

                        <div class="price-head">
                            LKR {{ number_format($property->price, 2) }}
                        </div>

                        <p class="muted small mt-2 mb-0">
                            Listed
                            {{ $property->listing_date->format('d M Y') }}
                            by {{ $property->user->name }}
                        </p>

                    </div>

                    <div class="d-flex gap-2 flex-wrap">

                        <span class="badge bg-success px-3 py-2">
                            {{ ucfirst($property->category) }}
                        </span>

                        <span class="badge bg-secondary px-3 py-2">
                            {{ $property->listing_type === 'rent'
                                ? 'For Rent'
                                : 'For Sale' }}
                        </span>

                    </div>

                </div>

                <hr class="my-4">

                {{-- Property Description --}}
                <section>

                    <div class="eyebrow mb-2">
                        Property Overview
                    </div>

                    <h2 class="h4 fw-bold mb-3">
                        About This Property
                    </h2>

                    <p class="description">
                        {{ $property->description }}
                    </p>

                </section>

                {{-- Interactive Photo Gallery --}}
                @if($galleryImages->isNotEmpty())

                    <section class="mt-5">

                        <div class="d-flex justify-content-between
                                    align-items-center flex-wrap gap-2 mb-3">

                            <div>
                                <div class="eyebrow mb-2">
                                    Property Media
                                </div>

                                <h2 class="h4 fw-bold mb-0">
                                    Photo Gallery
                                </h2>
                            </div>

                            <span class="badge bg-success px-3 py-2">
                                {{ $galleryImages->count() }} Photos
                            </span>

                        </div>

                        <p class="muted small">
                            Select any photograph to view it in a
                            larger gallery. Use the arrows to browse.
                        </p>

                        <div class="row g-3">

                            @foreach($galleryImages as $image)

                                <div class="col-6 col-md-4">

                                    <button
                                        type="button"
                                        class="border-0 p-0 bg-transparent
                                               w-100 text-start position-relative"
                                        data-bs-toggle="modal"
                                        data-bs-target="#propertyGalleryModal"
                                        data-gallery-index="{{ $loop->index }}"
                                        aria-label="View property photo {{ $loop->iteration }}"
                                    >

                                        <img
                                            src="{{ asset('storage/' . $image->image_path) }}"
                                            alt="Photo {{ $loop->iteration }} of {{ $property->title }}"
                                            class="gallery-thumb w-100 rounded-3"
                                            style="height:175px;object-fit:cover;"
                                            loading="lazy"
                                        >

                                        @if($image->image_path === $primaryPath)

                                            <span
                                                class="badge bg-success
                                                       position-absolute
                                                       top-0 start-0 m-2"
                                            >
                                                ★ Primary
                                            </span>

                                        @endif

                                    </button>

                                </div>

                            @endforeach

                        </div>

                    </section>

                @endif

                {{-- Location --}}
                <section class="mt-5">

                    <div class="eyebrow mb-2">
                        Find This Property
                    </div>

                    <h2 class="h4 fw-bold mb-3">
                        Property Location
                    </h2>

                    <p class="muted">
                        {{ $property->location }}
                    </p>

                    <a
                        class="btn btn-outline-earth"
                        target="_blank"
                        rel="noopener noreferrer"
                        href="https://www.google.com/maps/search/?api=1&amp;query={{ urlencode($mapLocation) }}"
                    >
                        Open in Google Maps &nearr;
                    </a>

                </section>

                {{-- Owner Controls --}}
                @if($isOwner)

                    <hr class="my-4">

                    <div class="d-flex gap-2 flex-wrap">

                        <a
                            href="{{ route('properties.edit', $property) }}"
                            class="btn btn-earth"
                        >
                            Edit My Listing
                        </a>

                        <a
                            href="{{ route('properties.mine') }}"
                            class="btn btn-outline-earth"
                        >
                            My Listings
                        </a>

                    </div>

                @endif

            </div>
        </div>
    </div>

    {{-- Sidebar --}}
    <div class="col-lg-4">

        <aside class="soft-card p-4"
               style="position:sticky;top:20px;">

            <div class="eyebrow mb-2">
                Make an Enquiry
            </div>

            <h2 class="h4 fw-bold mb-3">
                Contact Property Owner
            </h2>

            <p class="muted mb-2">
                Listed by
                <strong>{{ $property->user->name }}</strong>
            </p>

            <p class="muted mb-4">
                {{ $property->location }}
            </p>

            {{-- Contact Button --}}
            <a
                class="btn btn-earth w-100 mb-3"
                href="tel:{{ preg_replace('/[^0-9+]/', '', $property->contact_number) }}"
            >
                Call {{ $property->contact_number }}
            </a>

            {{-- Wishlist --}}
            @auth

                @if($isWishlisted)

                    <form
                        method="POST"
                        action="{{ route('wishlist.destroy', $property) }}"
                    >
                        @csrf
                        @method('DELETE')

                        <button
                            type="submit"
                            class="btn btn-outline-danger w-100"
                        >
                            ♥ Remove from Wishlist
                        </button>
                    </form>

                @else

                    <form
                        method="POST"
                        action="{{ route('wishlist.store', $property) }}"
                    >
                        @csrf

                        <button
                            type="submit"
                            class="btn btn-outline-earth w-100"
                        >
                            ♡ Save to Wishlist
                        </button>
                    </form>

                @endif

            @endauth

            <hr class="my-4">

            <p class="small muted mb-0">
                GoodEarth connects property buyers, renters,
                and sellers. Always verify property details,
                ownership, and documents independently before
                making payments.
            </p>

        </aside>

    </div>

</div>

{{-- Gallery Modal --}}
@if($galleryImages->isNotEmpty())

<div
    class="modal fade"
    id="propertyGalleryModal"
    tabindex="-1"
    aria-labelledby="propertyGalleryModalTitle"
    aria-hidden="true"
>

    <div class="modal-dialog modal-xl modal-dialog-centered">

        <div class="modal-content bg-dark text-white">

            {{-- Modal Header --}}
            <div class="modal-header border-secondary">

                <div>
                    <h2
                        class="modal-title h5"
                        id="propertyGalleryModalTitle"
                    >
                        {{ $property->title }}
                    </h2>

                    <div
                        id="galleryCounter"
                        class="small text-white-50 mt-1"
                        aria-live="polite"
                    >
                        Photo 1 of {{ $galleryImages->count() }}
                    </div>
                </div>

                <button
                    type="button"
                    class="btn-close btn-close-white"
                    data-bs-dismiss="modal"
                    aria-label="Close gallery"
                ></button>

            </div>

            {{-- Main Gallery Image --}}
            <div class="modal-body">

                <div class="d-flex align-items-center
                            justify-content-between gap-2">

                    <button
                        type="button"
                        id="galleryPrevious"
                        class="btn btn-outline-light"
                        aria-label="Previous photo"
                    >
                        &#10094;
                    </button>

                    <div class="flex-grow-1 text-center">

                        <img
                            id="galleryPreviewImage"
                            src=""
                            alt="Enlarged property photograph"
                            class="img-fluid rounded"
                            style="max-height:72vh;
                                   object-fit:contain;"
                        >

                    </div>

                    <button
                        type="button"
                        id="galleryNext"
                        class="btn btn-outline-light"
                        aria-label="Next photo"
                    >
                        &#10095;
                    </button>

                </div>

            </div>

            <div class="modal-footer border-secondary">

                <span class="small text-white-50 me-auto">
                    Use the arrow keys to browse photographs.
                </span>

                <button
                    type="button"
                    class="btn btn-outline-light"
                    data-bs-dismiss="modal"
                >
                    Close Gallery
                </button>

            </div>

        </div>

    </div>

</div>

@endif

@endsection

@if($galleryImages->isNotEmpty())

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const galleryImages = @json(
        $galleryImages->map(fn ($image) => [
            'url' => asset('storage/' . $image->image_path),
            'alt' => 'Photo of ' . $property->title,
        ])->values()
    );

    const modal = document.getElementById('propertyGalleryModal');
    const preview = document.getElementById('galleryPreviewImage');
    const counter = document.getElementById('galleryCounter');
    const previous = document.getElementById('galleryPrevious');
    const next = document.getElementById('galleryNext');

    if (!modal || !galleryImages.length) return;

    let currentIndex = 0;

    function showImage(index) {
        currentIndex =
            (index + galleryImages.length) % galleryImages.length;

        const image = galleryImages[currentIndex];

        preview.src = image.url;
        preview.alt = image.alt;

        counter.textContent =
            'Photo ' + (currentIndex + 1) +
            ' of ' + galleryImages.length;

        previous.disabled = galleryImages.length <= 1;
        next.disabled = galleryImages.length <= 1;
    }

    modal.addEventListener('show.bs.modal', function (event) {
        const trigger = event.relatedTarget;

        const index = trigger
            ? Number(trigger.getAttribute('data-gallery-index') || 0)
            : 0;

        showImage(index);
    });

    previous.addEventListener('click', function () {
        showImage(currentIndex - 1);
    });

    next.addEventListener('click', function () {
        showImage(currentIndex + 1);
    });

    function handleGalleryKeys(event) {
        if (!modal.classList.contains('show')) return;

        if (event.key === 'ArrowLeft') {
            showImage(currentIndex - 1);
        }

        if (event.key === 'ArrowRight') {
            showImage(currentIndex + 1);
        }
    }

    modal.addEventListener('shown.bs.modal', function () {
        document.addEventListener('keydown', handleGalleryKeys);
    });

    modal.addEventListener('hidden.bs.modal', function () {
        document.removeEventListener('keydown', handleGalleryKeys);
        preview.removeAttribute('src');
    });

});
</script>
@endpush

@endif

@include('properties.partials.detail-contact')
