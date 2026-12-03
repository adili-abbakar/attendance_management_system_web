@extends('layouts.base')

@section('title', 'UniAttend — Smarter Lecture Attendance')

@section('body-class', 'landing-page')

@section('content')
    @push('head')
        <style>
            html { scroll-behavior: smooth; }
            .landing-hero { background: linear-gradient(135deg, rgba(37, 99, 235, 0.08), rgba(16, 185, 129, 0.06)); }
            .feature-card { transition: transform .2s ease, box-shadow .2s ease; }
            .feature-card:hover { transform: translateY(-4px); box-shadow: 0 8px 24px rgba(0, 0, 0, .08); }
            .step-number { width: 44px; height: 44px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; font-weight: 700; }
        </style>
    @endpush

    {{-- Navigation bar --}}
    <nav class="navbar navbar-expand-lg bg-body border-bottom sticky-top shadow-sm">
        <div class="container py-1">
            <a class="navbar-brand d-flex align-items-center" href="#home">
                <img src="{{ asset('uniattend/images/logo.svg') }}" alt="UniAttend" height="30" class="me-2">
                <span class="fw-bold">UniAttend</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#landingNav"
                aria-controls="landingNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="landingNav">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="#features">Features</a></li>
                    <li class="nav-item"><a class="nav-link" href="#how-it-works">How It Works</a></li>
                    <li class="nav-item"><a class="nav-link" href="#for-institutions">For Institutions</a></li>
                    <li class="nav-item"><a class="nav-link" href="#about">About Us</a></li>
                    <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
                </ul>
                <div class="d-flex align-items-center gap-2 ms-lg-3">
                    <button type="button" class="btn btn-sm btn-outline-secondary" onclick="UniAttend.toggleTheme()"
                        aria-label="Toggle colour theme">
                        <i class="bi bi-sun-fill theme-icon-light"></i>
                        <i class="bi bi-moon-fill theme-icon-dark d-none"></i>
                    </button>
                    <a href="{{ route('login') }}" class="btn btn-primary btn-sm px-3">Login</a>
                </div>
            </div>
        </div>
    </nav>

    {{-- Hero --}}
    <section id="home" class="landing-hero py-5">
        <div class="container py-4">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <span class="badge bg-primary bg-opacity-10 text-primary mb-3">Lecture attendance platform</span>
                    <h1 class="display-5 fw-bold mb-3">Smarter Lecture Attendance. Better Academic Insights.</h1>
                    <p class="lead text-muted mb-4">
                        UniAttend helps educational institutions digitize lecture attendance, monitor student participation
                        and manage academic activities through a centralized platform.
                    </p>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="#contact" class="btn btn-primary btn-lg">Get Started</a>
                        <a href="#how-it-works" class="btn btn-outline-secondary btn-lg">Learn How It Works</a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="card shadow-sm border-0">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="mb-0">Attendance Overview</h5>
                                <span class="badge bg-success bg-opacity-10 text-success">Live</span>
                            </div>
                            <div class="row g-3 mb-3">
                                <div class="col-4">
                                    <div class="border rounded p-2 text-center">
                                        <div class="h4 mb-0 text-primary">92%</div>
                                        <small class="text-muted">Present</small>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="border rounded p-2 text-center">
                                        <div class="h4 mb-0 text-danger">5%</div>
                                        <small class="text-muted">Absent</small>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="border rounded p-2 text-center">
                                        <div class="h4 mb-0 text-warning">3%</div>
                                        <small class="text-muted">Late</small>
                                    </div>
                                </div>
                            </div>
                            <div class="border rounded p-3 bg-body-tertiary">
                                <div class="d-flex align-items-center gap-2 mb-2">
                                    <i class="bi bi-clipboard-check text-primary"></i>
                                    <span class="fw-semibold small">CSC 301 · Algorithms</span>
                                </div>
                                <div class="progress" style="height: 8px;">
                                    <div class="progress-bar bg-primary" style="width: 92%"></div>
                                </div>
                                <small class="text-muted">80 of 86 students present · 18 Nov 2025</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- About --}}
    <section id="about" class="py-5">
        <div class="container">
            <div class="row justify-content-center mb-4">
                <div class="col-lg-8 text-center">
                    <h2 class="h3 fw-bold mb-3">About UniAttend</h2>
                    <p class="text-muted">
                        Traditional paper-based attendance registers are slow, error-prone and hard to audit. Tracking
                        attendance across multiple lectures, courses and academic sessions becomes difficult, and
                        institutions often lack clear visibility into student participation.
                    </p>
                    <p class="text-muted mb-0">
                        UniAttend addresses these challenges by providing a centralized platform for recording, organizing
                        and monitoring lecture attendance, so institutions, administrators and lecturers can rely on
                        accurate, accessible records.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- Features --}}
    <section id="features" class="py-5 bg-body-tertiary">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="h3 fw-bold mb-2">Key Features</h2>
                <p class="text-muted mb-0">Everything institutions need to manage lecture attendance digitally.</p>
            </div>
            <div class="row g-4">
                @php
                    $features = [
                        ['bi-clipboard-check', 'Digital Attendance Recording', 'Record student attendance electronically and reduce dependence on paper-based registers.'],
                        ['bi-qr-code', 'QR Code Attendance', 'Support QR-based attendance verification during lectures for faster, more convenient recording.'],
                        ['bi-people', 'Student Management', 'Maintain organized student records and associate students with programmes and courses.'],
                        ['bi-book', 'Course and Lecture Management', 'Organize courses and lecture sessions and manage attendance across academic activities.'],
                        ['bi-graph-up', 'Attendance Reports and Analytics', 'Review attendance records and monitor attendance trends and student participation.'],
                        ['bi-buildings', 'Multi-Institution Management', 'Support multiple educational institutions on a centralized platform with appropriately separated data.'],
                        ['bi-wifi-off', 'Offline-First Attendance Support', 'Support attendance operations when connectivity is unavailable, where supported by the platform.'],
                        ['bi-shield-lock', 'Centralized Administration', 'Provide appropriate management capabilities for institution administrators.'],
                    ];
                @endphp
                @foreach ($features as $f)
                    <div class="col-md-6 col-lg-3">
                        <div class="card feature-card h-100 border-0 shadow-sm">
                            <div class="card-body">
                                <div class="stats-icon bg-primary bg-opacity-10 text-primary mb-3">
                                    <i class="bi {{ $f[0] }}"></i>
                                </div>
                                <h5 class="card-title">{{ $f[1] }}</h5>
                                <p class="card-text text-muted small mb-0">{{ $f[2] }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- How it works --}}
    <section id="how-it-works" class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="h3 fw-bold mb-2">How UniAttend Works</h2>
                <p class="text-muted mb-0">A simple four-step workflow from setup to reporting.</p>
            </div>
            <div class="row g-4">
                @php
                    $steps = [
                        ['1', 'Institution Setup', 'An institution is registered and configured on the platform.'],
                        ['2', 'Academic Setup', 'Administrators organize academic sessions, levels, students and courses.'],
                        ['3', 'Lecture Attendance', 'Lecturers manage lecture sessions and record student attendance.'],
                        ['4', 'Monitoring and Reporting', 'Authorized users review attendance records and monitor participation.'],
                    ];
                @endphp
                @foreach ($steps as $step)
                    <div class="col-md-6 col-lg-3">
                        <div class="text-center">
                            <span class="step-number bg-primary text-white mb-3">{{ $step[0] }}</span>
                            <h5 class="fw-bold">{{ $step[1] }}</h5>
                            <p class="text-muted small mb-0">{{ $step[2] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Designed for users --}}
    <section id="for-institutions" class="py-5 bg-body-tertiary">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="h3 fw-bold mb-2">Designed for Different Users</h2>
                <p class="text-muted mb-0">Role-based capabilities for everyone involved.</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body">
                            <div class="stats-icon bg-primary bg-opacity-10 text-primary mb-3"><i class="bi bi-building-gear"></i></div>
                            <h5 class="fw-bold">Platform Administration</h5>
                            <ul class="text-muted small mb-0">
                                <li>Manage registered institutions.</li>
                                <li>Oversee the overall platform.</li>
                                <li>Manage platform-level operations.</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body">
                            <div class="stats-icon bg-success bg-opacity-10 text-success mb-3"><i class="bi bi-gear"></i></div>
                            <h5 class="fw-bold">Institution Administration</h5>
                            <ul class="text-muted small mb-0">
                                <li>Manage institutional information.</li>
                                <li>Manage lecturers and memberships.</li>
                                <li>Organize students, courses and academic activities.</li>
                                <li>Monitor institutional attendance records.</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body">
                            <div class="stats-icon bg-info bg-opacity-10 text-info mb-3"><i class="bi bi-person-workspace"></i></div>
                            <h5 class="fw-bold">Lecturers</h5>
                            <ul class="text-muted small mb-0">
                                <li>Access assigned courses.</li>
                                <li>Manage lecture sessions.</li>
                                <li>Record student attendance.</li>
                                <li>Review relevant attendance information.</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <p class="text-center text-muted small mt-4 mb-0">
                These are informational roles. All authorized users sign in through the same login page.
            </p>
        </div>
    </section>

    {{-- Benefits --}}
    <section class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="h3 fw-bold mb-2">Benefits for Institutions</h2>
                <p class="text-muted mb-0">Practical improvements for academic administration.</p>
            </div>
            <div class="row g-3">
                @foreach ([
                    'Reduced paperwork',
                    'Improved attendance record accuracy',
                    'Easier attendance monitoring',
                    'Better organization of academic information',
                    'Improved administrative efficiency',
                    'More accessible attendance reports',
                    'Centralized institutional management',
                ] as $b)
                    <div class="col-md-6 col-lg-4">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-check-circle-fill text-success"></i>
                            <span>{{ $b }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="py-5 bg-primary text-white">
        <div class="container text-center">
            <h2 class="fw-bold mb-3">Bring Smarter Attendance Management to Your Institution.</h2>
            <p class="mb-4 opacity-75">
                Contact the UniAttend team to learn how the platform can support your institution's attendance needs.
            </p>
            <a href="#contact" class="btn btn-light btn-lg">Contact Us</a>
        </div>
    </section>

    {{-- Contact --}}
    <section id="contact" class="py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="text-center mb-4">
                        <h2 class="h3 fw-bold mb-2">Contact</h2>
                        <p class="text-muted mb-0">
                            For enquiries about UniAttend, please reach out through your institution's administrator or
                            the platform support channel. Contact details are provided by your institution.
                        </p>
                    </div>
                    <div class="card border-0 shadow-sm">
                        <div class="card-body text-center">
                            <i class="bi bi-envelope text-primary" style="font-size: 2rem;"></i>
                            <p class="text-muted small mt-2 mb-3">
                                UniAttend does not publish public contact details. Reach out via your institution.
                            </p>
                            <a href="{{ route('login') }}" class="btn btn-primary">Sign in to your account</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Footer --}}
    <footer class="bg-dark text-white py-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="d-flex align-items-center mb-2">
                        <img src="{{ asset('uniattend/images/logo.svg') }}" alt="UniAttend" height="28" class="me-2">
                        <span class="fw-bold">UniAttend</span>
                    </div>
                    <p class="text-white-50 small mb-0">
                        A lecture attendance and participation monitoring platform for educational institutions.
                    </p>
                </div>
                <div class="col-md-4">
                    <h6 class="fw-bold mb-2">Navigation</h6>
                    <ul class="list-unstyled small mb-0">
                        <li><a class="text-white-50 text-decoration-none" href="#home">Home</a></li>
                        <li><a class="text-white-50 text-decoration-none" href="#features">Features</a></li>
                        <li><a class="text-white-50 text-decoration-none" href="#how-it-works">How It Works</a></li>
                        <li><a class="text-white-50 text-decoration-none" href="#contact">Contact</a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h6 class="fw-bold mb-2">Access</h6>
                    <ul class="list-unstyled small mb-0">
                        <li><a class="text-white-50 text-decoration-none" href="{{ route('login') }}">Login</a></li>
                    </ul>
                </div>
            </div>
            <hr class="border-secondary my-4">
            <div class="text-center text-white-50 small">
                &copy; {{ date('Y') }} UniAttend. All rights reserved.
            </div>
        </div>
    </footer>
@endsection