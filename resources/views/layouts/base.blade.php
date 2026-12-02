<!DOCTYPE html>
<html lang="en" data-bs-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="referrer" content="strict-origin-when-cross-origin">
    <meta http-equiv="X-Content-Type-Options" content="nosniff">
    <meta name="description" content="UniAttend - University Attendance Management System">
    <meta name="theme-color" content="#2563eb">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="icon" type="image/svg+xml" href="{{ asset('uniattend/images/favicon.svg') }}">
    <link rel="icon" type="image/png" href="{{ asset('uniattend/images/favicon.png') }}">

    <title>@yield('title', 'Dashboard') &middot; UniAttend</title>

    <link rel="stylesheet" crossorigin href="{{ asset('uniattend/css/uniattend.css') }}">
    <link rel="stylesheet" href="{{ asset('uniattend/css/overrides.css') }}">

    <script type="module" src="{{ asset('uniattend/vendor/bootstrap.bundle.js') }}"></script>
    <script src="{{ asset('uniattend/js/shared/app.js') }}" defer></script>
    <script src="{{ asset('uniattend/js/shared/ui.js') }}" defer></script>
    <script src="{{ asset('uniattend/js/shared/forms.js') }}" defer></script>
    <script src="{{ asset('uniattend/js/shared/tables.js') }}" defer></script>
    <script src="{{ asset('uniattend/js/shared/charts.js') }}" defer></script>

    @stack('head')
</head>

<body class="@yield('body-class')">
    @yield('content')

    @stack('scripts')
</body>

</html>