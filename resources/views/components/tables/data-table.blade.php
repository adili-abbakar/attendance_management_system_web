@props([
    'title' => null,
    'headers' => [],
    'search' => true,
    'searchId' => 'table-search-' . uniqid(),
    'pageSize' => 10,
    'actions' => null,
])

<div class="card" data-table data-search="#{{ $searchId }}" data-page-size="{{ $pageSize }}">
    @if ($title || $search || $actions)
        <div class="card-header d-flex flex-wrap gap-2 justify-content-between align-items-center">
            @if ($title)
                <h2 class="h5 card-title mb-0">{{ $title }}</h2>
            @endif
            <div class="d-flex gap-2 align-items-center ms-auto">
                @if ($search)
                    <div class="position-relative">
                        <input type="search" class="form-control form-control-sm" id="{{ $searchId }}"
                            placeholder="Search..." aria-label="Search table">
                    </div>
                @endif
                @if ($actions)
                    {{ $actions }}
                @endif
            </div>
        </div>
    @endif
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        @foreach ($headers as $head)
                            <th>{{ $head }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    {{ $slot }}
                </tbody>
            </table>
        </div>
        <nav class="mt-3">
            <ul class="pagination pagination-sm justify-content-end mb-0" data-table-pagination></ul>
        </nav>
    </div>
</div>