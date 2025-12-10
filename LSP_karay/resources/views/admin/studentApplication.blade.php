<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Applications - Karay University</title>
    
    {{-- Custom CSS --}}
    <link rel="stylesheet" href="{{ asset('asset/css/adm/application.css') }}">
    
    {{-- Bootstrap 5 --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    {{-- Font Awesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
   
</head>
<body>

<div class="content-area">
    <div class="content-inner">

        {{-- PAGE HEADER --}}
        <div class="page-header">
            <h1 class="page-title">Student Applications</h1>
        </div>

        {{-- STATS CARDS --}}
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon" style="background: linear-gradient(135deg, rgba(255, 193, 7, 0.15), rgba(255, 193, 7, 0.25)); color: #ffc107;">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="stat-info">
                    <span class="stat-value">{{ $applications->where('status', 'pending')->count() }}</span>
                    <span class="stat-label">Pending</span>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon" style="background: linear-gradient(135deg, rgba(46, 204, 113, 0.15), rgba(39, 174, 96, 0.25)); color: #2ecc71;">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="stat-info">
                    <span class="stat-value">{{ $applications->where('status', 'approved')->count() }}</span>
                    <span class="stat-label">Approved</span>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon" style="background: linear-gradient(135deg, rgba(231, 76, 60, 0.15), rgba(192, 57, 43, 0.25)); color: #e74c3c;">
                    <i class="fas fa-times-circle"></i>
                </div>
                <div class="stat-info">
                    <span class="stat-value">{{ $applications->where('status', 'rejected')->count() }}</span>
                    <span class="stat-label">Rejected</span>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon" style="background: linear-gradient(135deg, rgba(52, 152, 219, 0.15), rgba(41, 128, 185, 0.25)); color: #3498db;">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-info">
                    <span class="stat-value">{{ $applications->count() }}</span>
                    <span class="stat-label">Total Applications</span>
                </div>
            </div>
        </div>

        {{-- ALERTS --}}
        @if(session('success'))
            <div class="custom-alert success">
                <i class="fas fa-check-circle"></i>
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="custom-alert error">
                <i class="fas fa-exclamation-circle"></i>
                {{ session('error') }}
            </div>
        @endif

        {{-- TABLE CONTAINER --}}
        <div class="table-container">
            @if($applications->count() > 0)
                <div class="table-responsive">
                    <table class="custom-table">
                        <thead>
                            <tr>
                                <th style="width: 70px;">No</th>
                                <th style="min-width: 200px;">Student</th>
                                <th style="min-width: 150px;">Faculty</th>
                                <th style="min-width: 150px;">Major</th>
                                <th style="min-width: 180px;">Documents</th>
                                <th style="width: 120px;">Status</th>
                                <th style="width: 140px;">Submitted On</th>
                                <th style="width: 240px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($applications as $index => $app)
                            <tr style="--row-index: {{ $index }}">
                                <td data-label="No">
                                    <span class="badge bg-dark text-light rounded-circle p-2">{{ $loop->iteration }}</span>
                                </td>
                                <td data-label="Student">
                                    <div class="student-info">
                                        <div class="student-avatar">
                                            {{ strtoupper(substr($app->full_name, 0, 1)) }}
                                        </div>
                                        <div class="student-details">
                                            <span class="student-name">{{ $app->full_name }}</span>
                                            <span class="student-email">{{ $app->email ?? 'N/A' }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td data-label="Faculty">
                                    <span class="faculty-badge">{{ $app->faculty->name }}</span>
                                </td>
                                <td data-label="Major">
                                    <span class="major-badge">{{ $app->major->name }}</span>
                                </td>
                                <td data-label="Documents">
                                    <div class="documents-container">
                                        @if($app->ijazah_path)
                                            <a href="{{ asset('storage/'.$app->ijazah_path) }}" target="_blank" class="doc-link">
                                                <i class="fas fa-file-alt"></i> IJAZAH
                                            </a>
                                        @else
                                            <span class="doc-missing"><i class="fas fa-file-alt"></i> Ijazah</span>
                                        @endif

                                        @if($app->kk_path)
                                            <a href="{{ asset('storage/'.$app->kk_path) }}" target="_blank" class="doc-link">
                                                <i class="fas fa-file-alt"></i> KK
                                            </a>
                                        @else
                                            <span class="doc-missing"><i class="fas fa-file-alt"></i> KK</span>
                                        @endif

                                        @if($app->photo_path)
                                            <a href="{{ asset('storage/'.$app->photo_path) }}" target="_blank" class="doc-link">
                                                <i class="fas fa-image"></i> PHOTO
                                            </a>
                                        @else
                                            <span class="doc-missing"><i class="fas fa-image"></i> Photo</span>
                                        @endif
                                    </div>
                                </td>
                                <td data-label="Status">
                                    @if ($app->status === 'pending')
                                        <span class="status-badge pending">
                                            <i class="fas fa-clock"></i> Pending
                                        </span>
                                    @elseif ($app->status === 'approved')
                                        <span class="status-badge approved">
                                            <i class="fas fa-check"></i> Approved
                                        </span>
                                    @else
                                        <span class="status-badge rejected">
                                            <i class="fas fa-times"></i> Rejected
                                        </span>
                                    @endif
                                </td>
                                <td data-label="Submitted On" class="date-cell">
                                    <i class="far fa-calendar me-1"></i>
                                    {{ $app->created_at->format('d M Y') }}
                                </td>
                                <td data-label="Actions">
                                    @if ($app->status === 'pending')
                                        <div class="action-buttons">
                                            <form method="POST" action="{{ route('admin.applications.approve', $app->id) }}">
                                                @csrf
                                                <button type="submit" class="action-btn approve" onclick="return confirmApprove()">
                                                    <i class="fas fa-check"></i> Approve
                                                </button>
                                            </form>
                                            <form method="POST" action="{{ route('admin.applications.reject', $app->id) }}">
                                                @csrf
                                                <button type="submit" class="action-btn reject" onclick="return confirmReject()">
                                                    <i class="fas fa-times"></i> Reject
                                                </button>
                                            </form>
                                        </div>
                                    @else
                                       <div style="text-align:center;">
                                            <span class="text-light">No actions available</span>
                                        </div>
                                    @endif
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
                        <i class="fas fa-file-alt"></i>
                    </div>
                    <h3 class="empty-title">No Applications Found</h3>
                    <p class="empty-description">
                        There are currently no student applications to review. 
                        Applications will appear here when students submit their admission forms.
                    </p>
                </div>
            @endif
        </div>

    </div>
</div>

{{-- Bootstrap JS --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // Confirmation functions
    function confirmApprove() {
        return confirm('Are you sure you want to approve this application?');
    }
    
    function confirmReject() {
        return confirm('Are you sure you want to reject this application? This action cannot be undone.');
    }
    
    // Add animation to table rows
    document.addEventListener('DOMContentLoaded', function() {
        const rows = document.querySelectorAll('.custom-table tbody tr');
        rows.forEach((row, index) => {
            row.style.animationDelay = `${index * 0.05}s`;
        });
    });
</script>

</body>
</html>