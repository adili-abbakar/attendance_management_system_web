@props([
    'label' => 'Metric',
    'value' => '0',
    'icon' => 'bi-graph-up',
    'color' => 'primary',
    'trend' => null,
    'trendDown' => false,
])

<div class="col-sm-6 col-xl-3">
    <div class="card stats-card">
        <div class="card-body">
            <div class="d-flex align-items-center">
                <div class="flex-shrink-0">
                    <div class="stats-icon bg-{{ $color }} bg-opacity-10 text-{{ $color }}">
                        <i class="bi {{ $icon }}"></i>
                    </div>
                </div>
                <div class="flex-grow-1 ms-3">
                    <p class="h6 mb-0 text-muted">{{ $label }}</p>
                    <div class="h3 mb-0" data-stat-value>{{ $value }}</div>
                    @if ($trend)
                        <small class="text-{{ $trendDown ? 'danger' : 'success' }}-emphasis">
                            <i class="bi {{ $trendDown ? 'bi-arrow-down' : 'bi-arrow-up' }}"></i> {{ $trend }}
                        </small>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>