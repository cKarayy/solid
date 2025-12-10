<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payment Verification - Admin | Karay University</title>
    
    {{-- Custom CSS --}}
    <link rel="stylesheet" href="{{ asset('asset/css/adm/payment.css') }}">
    
    {{-- Bootstrap 5 --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    {{-- Font Awesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

</head>
<body>

<div class="page-wrapper">

    {{-- PAGE HEADER --}}
    <div class="page-header">
        <h1 class="page-title">Payment Verification</h1>
    </div>

    {{-- STATS CARDS --}}
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon" style="background: linear-gradient(135deg, rgba(255, 193, 7, 0.15), rgba(255, 193, 7, 0.25)); color: #ffc107;">
                <i class="fas fa-clock"></i>
            </div>
            <div class="stat-info">
                <span class="stat-value">{{ $payments->where('status', 'pending')->count() }}</span>
                <span class="stat-label">Pending</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background: linear-gradient(135deg, rgba(46, 204, 113, 0.15), rgba(39, 174, 96, 0.25)); color: #2ecc71;">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="stat-info">
                <span class="stat-value">{{ $payments->where('status', 'verified')->count() }}</span>
                <span class="stat-label">Verified</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background: linear-gradient(135deg, rgba(231, 76, 60, 0.15), rgba(192, 57, 43, 0.25)); color: #e74c3c;">
                <i class="fas fa-times-circle"></i>
            </div>
            <div class="stat-info">
                <span class="stat-value">{{ $payments->where('status', 'rejected')->count() }}</span>
                <span class="stat-label">Rejected</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background: linear-gradient(135deg, rgba(52, 152, 219, 0.15), rgba(41, 128, 185, 0.25)); color: #3498db;">
                <i class="fas fa-money-bill-wave"></i>
            </div>
            <div class="stat-info">
                <span class="stat-value">
                    Rp {{ number_format($payments->where('status', 'verified')->sum('amount'), 0, ',', '.') }},-
                </span>
                <span class="stat-label">Total Amount</span>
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
        @if($payments->count() > 0)
            <div class="table-responsive">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th style="width: 70px;">No</th>
                            <th style="min-width: 200px;">Student</th>
                            <th style="min-width: 150px;">Major</th>
                            <th style="width: 150px;">Amount</th>
                            <th style="width: 140px;">Receipt</th>
                            <th style="width: 120px;">Status</th>
                            <th style="width: 240px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($payments as $index => $p)
                        <tr style="--row-index: {{ $index }}">
                            <td data-label="No">
                                <span class="badge bg-dark text-light rounded-circle p-2">{{ $loop->iteration }}</span>
                            </td>
                            <td data-label="Student">
                                <div class="student-info">
                                    <div class="student-avatar">
                                        {{ isset($p->application->full_name) ? strtoupper(substr($p->application->full_name, 0, 1)) : '?' }}
                                    </div>
                                    <div class="student-details">
                                        <span class="student-name">{{ $p->application->full_name ?? 'Unknown Student' }}</span>
                                        <span class="student-major">{{ $p->application->email ?? '' }}</span>
                                    </div>
                                </div>
                            </td>
                            <td data-label="Major">
                                <span class="major-badge">{{ $p->application->major->name ?? '-' }}</span>
                            </td>
                            <td data-label="Amount" class="amount-cell">
                                <span class="currency">Rp</span> 
                                {{ number_format($p->amount, 0, ',', '.') }},-
                            </td>
                            <td data-label="Receipt">
                                @if($p->receipt_path)
                                    <a href="{{ asset('storage/'.$p->receipt_path) }}" target="_blank" class="receipt-link">
                                        <i class="fas fa-receipt"></i> View Receipt
                                    </a>
                                @else
                                    <span class="no-file">No Receipt</span>
                                @endif
                            </td>
                            <td data-label="Status">
                                @if ($p->status === 'pending')
                                    <span class="status-badge pending">
                                        <i class="fas fa-clock"></i> Pending
                                    </span>
                                @elseif ($p->status === 'verified')
                                    <span class="status-badge verified">
                                        <i class="fas fa-check"></i> Verified
                                    </span>
                                @else
                                    <span class="status-badge rejected">
                                        <i class="fas fa-times"></i> Rejected
                                    </span>
                                @endif
                            </td>
                            <td data-label="Actions">
                                @if($p->status === 'pending')
                                    <div class="action-buttons">
                                        <form method="POST" action="{{ route('admin.payments.approve', $p->id) }}">
                                            @csrf
                                            <button type="submit" class="action-btn approve" onclick="return confirmApprove()">
                                                <i class="fas fa-check"></i> Approve
                                            </button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.payments.reject', $p->id) }}">
                                            @csrf
                                            <button type="submit" class="action-btn reject" onclick="return confirmReject()">
                                                <i class="fas fa-times"></i> Reject
                                            </button>
                                        </form>
                                    </div>
                                @else
                                    <span class="text-light">No actions available</span>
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
                    <i class="fas fa-money-bill-wave"></i>
                </div>
                <h3 class="empty-title">No Payments Found</h3>
                <p class="empty-description">
                    There are currently no payment submissions to verify. 
                    Payments will appear here when students submit their payment receipts.
                </p>
            </div>
        @endif
    </div>

</div>
<script>
    // Confirmation functions
    function confirmApprove() {
        return confirm('Are you sure you want to approve this payment?');
    }
    
    function confirmReject() {
        return confirm('Are you sure you want to reject this payment? This action cannot be undone.');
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