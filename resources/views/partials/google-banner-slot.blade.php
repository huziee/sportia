@php
    $slotId = $slotId ?? 'google-banner-slot';
    $title = $title ?? 'Google Banner Space';
    $copy = $copy ?? 'Reserved space for a responsive Google banner unit.';
@endphp

<div class="game-banner-space fade-up">
    @include('partials.google-ads-placeholder', [
        'slotId' => $slotId,
        'headline' => $title,
        'copy' => $copy,
    ])
</div>
