@extends('layouts.app')

@section('title', 'My Wishlist')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="fw-bold">My Wishlist</h1>
        <p class="text-muted">
            Properties you have saved on GoodEarth.
        </p>
    </div>

    <a href="{{ route('properties.index') }}"
       class="btn btn-outline-success">
        Explore Properties
    </a>
</div>

<div class="row g-4">
    @forelse($properties as $property)
        <div class="col-md-6 col-lg-4">
            <div class="card auth-card h-100 overflow-hidden">

                @if($property->property_image)
                    <img
                        src="{{ asset('storage/'.$property->property_image) }}"
                        class="card-img-top"
                        style="height:220px;object-fit:cover;"
                        alt="{{ $property->title }}">
                @endif

                <div class="card-body d-flex flex-column">
                    <span class="badge bg-success align-self-start mb-2">
                        {{ ucfirst($property->category) }}
                    </span>

                    <h5 class="fw-bold">{{ $property->title }}</h5>

                    <p class="text-muted">
                        {{ $property->location }}
                    </p>

                    <h5 class="text-success">
                        LKR {{ number_format($property->price, 2) }}
                    </h5>

                    <p class="small text-muted">
                        Listed by {{ $property->user->name }}
                    </p>

                    <div class="mt-auto d-grid gap-2">
                        <a href="{{ route('properties.show', $property) }}"
                           class="btn btn-earth">
                            View Property
                        </a>

                        <form method="POST"
                              action="{{ route('wishlist.destroy', $property) }}">
                            @csrf
                            @method('DELETE')

                            <button class="btn btn-outline-danger w-100">
                                Remove from Wishlist
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card auth-card p-5 text-center">
                <h3>No saved properties yet</h3>

                <p class="text-muted">
                    Explore GoodEarth and save properties
                    you are interested in.
                </p>

                <a href="{{ route('properties.index') }}"
                   class="btn btn-earth mx-auto">
                    Browse Properties
                </a>
            </div>
        </div>
    @endforelse
</div>

<div class="mt-4">
    {{ $properties->links() }}
</div>
@endsection
