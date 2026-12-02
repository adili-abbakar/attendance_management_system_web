@extends('layouts.admin')

@section('title', 'Two-factor setup')

@section('page-content')
    <x-ui.page-header title="Set up two-factor authentication"
        subtitle="Add an authenticator app to protect your account." />

    <div class="row g-4">
        <div class="col-lg-7">
            <x-cards.card title="1. Scan the QR code">
                <p class="text-muted">Open your authenticator app (Google Authenticator, Authy, 1Password, etc.) and scan
                    the code below.</p>
                <div class="border rounded d-flex align-items-center justify-content-center bg-white"
                    style="width: 220px; height: 220px; margin: 0 auto;">
                    <div class="text-center text-muted">
                        <i class="bi bi-qr-code" style="font-size: 4rem;"></i>
                        <div class="small mt-2">QR code</div>
                    </div>
                </div>
                <div class="mt-3">
                    <label class="form-label small text-muted">Or enter this key manually</label>
                    <div class="input-group">
                        <input type="text" class="form-control text-center" value="JBSW Y3DP EHPK 3PXP"
                            readonly aria-label="Manual setup key">
                        <button class="btn btn-outline-secondary" type="button" data-copy-codes
                            aria-label="Copy key"><i class="bi bi-clipboard"></i></button>
                    </div>
                </div>
            </x-cards.card>
        </div>

        <div class="col-lg-5">
            <x-cards.card title="2. Verify">
                <p class="text-muted">Enter the 6-digit code shown in your app to confirm activation.</p>
                <form data-2fa-form novalidate>
                    <div class="d-flex gap-2 justify-content-between mb-3">
                        @for ($i = 1; $i <= 6; $i++)
                            <input type="text" inputmode="numeric" maxlength="1"
                                class="form-control text-center" data-2fa-digit aria-label="Digit {{ $i }}">
                        @endfor
                    </div>
                    <div class="alert alert-danger py-2 px-3 small d-none" data-2fa-error role="alert"></div>
                    <button type="submit" class="btn btn-primary w-100">
                        <span data-2fa-submit-text>Confirm activation</span>
                    </button>
                </form>
            </x-cards.card>
        </div>
    </div>

    @push('scripts')
        <script src="{{ asset('uniattend/js/pages/auth/two-factor.js') }}" defer></script>
    @endpush
@endsection