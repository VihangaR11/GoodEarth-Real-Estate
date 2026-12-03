
@extends('layouts.app')

@section('title', 'My Dashboard')

@section('content')


    @include('dashboard-partials.overview')


{{-- Dashboard Header --}}
<div class="d-flex justify-content-between
            align-items-center flex-wrap gap-3 mb-4">

    <div>
        <div class="eyebrow">My GoodEarth Workspace</div>

        <h1 class="page-title mt-2">
            Welcome back, {{ Auth::user()->name }}!
        </h1>

        <p class="muted mb-0">
            Manage your property advertisements,
            discover opportunities, and track saved properties.
        </p>
    </div>

    <a href="{{ route('properties.create') }}"
       class="btn btn-earth btn-lg">
        + Add Property
    </a>

</div>

{{-- Dashboard Statistics --}}
<div class="row g-3 mb-4">

    <div class="col-md-4">
        <div class="soft-card p-4 h-100">

            <div class="eyebrow mb-2">
                My Advertisements
            </div>

            <div class="display-5 fw-bold text-earth">
                {{ number_format($propertyCount) }}
            </div>

            <p class="muted small mb-3">
                Properties published by you
            </p>

            <a class="text-earth text-decoration-none fw-semibold"
               href="{{ route('properties.mine') }}">
                Manage Listings &rarr;
            </a>

        </div>
    </div>

    <div class="col-md-4">
        <div class="soft-card p-4 h-100">

            <div class="eyebrow mb-2">
                Saved Properties
            </div>

            <div class="display-5 fw-bold text-earth">
                {{ number_format($wishlistCount) }}
            </div>

            <p class="muted small mb-3">
                Properties in your wishlist
            </p>

            <a class="text-earth text-decoration-none fw-semibold"
               href="{{ route('wishlist.index') }}">
                View Wishlist &rarr;
            </a>

        </div>
    </div>

    <div class="col-md-4">
        <div class="soft-card p-4 h-100">

            <div class="eyebrow mb-2">
                Property Photographs
            </div>

            <div class="display-5 fw-bold text-earth">
                {{ number_format($imageCount) }}
            </div>

            <p class="muted small mb-3">
                Photos uploaded for your properties
            </p>

            <a class="text-earth text-decoration-none fw-semibold"
               href="{{ route('properties.mine') }}">
                Manage Photos &rarr;
            </a>

        </div>
    </div>

</div>

{{-- Quick Actions --}}
<div class="soft-card p-4 mb-4">

    <div class="eyebrow mb-2">
        Quick Actions
    </div>

    <h2 class="h4 fw-bold mb-3">
        What would you like to do?
    </h2>

    <div class="d-flex gap-2 flex-wrap">

        <a href="{{ route('properties.create') }}"
           class="btn btn-earth">
            + Publish a Property
        </a>

        <a href="{{ route('properties.index') }}"
           class="btn btn-outline-earth">
            Explore Properties
        </a>

        <a href="{{ route('properties.mine') }}"
           class="btn btn-outline-earth">
            My Listings
        </a>

        <a href="{{ route('wishlist.index') }}"
           class="btn btn-outline-earth">
            My Wishlist
        </a>

    </div>

</div>

{{-- Recent Listings --}}
<div class="soft-card p-4 p-md-5">

    <div class="d-flex justify-content-between
                align-items-center flex-wrap gap-2 mb-4">

        <div>
            <div class="eyebrow mb-2">
                My Property Portfolio
            </div>

            <h2 class="h4 fw-bold mb-0">
                Recent Listings
            </h2>
        </div>

        <a href="{{ route('properties.mine') }}"
           class="btn btn-outline-earth btn-sm">
            View All
        </a>

    </div>

    @forelse($recentProperties as $property)

        <div class="row g-3 align-items-center
                    border-bottom py-3">

            <div class="col-sm-3 col-lg-2">

                @if($property->property_image)

                    <img
                        src="{{ asset('storage/' . $property->property_image) }}"
                        alt="{{ $property->title }}"
                        class="w-100 rounded-3"
                        style="height:105px;object-fit:cover;"
                        loading="lazy"
                    >

                @else

                    <div class="bg-light rounded-3
                                d-flex align-items-center
                                justify-content-center muted"
                         style="height:105px;">
                        No Image
                    </div>

                @endif

            </div>

            <div class="col-sm-6 col-lg-7">

                <span class="badge bg-success mb-2">
                    {{ ucfirst($property->category) }}
                </span>

                <h3 class="h6 fw-bold mb-1">
                    {{ $property->title }}
                </h3>

                <p class="muted small mb-1">
                    {{ $property->location }}
                </p>

                <p class="fw-bold text-earth mb-0">
                    LKR {{ number_format($property->price, 2) }}
                </p>

            </div>

            <div class="col-sm-3 col-lg-3">

                <div class="d-grid gap-2">

                    <a href="{{ route('properties.show', $property) }}"
                       class="btn btn-earth btn-sm">
                        View
                    </a>

                    <a href="{{ route('properties.edit', $property) }}"
                       class="btn btn-outline-earth btn-sm">
                        Edit
                    </a>

                </div>

            </div>

        </div>

    @empty

        <div class="text-center py-5">

            <h3 class="h5 fw-bold">
                No Property Listings Yet
            </h3>

            <p class="muted">
                You haven't published any advertisements.
                Start by listing your first property.
            </p>

            <a href="{{ route('properties.create') }}"
               class="btn btn-earth">
                Publish Your First Property
            </a>

        </div>

    @endforelse

</div>

@endsection
