@php
    $geOwnerName = $property->user?->name
        ?? 'GoodEarth Property Owner';

    $gePhone = (string) ($property->contact_number ?? '');

    // Keep only digits for telephone and WhatsApp links.
    $geDigits = preg_replace('/\D+/', '', $gePhone);

    // Normalize common Sri Lankan mobile numbers.
    $geWhatsApp = $geDigits;

    if (strlen($geDigits) === 10
        && str_starts_with($geDigits, '0')) {

        $geWhatsApp = '94' . substr($geDigits, 1);

    } elseif (strlen($geDigits) === 9
        && str_starts_with($geDigits, '7')) {

        $geWhatsApp = '94' . $geDigits;
    }

    $geIsSriLankanMobile = preg_match(
        '/^947\d{8}$/',
        $geWhatsApp
    ) === 1;

    $geMapUrl = 'https://www.google.com/maps/search/?api=1&query='
        . rawurlencode((string) $property->location);
@endphp

<section class="ge-detail-contact-section">

    <div class="ge-detail-contact-card">

        <div class="ge-detail-contact-intro">
            <span class="ge-detail-section-kicker">
                INTERESTED IN THIS PROPERTY?
            </span>

            <h2>Make your next move.</h2>

            <p>
                Contact the property owner directly
                to learn more about this listing.
            </p>
        </div>

        <div class="ge-detail-owner">

            <div class="ge-detail-owner-avatar"
                 aria-hidden="true">
                {{ strtoupper(
                    mb_substr($geOwnerName, 0, 1)
                ) }}
            </div>

            <div>
                <span>Listed by</span>
                <strong>{{ $geOwnerName }}</strong>
            </div>

        </div>

        <div class="ge-detail-contact-actions">

            @if ($geDigits !== '')
                <a href="tel:{{ str_starts_with(trim($gePhone), '+') ? '+' : '' }}{{ $geDigits }}"
                   class="btn ge-detail-call-btn">
                    <span aria-hidden="true">☎</span>
                    Call Owner
                </a>
            @endif

            @if ($geIsSriLankanMobile)
                <a
                    href="https://wa.me/{{ $geWhatsApp }}?text={{ rawurlencode('Hello, I am interested in your property listed on GoodEarth: ' . $property->title) }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="btn ge-detail-whatsapp-btn">
                    WhatsApp
                </a>
            @endif

            @if (!empty($property->location))
                <a href="{{ $geMapUrl }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="btn ge-detail-map-btn">
                    View Location
                </a>
            @endif

        </div>

        <p class="ge-detail-contact-note">
            GoodEarth connects property owners with
            interested visitors. Please verify property
            details independently before making payments.
        </p>

    </div>

    <div class="ge-detail-quick-facts">

        <div class="ge-detail-quick-fact">
            <span>PROPERTY TYPE</span>
            <strong>
                {{ ucfirst($property->category ?? 'Property') }}
            </strong>
        </div>

        <div class="ge-detail-quick-fact">
            <span>LISTING TYPE</span>
            <strong>
                {{ ($property->listing_type ?? 'sale') === 'rent'
                    ? 'For Rent'
                    : 'For Sale' }}
            </strong>
        </div>

        <div class="ge-detail-quick-fact">
            <span>LISTED ON</span>
            <strong>
                {{ $property->listing_date
                    ? \Illuminate\Support\Carbon::parse(
                        $property->listing_date
                      )->format('d M Y')
                    : $property->created_at?->format('d M Y')
                      ?? 'Not available' }}
            </strong>
        </div>

    </div>

</section>
