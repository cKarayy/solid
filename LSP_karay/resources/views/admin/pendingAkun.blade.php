<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pending Accounts - Admin | Karay University</title>
    
    {{-- Custom CSS --}}
    <link rel="stylesheet" href="{{ asset('asset/css/adm/pending.css') }}">
    
    {{-- Bootstrap 5 --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    {{-- Font Awesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<div class="page-wrapper">
    {{-- CONTENT --}}
    <main class="content-area">
        <div class="content-inner">

            {{-- PAGE HEADER --}}
            <div class="page-header">
                <h1 class="page-title">Pending Account Registrations</h1>
            </div>

            {{-- STATS CARDS --}}
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="stat-info">
                        <span class="stat-value">{{ count($pending) }}</span>
                        <span class="stat-label">Pending Accounts</span>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon" style="background: linear-gradient(135deg, rgba(46, 204, 113, 0.15), rgba(39, 174, 96, 0.25)); color: #2ecc71;">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="stat-info">
                        <span class="stat-value">0</span>
                        <span class="stat-label">Processed Today</span>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon" style="background: linear-gradient(135deg, rgba(52, 152, 219, 0.15), rgba(41, 128, 185, 0.25)); color: #3498db;">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-info">
                        <span class="stat-value">Total: {{ count($pending) }}</span>
                        <span class="stat-label">Awaiting Review</span>
                    </div>
                </div>
            </div>

            {{-- ALERTS --}}
            @if (session('success'))
                <div class="custom-alert success">
                    <i class="fas fa-check-circle"></i>
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="custom-alert error">
                    <i class="fas fa-exclamation-circle"></i>
                    {{ session('error') }}
                </div>
            @endif

            {{-- TABLE CONTAINER (PENDING FIRST) --}}
            <div class="table-container">
                @if($pending->count() > 0)
                    <div class="table-responsive">
                        <table class="custom-table">
                            <thead>
                                <tr>
                                    <th style="width: 80px;">No</th>
                                    <th style="min-width: 200px;">Full Name</th>
                                    <th style="min-width: 250px;">Email Address</th>
                                    <th style="width: 140px;">Status</th>
                                    <th style="width: 260px;" class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($pending as $index => $mhs)
                                <tr>
                                    <td data-label="No">{{ $loop->iteration }}</td>
                                    <td data-label="Full Name">
                                        <div class="d-flex align-items-center">
                                            <div class="user-avatar">
                                                {{ strtoupper(substr($mhs->nama_lengkap, 0, 1)) }}
                                            </div>
                                            <div>
                                                <strong>{{ $mhs->nama_lengkap }}</strong>
                                            </div>
                                        </div>
                                    </td>
                                    <td data-label="Email">{{ $mhs->email }}</td>
                                    <td data-label="Status">
                                        <span class="custom-badge pending">
                                            <i class="fas fa-clock"></i> Pending
                                        </span>
                                    </td>
                                    <td data-label="Actions">
                                        <div class="action-buttons">
                                            <form method="POST" action="{{ route('admin.verify', $mhs->id) }}" class="d-inline">
                                                @csrf
                                                <button type="submit" class="action-btn verify">
                                                    <i class="fas fa-check"></i> Verify
                                                </button>
                                            </form>
                                            <form method="POST" action="{{ route('admin.reject', $mhs->id) }}" class="d-inline">
                                                @csrf
                                                <button type="submit" class="action-btn reject" onclick="return confirmReject()">
                                                    <i class="fas fa-times"></i> Reject
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    {{-- EMPTY STATE --}}
                    <div class="empty-state">
                        <div class="empty-icon">
                            <i class="fas fa-clipboard-check"></i>
                        </div>
                        <h3 class="empty-title">No Pending Accounts</h3>
                        <p class="empty-description">
                            All registration requests have been processed. 
                            New pending accounts will appear here when students submit their applications.
                        </p>
                    </div>
                @endif
            </div>

            {{-- HISTORY SECTION (SETELAH PENDING) --}}
            @if($history->count() > 0)
            <div class="history-section mt-5">
                
                <h2 class="history-title">History of Processed Accounts</h2>

                <div class="table-responsive mt-3">
                    <table class="custom-table history-table">
                        <thead>
                            <tr>
                                <th style="width: 80px;">No</th>
                                <th style="min-width: 200px;">Full Name</th>
                                <th style="min-width: 250px;">Email</th>
                                <th style="width: 130px;">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($history as $index => $user)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="user-avatar">
                                            {{ strtoupper(substr($user->nama_lengkap, 0, 1)) }}
                                        </div>
                                        <strong>{{ $user->nama_lengkap }}</strong>
                                    </div>
                                </td>
                                <td>{{ $user->email }}</td>

                                <td>
                                    @if($user->status_verifikasi === 'verified')
                                        <span class="custom-badge verified">
                                            <i class="fas fa-check-circle"></i> Verified
                                        </span>
                                    @else
                                        <span class="custom-badge rejected">
                                            <i class="fas fa-times-circle"></i> Rejected
                                        </span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

            </div>
            @endif

        </div>
    </main>
</div>
<script>
    // Confirmation for reject action
    function confirmReject() {
        return confirm('Are you sure you want to reject this registration? This action cannot be undone.');
    }
    
    // Add animation to table rows
    document.addEventListener('DOMContentLoaded', function() {
        const rows = document.querySelectorAll('.custom-table tbody tr');
        rows.forEach((row, index) => {
            row.style.animationDelay = `${index * 0.05}s`;
            row.classList.add('animate__animated', 'animate__fadeInUp');
        });
    });
</script>

</body>
</html>
