@props(['icon' => 'bi-inbox', 'title' => 'No records found', 'message' => 'Try adjusting your search or filters.'])

<div class="text-center py-5">
    <div class="mb-3">
        <i class="bi {{ $icon }} text-muted" style="font-size: 2.5rem;"></i>
    </div>
    <h5 class="mb-1">{{ $title }}</h5>
    <p class="text-muted mb-0">{{ $message }}</p>
    @isset($action)
        <div class="mt-3">{{ $action }}</div>
    @endisset
</div>