@if (session('status'))
    <div class="alert glass-alert status-pill status-win mb-4">{{ session('status') }}</div>
@endif

@if (session('warning'))
    <div class="alert glass-alert status-pill status-draw mb-4">{{ session('warning') }}</div>
@endif

@if ($errors->any())
    <div class="alert glass-alert status-pill status-loss mb-4">
        <ul class="mb-0 ps-3">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
