<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Karay University - Admin Dashboard</title>
    <link rel="stylesheet" href="{{ asset('asset/css/adm/dashboard.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

</head>
<body>

<div class="page-wrapper">

    {{-- FIXED TOPBAR --}}
    <header class="topbar">
        <div class="topbar-inner d-flex align-items-center justify-content-between">

            {{-- LOGO --}}
            <div class="logo-area">
                <img src="{{ asset('asset/images/logo univ.png') }}" class="logo-img">
            </div>

            {{-- RUNNING TEXT --}}
            <div class="running-text-container mx-3 flex-grow-1">
                <div class="running-text">
                    Karay University Admin Panel • Manage Applications • Verify Payments • Approve Accounts • Publish Announcements •
                    Advancing Knowledge, Shaping Future Leaders
                </div>
            </div>

            {{-- LOGOUT --}}
            <div class="admin-info">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="logout-btn">Logout</button>
                </form>
            </div>

        </div>
    </header>

    {{-- HERO HEADER --}}
    <section class="hero-header">
        <div class="hero-content">

            <div class="welcome-section">
                <h1 class="hero-title">Welcome, Administrator</h1>
                <p class="hero-subtitle">
                    Manage all student applications, payments, accounts, and official announcements for Karay University.
                    Use the navigation cards below to access admin features.
                </p>
            </div>

            {{-- ADMIN STATS --}}
            <div class="user-stats">
                <div class="stat-item">
                    <span class="stat-number">{{ $pending_accounts ?? '0' }}</span>
                    <span class="stat-label">Pending Accounts</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number">{{ $pending_applications }}</span>
                    <span class="stat-label">Pending Applications</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number">{{ $pending_payments ?? '0' }}</span>
                    <span class="stat-label">Pending Payments</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number">{{ $total_announcements ?? '0' }}</span>
                    <span class="stat-label">Draft Announcements</span>
                </div>
            </div>

        </div>
    </section>

    {{-- MAIN CONTENT --}}
    <main class="content-area">
        <div class="content-inner">

            <div class="section-header">
                <h2 class="section-title">Admin Controls</h2>
                <p class="section-description">Manage all university admission workflows</p>
            </div>

            {{-- CARD GRID --}}
            <div class="card-grid">

                <div class="card">
                    <div class="card-icon">
                        <i class="fa-solid fa-user-shield"></i>
                    </div>
                    <h2>Pending Accounts</h2>
                    <p>Verify newly registered accounts and approve or reject access to the system.</p>
                    <a href="{{ url('/admin/akun-pending') }}" class="card-btn">
                        Manage Accounts <i class="fas fa-arrow-right"></i>
                    </a>
                </div>

                <div class="card">
                    <div class="card-icon">
                        <i class="fa-solid fa-file-pen"></i>
                    </div>
                    <h2>Student Applications</h2>
                    <p>Review new student submissions and check document completeness.</p>
                    <a href="{{ url('/admin/student-applications') }}" class="card-btn">
                        View Applications <i class="fas fa-arrow-right"></i>
                    </a>
                </div>

                <div class="card">
                    <div class="card-icon">
                        <i class="fa-solid fa-money-check-dollar"></i>
                    </div>
                    <h2>Payments</h2>
                    <p>Approve or reject payment confirmations for registration and tuition fees.</p>
                    <a href="{{ url('/admin/payments') }}" class="card-btn">
                        Review Payments <i class="fas fa-arrow-right"></i>
                    </a>
                </div>

                <div class="card">
                    <div class="card-icon">
                        <i class="fa-solid fa-bullhorn"></i>
                    </div>
                    <h2>Announcements</h2>
                    <p>Create, edit, publish, or delete official university announcements.</p>
                    <a href="{{ url('/admin/announcements') }}" class="card-btn">
                        Manage Announcements <i class="fas fa-arrow-right"></i>
                    </a>
                </div>

            </div>

        </div>
    </main>

</div>

</body>
</html>
