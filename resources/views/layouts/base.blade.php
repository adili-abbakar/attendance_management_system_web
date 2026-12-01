<!DOCTYPE html>
<html lang="en" data-bs-theme="light">

<head>
    <!-- Meta Tags -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="referrer" content="strict-origin-when-cross-origin">
    <meta http-equiv="X-Content-Type-Options" content="nosniff">
    <meta name="description" content="Modern Bootstrap 5 Admin Template - Clean, responsive dashboard">
    <meta name="keywords" content="bootstrap, admin, dashboard, template, modern, responsive">
    <meta name="author" content="Bootstrap Admin Template">

    <!-- Open Graph Meta Tags -->
    <meta property="og:title" content="UniAttend - Attendance Management System">
    <meta property="og:description" content="Manage lecture attendance, students and participation with UniAttend.">
    <meta property="og:type" content="website">
    {{-- <meta property="og:url" content="https://your-domain.com">
    <meta property="og:image" content="https://your-domain.com/images/uniattend-preview.png">
    <meta property="og:site_name" content="UniAttend"> --}}

    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="{{ asset('assets/icons/favicon.svg') }}">
    <link rel="icon" type="image/png" href="{{ asset('assets/icons/favicon.png') }}">

    <!-- Preconnect to external domains -->

    <!-- Fonts -->

    <!-- Title -->
    <title>@yield('title') - UniAttend</title>

    <!-- Theme Color -->
    <meta name="theme-color" content="#2563eb">

    <!-- PWA Manifest -->
    <link rel="manifest" href="{{ asset('assets/manifest-D0qHSrzp.json') }}">
    <script type="module" crossorigin src="{{ asset('assets/main-BNn7gkAv.js') }}"></script>
    <script type="module" crossorigin src="{{ asset('assets/rolldown-runtime-XKyaHtl9.js') }}"></script>
    <script type="module" crossorigin src="{{ asset('assets/vendor-bootstrap-Bfe3tQ1z.js') }}"></script>
    <script type="module" crossorigin src="{{ asset('assets/vendor-charts-DzdRu2Z4.js') }}"></script>
    <script type="module" crossorigin src="{{ asset('assets/vendor-ui-Bygqz38G.js') }}"></script>
    <script type="module" crossorigin src="{{ asset('assets/main-db-DdQNj.js') }}"></script>
    <link rel="stylesheet" crossorigin href="{{ asset('assets/main-G_CDnMN9.css') }}">
    <script type="module" crossorigin src="{{ asset('assets/password-strength-CR79XtXF.js') }}"></script>
    <script type="module" crossorigin src="{{ asset('assets/auth-B1r5dJZc.js') }}"></script>
</head>
@yield('content')

</html>
