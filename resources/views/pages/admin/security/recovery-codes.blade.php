@extends('layouts.admin')

@section('title', 'Recovery codes')

@section('page-content')
    <x-ui.page-header title="Recovery codes"
        subtitle="Each code can only be used once. Store them somewhere safe.">
        <x-slot:actions>
            <button type="button" class="btn btn-outline-secondary" data-copy-codes>
                <i class="bi bi-clipboard me-2"></i>Copy
            </button>
            <button type="button" class="btn btn-outline-secondary" onclick="window.print()">
                <i class="bi bi-printer me-2"></i>Print
            </button>
        </x-slot:actions>
    </x-ui.page-header>

    <div class="row g-4">
        <div class="col-lg-8">
            <x-cards.card title="Your recovery codes">
                <div class="row g-2" data-recovery-codes>
                    @foreach (['A1B2-C3D4', 'E5F6-G7H8', 'I9J0-K1L2', 'M3N4-O5P6', 'Q7R8-S9T0', 'U1V2-W3X4', 'Y5Z6-A7B8', 'C9D0-E1F2'] as $code)
                        <div class="col-6 col-md-4">
                            <div class="border rounded px-3 py-2 text-center font-monospace">{{ $code }}</div>
                        </div>
                    @endforeach
                </div>
                <p class="text-muted small mt-3 mb-0">If you lose access to your authenticator, you can use one of these
                    codes to sign in. Generating new codes will invalidate the existing ones.</p>
            </x-cards.card>
        </div>

        <div class="col-lg-4">
            <x-cards.card title="Regenerate">
                <p class="text-muted">This will replace all current recovery codes with a new set. Any unused codes will
                    stop working.</p>
                <button type="button" class="btn btn-danger w-100" id="regenerate-codes">
                    <i class="bi bi-arrow-repeat me-2"></i>Generate new codes
                </button>
            </x-cards.card>
        </div>
    </div>

    @push('scripts')
        <script src="{{ asset('uniattend/js/pages/auth/two-factor.js') }}" defer></script>
        <script>
            document.getElementById('regenerate-codes').addEventListener('click', function () {
                UniAttend.confirmDialog({
                    title: 'Regenerate recovery codes?',
                    body: 'Your existing codes will stop working immediately.',
                    confirmLabel: 'Regenerate'
                }).then(function (ok) {
                    if (ok) UniAttend.toast('New recovery codes generated (demo)', 'success');
                });
            });
        </script>
    @endpush
@endsection