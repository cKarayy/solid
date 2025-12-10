<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Check Status - Karay University</title>
    <link rel="stylesheet" href="{{ asset('asset/css/status.css') }}">
</head>
<body>
<div class="status-container">

    {{-- Left: Logo --}}
    <div class="left-side">
        <img src="{{ asset('asset/images/logo univ.png') }}" alt="Karay University Logo" class="logo">
    </div>

    {{-- Right: Status Panel --}}
    <div class="right-side">
        <div class="status-wrapper">

            <h1 class="status-title">STATUS</h1>
            <div class="divider"></div>

            {{-- Error message --}}
            @if ($errors->any())
                <div class="alert error">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            {{-- Form: enter email --}}
            <form method="POST" action="{{ route('status.check') }}" class="status-form">
                @csrf
                <div class="form-group">
                    <input
                        type="email"
                        name="email"
                        placeholder="Insert your Email"
                        value="{{ old('email') }}"
                        required
                    >
                </div>
                <div class="btn-wrapper">
                    <button type="submit" class="btn-check">CHECK STATUS</button>
                </div>
            </form>

            @isset($mahasiswa)
                {{-- Info boxes --}}
                <div class="info-boxes">
                    <div class="info-item">
                        <span class="label">Email</span>
                        <span class="value">{{ $mahasiswa->email }}</span>
                    </div>
                </div>

                {{-- Status message --}}
                @php
                    $status = $mahasiswa->status_verifikasi ?? 'pending';
                @endphp

                <div class="status-message">
                    @if ($status === 'verified')
                         <h2 class="status-big status-success">VERIFIED!</h2>
                        <p class="status-sub status-success">
                            Your account has been verified. You may now continue to create your student registration account and proceed to login.
                        </p>

                        {{-- TOMBOL GO TO LOGIN (MUNCUL HANYA JIKA VERIFIED) --}}
                        <div class="btn-wrapper" style="margin-top: 1.2rem;">
                            <a href="/login" class="verified-btn">GO TO LOGIN</a>
                        </div>
                    @elseif ($status === 'rejected')
                        <h2 class="status-big status-rejected">REJECTED</h2>
                        <p class="status-sub status-rejected">
                            Your account has been rejected. Please contact the admission office for more information.
                        </p>
                    @else
                        <h2 class="status-big status-pending">STILL IN PROCESS!</h2>
                        <p class="status-sub status-pending">
                            Verification pending! Please check back shortly.
                        </p>
                    @endif
                </div>
            @endisset

        </div>
    </div>

</div>
</body>
</html>
