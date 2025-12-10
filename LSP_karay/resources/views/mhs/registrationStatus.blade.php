<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Registration Status</title>
    <link rel="stylesheet" href="{{ asset('asset/css/registration-status.css') }}">
</head>
<body>
<div class="page-wrapper">

    {{-- HEADER --}}
    <div class="header-box">
        <img src="{{ asset('asset/images/logo univ.png') }}" alt="Logo">
        <h1 class="header-title">REGISTRATION STATUS</h1>
    </div>

    {{-- PERSONAL INFORMATION --}}
    <div class="section">

        <h2 class="section-title">PERSONAL INFORMATION</h2>

        <div class="row-title">
            <span>Full Name</span>
            <span>Religion</span>
        </div>

        <div class="row-2col">
            <input class="status-input" readonly value="{{ $application->full_name }}">
            <input class="status-input" readonly value="{{ $application->religion }}">
        </div>

        <div class="row-title">
            <span>NIK</span>
            <span>Gender</span>
        </div>

        <div class="row-2col">
            <input class="status-input" readonly value="{{ $application->national_id }}">
            <input class="status-input" readonly value="{{ strtoupper($application->gender) }}">
        </div>

        <div class="row-title">
            <span>Place, Date of Birth</span>
            <span>Phone Number</span>
        </div>

        <div class="row-2col">
            <input class="status-input" readonly 
                value="{{ $application->place_of_birth }}, {{ $application->date_of_birth }}">
            <input class="status-input" readonly value="{{ $application->phone_number }}">
        </div>

        <div class="row-title">
            <span>Address</span>
            <span>Email</span>
        </div>

        <div class="row-2col">
            <input class="status-input" readonly value="{{ $application->address }}">
            <input class="status-input" readonly value="{{ $application->email }}">
        </div>
    </div>

    {{-- PREVIOUS EDUCATION --}}
    <div class="section1">
        <h2 class="section-title">PREVIOUS EDUCATION</h2>

        <div class="row-title">
            <span>School Name</span>
            <span>Year of Graduation</span>
        </div>

        <div class="row-2col">
            <input class="status-input" readonly value="{{ $application->school_name }}">
            <input class="status-input" readonly value="{{ $application->graduation_year }}">
        </div>
    </div>

    {{-- FACULTY & MAJOR --}}
    <div class="section1">

        <h2 class="section-title">STUDY PROGRAM</h2>

        <div class="row-title">
            <span>Faculty</span>
            <span>Major</span>
        </div>

        <div class="row-2col">
            <input class="status-input" readonly value="{{ $application->faculty->name }}">
            <input class="status-input" readonly value="{{ $application->major->name }}">
        </div>
    </div>

    {{-- DOCUMENT UPLOAD --}}
    <div class="section1">
    <h2 class="section-title">DOCUMENT UPLOAD</h2>

    <div class="doc-horizontal">

        {{-- IJAZAH --}}
        <div class="doc-item">
            <span class="doc-label">IJAZAH</span>
            @if ($application->ijazah_path)
                <a href="{{ asset('storage/' . $application->ijazah_path) }}" target="_blank" class="view-file-btn">
                    VIEW FILE
                </a>
            @else
                <span class="no-file">No File</span>
            @endif
        </div>

        {{-- KK --}}
        <div class="doc-item">
            <span class="doc-label">KK</span>
            @if ($application->kk_path)
                <a href="{{ asset('storage/' . $application->kk_path) }}" target="_blank" class="view-file-btn">
                    VIEW FILE
                </a>
            @else
                <span class="no-file">No File</span>
            @endif
        </div>

        {{-- PHOTO --}}
        <div class="doc-item">
            <span class="doc-label">PHOTO 3x4</span>
            @if ($application->photo_path)
                <a href="{{ asset('storage/' . $application->photo_path) }}" target="_blank" class="view-file-btn">
                    VIEW FILE
                </a>
            @else
                <span class="no-file">No File</span>
            @endif
        </div>

    </div>
</div>

    {{-- BOTTOM STATUS MESSAGE --}}
<div class="section1">
    <div class="status-message-box">

        @if ($application->status === 'approved')
            <p class="status-message-text success">
                Congratulations! Your registration has been approved.<br>
                Please proceed to the payment process.
            </p>

            <div class="payment-btn-wrapper">
                <a href="{{ url('/payment') }}" class="payment-btn">
                    Proceed to Payment
                </a>
            </div>
        @elseif ($application->status === 'rejected')
            <p class="status-message-text rejected">
                Your registration has been rejected.<br>
                Please contact the administration office for further information.
            </p>
        @else
            <p class="status-message-text pending">
                Your registration has been successfully submitted!<br>
                Please wait for admin verification before proceeding to payment.
            </p>
        @endif

    </div>
</div>


</div>
</body>
</html>
