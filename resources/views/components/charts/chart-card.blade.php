@props(['title' => 'Chart', 'canvas' => 'chart-' . uniqid(), 'height' => '300px', 'actions' => null])

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h2 class="h5 card-title mb-0">{{ $title }}</h2>
        @if ($actions)
            <div>{{ $actions }}</div>
        @endif
    </div>
    <div class="card-body">
        <div style="min-height: {{ $height }};">
            <canvas id="{{ $canvas }}" style="height: {{ $height }};"></canvas>
        </div>
    </div>
</div>