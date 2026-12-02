@props(['title' => null, 'bodyClass' => ''])

<div class="card">
    @if ($title || isset($actions))
        <div class="card-header d-flex justify-content-between align-items-center">
            @if ($title)
                <h2 class="h5 card-title mb-0">{{ $title }}</h2>
            @endif
            @isset($actions)
                <div>{{ $actions }}</div>
            @endisset
        </div>
    @endif
    <div class="card-body {{ $bodyClass }}">
        {{ $slot }}
    </div>
</div>