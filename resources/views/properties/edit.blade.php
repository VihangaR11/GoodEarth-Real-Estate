
@extends('layouts.app')

@section('title', 'Edit Property')

@section('content')
<div class="row justify-content-center">
    <div class="col-xl-9">

        {{-- Page Header --}}
        <div class="mb-4">
            <div class="eyebrow">My Listings</div>

            <h1 class="page-title mt-2">Edit Property</h1>

            <p class="muted">
                Update your property information, upload new photos,
                and manage your property gallery.
            </p>
        </div>

        <div class="soft-card p-4 p-md-5">

            {{-- Success Message --}}
            @if(session('success'))
                <div class="alert alert-success" role="alert">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Validation Errors --}}
            @if($errors->any())
                <div class="alert alert-danger" role="alert">
                    <strong>Please correct these errors:</strong>

                    <ul class="mb-0 mt-2">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Property Information --}}
            <div class="mb-4">
                <div class="eyebrow">Listing Details</div>

                <h2 class="h5 fw-bold mt-2">
                    Property Information
                </h2>

                <p class="muted small">
                    Edit the property details or add more photographs
                    using the image upload field.
                </p>
            </div>

            {{-- Main Property Edit Form --}}
            <form
                action="{{ route('properties.update', $property) }}"
                method="POST"
                enctype="multipart/form-data"
            >
                @csrf
                @method('PUT')

                @include('properties._form')

                <div class="d-flex gap-2 flex-wrap mt-4">
                    <button
                        type="submit"
                        class="btn btn-earth btn-lg"
                    >
                        Save Changes
                    </button>

                    <a
                        href="{{ route('properties.show', $property) }}"
                        class="btn btn-outline-secondary btn-lg"
                    >
                        Cancel
                    </a>
                </div>
            </form>

            {{-- Gallery forms must remain outside the main form. --}}

            <hr class="my-5">

            {{-- Gallery Management Header --}}
            <div class="d-flex justify-content-between
                        align-items-start flex-wrap gap-3 mb-4">

                <div>
                    <div class="eyebrow">Property Media</div>

                    <h2 class="h4 fw-bold mt-2 mb-1">
                        Manage Photo Gallery
                    </h2>

                    <p class="muted small mb-0">
                        Choose your property's cover image,
                        add new photographs, or remove unwanted photos.
                    </p>
                </div>

                <span class="badge bg-success px-3 py-2">
                    {{ $property->images->count() }} / 6 Photos
                </span>
            </div>

            @if($property->images->isNotEmpty())

                <div class="row g-3">

                    @foreach($property->images as $image)

                        @php
                            $isPrimary =
                                $property->property_image === $image->image_path;
                        @endphp

                        <div class="col-12 col-sm-6 col-md-4">

                            <div class="card border-0 shadow-sm
                                        rounded-3 overflow-hidden h-100">

                                {{-- Gallery Image --}}
                                <div class="position-relative">

                                    <img
                                        class="gallery-thumb w-100"
                                        src="{{ asset('storage/' . $image->image_path) }}"
                                        alt="Property photo {{ $loop->iteration }}"
                                        style="height:190px;object-fit:cover;"
                                        loading="lazy"
                                    >

                                    {{-- Primary Photo Badge --}}
                                    @if($isPrimary)
                                        <span
                                            class="badge bg-success
                                                   position-absolute
                                                   top-0 start-0 m-2"
                                        >
                                            ★ Primary Photo
                                        </span>
                                    @endif

                                </div>

                                <div class="card-body p-3 d-flex flex-column">

                                    <p class="small muted mb-3">
                                        Photo {{ $loop->iteration }}
                                        of {{ $property->images->count() }}
                                    </p>

                                    {{-- Set Primary Photo --}}
                                    @if($isPrimary)

                                        <div
                                            class="btn btn-success btn-sm
                                                   w-100 mb-2 disabled"
                                            aria-label="Currently selected primary photo"
                                        >
                                            ★ Current Primary Photo
                                        </div>

                                    @else

                                        <form
                                            action="{{ route('properties.images.primary', [$property, $image]) }}"
                                            method="POST"
                                            class="mb-2"
                                        >
                                            @csrf
                                            @method('PATCH')

                                            <button
                                                type="submit"
                                                class="btn btn-outline-success
                                                       btn-sm w-100"
                                            >
                                                ★ Set as Primary
                                            </button>
                                        </form>

                                    @endif

                                    {{-- Remove Photo --}}
                                    <form
                                        method="POST"
                                        action="{{ route('properties.images.destroy', [$property, $image]) }}"
                                        class="mt-auto"
                                        onsubmit="return confirm('Are you sure you want to permanently remove this photograph?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="btn btn-outline-danger
                                                   btn-sm w-100"
                                            @disabled($property->images->count() <= 1)
                                        >
                                            Remove Photo
                                        </button>
                                    </form>

                                </div>
                            </div>
                        </div>

                    @endforeach

                </div>

                {{-- Last Photo Protection --}}
                @if($property->images->count() <= 1)

                    <div class="alert alert-info mt-4 mb-0">
                        This is your property's last photograph.
                        Upload another photograph using the form
                        above before removing this one.
                    </div>

                @endif

            @else

                {{-- Empty Photo Gallery --}}
                <div class="text-center py-5 bg-light rounded-3">
                    <h5 class="fw-bold">
                        No Property Photos Available
                    </h5>

                    <p class="muted mb-0">
                        Upload photographs using the property
                        form above.
                    </p>
                </div>

            @endif

            {{-- Gallery Instructions --}}
            <div class="mt-4 p-3 bg-light rounded-3">

                <h6 class="fw-bold mb-2">
                    Photo Gallery Guidelines
                </h6>

                <ul class="small muted mb-0">
                    <li>
                        Upload JPG, JPEG, PNG or WebP images.
                    </li>

                    <li>
                        Maximum file size: 4 MB per photograph.
                    </li>

                    <li>
                        Maximum 6 photographs per property.
                    </li>

                    <li>
                        Click <strong>Set as Primary</strong> to choose
                        the photograph displayed on property cards.
                    </li>

                    <li>
                        The selected primary photograph also appears
                        as the main image on the property details page.
                    </li>

                    <li>
                        Removing a photograph permanently deletes it.
                    </li>

                    <li>
                        If the primary photograph is deleted,
                        another remaining photograph becomes primary.
                    </li>
                </ul>

            </div>

        </div>
    </div>
</div>
@endsection
