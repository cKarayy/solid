<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mahasiswa Dashboard - Karay University</title>
    <link rel="stylesheet" href="{{ asset('asset/css/adm/dashboard.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="page-wrapper">

    {{-- NAVBAR --}}
    <header class="topbar">
        <div class="container-fluid topbar-inner d-flex align-items-center justify-content-between">

            {{-- Logo --}}
            <div class="logo-area d-flex align-items-center">
                <img src="{{ asset('asset/images/logo univ.png') }}" class="logo-img">
            </div>

            {{-- Running Text --}}
            <div class="running-text-container flex-grow-1 mx-3">
                <div class="running-text">
                    Welcome to Karay University – New Student Admission Portal • Stay updated with the latest announcements 
                    • Check your registration status anytime • Need help? Our support team is available 24/7 •
                    Advancing Knowledge, Shaping Future Leaders
                </div>
            </div>

            {{-- Logout Button --}}
            <div class="user-info d-flex">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="logout-btn btn btn-dark px-4 py-1 rounded-pill shadow-sm">
                        Logout
                    </button>
                </form>
            </div>

        </div>
    </header>

    {{-- HERO HEADER --}}
    <section class="hero-header">
        <div class="hero-content">
            <div class="welcome-section">
                
                <h1 class="hero-title">Welcome, {{ auth()->user()->nama_lengkap }}</h1>
                <p class="hero-subtitle"> 
                    Use the navigation menu above to access all application services.
                </p>
            </div>

            {{-- STATS --}}
            <div class="user-stats">
                <div class="stat-item">
                    <span class="stat-number">4</span>
                    <span class="stat-label">Available Services</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number">{{ auth()->user()->status_verifikasi ?? '' }}</span>
                    <span class="stat-label">Your Status</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number">24/7</span>
                    <span class="stat-label">Support Available</span>
                </div>
            </div>
        </div>
    </section>

    {{-- MAIN CONTENT --}}
    <main class="content-area">
        <div class="content-inner">

            <div class="section-header">
                <h2 class="section-title">Quick Access</h2>
                <p class="section-description">Access all important services with a single click</p>
            </div>

            {{-- CARD GRID --}}
            <div class="card-grid">
                <div class="card">
                    <div class="card-icon">
                        <i class="fas fa-file-signature"></i>
                    </div>
                    <h2>New Student Registration</h2>
                    <p>Fill out the official new student registration form to begin your application process at Karay University.</p>
                    <a href="{{ url('/new-registration') }}" class="card-btn">
                        Register Now <i class="fas fa-arrow-right"></i>
                    </a>
                </div>

                <div class="card">
                    <div class="card-icon">
                        <i class="fas fa-clipboard-check"></i>
                    </div>
                    <h2>Registration Status</h2>
                    <p>Track the progress of your new student application and get real-time updates on your admission status.</p>
                    <a href="{{ url('/registration-status') }}" class="card-btn">
                        Check Status <i class="fas fa-chart-line"></i>
                    </a>
                </div>

                <div class="card">
                    <div class="card-icon">
                        <i class="fas fa-credit-card"></i>
                    </div>
                    <h2>Payment Confirmation</h2>
                    <p>Upload proof of payment and monitor approval status for your registration and tuition fees.</p>
                    <a href="{{ url('/payment') }}" class="card-btn">
                        Confirm Payment <i class="fas fa-upload"></i>
                    </a>
                </div>

                <div class="card">
                    <div class="card-icon">
                        <i class="fas fa-bullhorn"></i>
                    </div>
                    <h2>Announcements</h2>
                    <p>Read official announcements, important updates, and university news to stay informed.</p>
                    <a href="{{ url('/announcements') }}" class="card-btn">
                        View Updates <i class="fas fa-newspaper"></i>
                    </a>
                </div>

            </div>

        </div>
    </main>

</div>

</body>
</html>