@php
    $size = $size ?? 44;
    $name = trim($user->name ?? 'Player');
    $initial = strtoupper(substr($name, 0, 1));
    $src = $user->profile_image ? asset('storage/' . $user->profile_image) : null;
    $showName = $showName ?? false;
    $subtitle = $subtitle ?? null;
    $nameClass = $nameClass ?? 'fw-semibold';
    $wrapperClass = $wrapperClass ?? '';
@endphp

<div class="avatar-stack {{ $wrapperClass }}">
    @if ($src)
        <img src="{{ $src }}" alt="{{ $name }} avatar" class="player-avatar"
            style="width:{{ $size }}px;height:{{ $size }}px;">
    @else
        <span class="player-avatar player-avatar-fallback"
            style="width:{{ $size }}px;height:{{ $size }}px;">
            {{ $initial }}
        </span>
    @endif

    @if ($showName)
        <div>
            <div class="{{ $nameClass }}">{{ $name }}</div>
            @if ($subtitle)
                <div class="small text-secondary">{{ $subtitle }}</div>
            @endif
        </div>
    @endif
</div>
