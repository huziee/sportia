@php
    $slotId = $slotId ?? 'replace-with-google-ad-slot';
    $headline = $headline ?? 'Google Ads Placeholder';
    $copy = $copy ?? 'This section is intentionally easy to swap with a real Google Ads unit later.';
@endphp

<section class="ads-placeholder mt-4" id="googleAdsPlaceholder-{{ Illuminate\Support\Str::slug($slotId, '-') }}">
    <div class="d-flex flex-wrap justify-content-between gap-3 align-items-start">
        <div>
            <div class="section-kicker mb-2"><i class="bi bi-badge-ad-fill"></i> Ad Zone</div>
            <h5 class="mb-2 font-display">{{ $headline }}</h5>
            <p class="mb-0 text-secondary">{{ $copy }}</p>
        </div>
        <div class="small text-secondary">Slot: <span data-ad-slot>{{ $slotId }}</span></div>
    </div>
    <script>
        window.googleAdsMock = window.googleAdsMock || [];
        window.googleAdsMock.push({
            slot: '{{ $slotId }}',
            format: 'auto'
        });
    </script>
</section>
