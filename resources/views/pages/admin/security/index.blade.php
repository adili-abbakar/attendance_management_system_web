@extends('layouts.admin')

@section('title', 'Two-factor settings')

@section('page-content')
    <x-ui.page-header title="Two-factor authentication"
        subtitle="Manage the second layer of security on your account." />

    <div class="row g-4">
        <div class="col-lg-8">
            <x-cards.card title="Status">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h3 class="h5 mb-1">Authenticator app</h3>
                        <p class="text-muted mb-0">Time-based one-time codes via your authenticator app.</p>
                    </div>
                    <x-ui.status-badge status="enabled" />
                </div>
                <hr>
                <div class="d-flex gap-2 flex-wrap">
                    <a href="{{ url('/admin/security/two-factor/recovery-codes') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-key me-2"></i>Recovery codes
                    </a>
                    <button type="button" class="btn btn-outline-danger" id="disable-2fa">
                        <i class="bi bi-x-circle me-2"></i>Disable two-factor
                    </button>
                </div>
            </x-cards.card>
        </div>

        <div class="col-lg-4">
            <x-cards.card title="About">
                <p class="text-muted mb-0">Two-factor authentication requires a code from your app in addition to your
                    password. Keep your recovery codes safe in case you lose your device.</p>
            </x-cards.card>
        </div>
    </div>

    @push('scripts')
        <script>
            document.getElementById('disable-2fa').addEventListener('click', function () {
                UniAttend.confirmDialog({
                    title: 'Disable two-factor authentication?',
                    body: 'Your account will be less secure. You can re-enable it at any time.',
                    confirmLabel: 'Disable'
                }).then(function (ok) {
                    if (ok) UniAttend.toast('Two-factor disabled (demo)', 'warning');
                });
            });
        </script>
    @endpush
@endsection