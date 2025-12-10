<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payment Confirmation</title>

    {{-- Bootstrap CSS --}}
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    {{-- Custom CSS (override Bootstrap bila perlu) --}}
    <link rel="stylesheet" href="{{ asset('asset/css/payment.css') }}">
</head>
<body>

<div class="page-wrapper">
    <div class="container">

        {{-- TOP HEADER --}}
        <div class="header-box d-flex align-items-center flex-wrap">
            <img src="{{ asset('asset/images/logo univ.png') }}" alt="Logo" class="logo me-3">
            <h1 class="header-title mb-0">PAYMENT CONFIRMATION</h1>
        </div>

        {{-- MAIN INFO SECTION --}}
        <div class="payment-info-section row">
            <div class="info-left col-md-8">

                {{-- MAJOR ROW --}}
                <div class="info-row">
                    <span class="label">MAJOR</span>
                    <span class="colon">:</span>
                    <span class="value">
                        {{ $application->major->name ?? '-' }}
                    </span>
                </div>

                <div class="info-row">
                    <span class="label">TOTAL AMOUNT TO BE PAID</span>
                    <span class="colon">:</span>
                    <span class="value">
                        {{ $payment ? 'Rp '.number_format($payment->amount, 0, ',', '.').',-' : '-' }}
                    </span>
                </div>

                <div class="info-row">
                    <span class="label">BANK NAME</span>
                    <span class="colon">:</span>
                    <span class="value">{{ $payment->bank_name ?? '-' }}</span>
                </div>

                <div class="info-row">
                    <span class="label">ACCOUNT NUMBER</span>
                    <span class="colon">:</span>
                    <span class="value">{{ $payment->university_account_number ?? '-' }}</span>
                </div>

                <div class="info-row">
                    <span class="label">ACCOUNT HOLDER NAME</span>
                    <span class="colon">:</span>
                    <span class="value">{{ $payment->university_account_holder ?? '-' }}</span>
                </div>

                <div class="info-row">
                    <span class="label">DEADLINE PAYMENT</span>
                    <span class="colon">:</span>
                    <span class="value">{{ $payment->deadline ?? '-' }}</span>
                </div>
            </div>

            <div class="info-right col-md-4 d-flex flex-column align-items-center justify-content-center">
                <span class="status-title text-center">PAYMENT<br>STATUS</span>
                <div class="status-box status-{{ $payment->status ?? 'pending'}} mt-2">
                    {{ strtoupper($payment->status ?? 'PENDING') }}
                </div>
            </div>
        </div>

        <div class="divider"></div>

        {{-- FORM / DETAIL SECTION --}}
        <div class="form-section">

            @if(session('success'))
                <div class="alert success mb-3">{{ session('success') }}</div>
            @endif

            @if($errors->any())
                <div class="alert error mb-3">
                    @foreach($errors->all() as $e)
                        <div>{{ $e }}</div>
                    @endforeach
                </div>
            @endif

            {{-- JIKA BELUM ADA PAYMENT (belum approved) --}}
            @if(!$payment)
                <div class="alert error text-center fs-6 py-3">
                    Your registration has not been approved yet.<br>
                    Please wait for admin approval before making a payment.
                </div>

            @else
                @php
                    $isDeadlinePassed = now()->greaterThan($payment->deadline);
                    // dianggap sudah submit kalau 3 kolom ini terisi
                    $hasSubmitted = $payment->payer_account_number && $payment->payer_account_name && $payment->receipt_path;
                @endphp

                @if($isDeadlinePassed && $payment->status !== 'rejected' && $payment->status !== 'verified')
                    {{-- DEADLINE SUDAH LEWAT dan tidak dalam status rejected --}}
                    <div class="alert error text-center fs-6 py-3">
                        ⚠ Your payment deadline has passed.<br>
                        Please contact the administration for assistance.
                    </div>

                @else

                    {{-- ====== SELALU TAMPILKAN DETAIL JIKA SUDAH PERNAH SUBMIT ====== --}}
                    @if($hasSubmitted)
                        <div class="submitted-section">

                            <h2 class="submitted-title">PAYMENT SUBMISSION DETAILS</h2>

                            <div class="submitted-info">

                                <div class="submitted-row">
                                    <span class="submitted-label">Payer Account Number</span>
                                    <span class="submitted-value">{{ $payment->payer_account_number }}</span>
                                </div>

                                <div class="submitted-row">
                                    <span class="submitted-label">Payer Account Name</span>
                                    <span class="submitted-value">{{ $payment->payer_account_name }}</span>
                                </div>

                                <div class="submitted-row">
                                    <span class="submitted-label">Payment Date</span>
                                    <span class="submitted-value">{{ $payment->payment_date }}</span>
                                </div>

                                <div class="submitted-row">
                                    <span class="submitted-label">Receipt</span>
                                    <a href="{{ asset('storage/' . $payment->receipt_path) }}"
                                       target="_blank" class="view-file-btn btn btn-sm btn-outline-dark">
                                        VIEW RECEIPT
                                    </a>
                                </div>
                            </div>

                            {{-- PESAN SESUAI STATUS PEMBAYARAN --}}
                            @if($payment->status === 'verified')
                                <div class="alert success mt-3">
                                    Congratulations! Your payment has been verified.  
                                    Thank you for choosing to be part of Karay University.
                                </div>

                            @elseif($payment->status === 'rejected')
                                <div class="alert error mt-3">
                                    Your payment has been rejected. Please review your information
                                    and submit a new payment confirmation.
                                </div>

                                {{-- TOMBOL UNTUK MENAMPILKAN FORM RESUBMIT --}}
                                <div class="text-center mt-3">
                                    <button type="button"
                                            class="btn btn-outline-light px-4"
                                            onclick="showResubmitForm()">
                                        RESUBMIT PAYMENT
                                    </button>
                                </div>

                            @else
                                <div class="alert success mt-3">
                                    Your payment confirmation has been submitted.  
                                    Please wait for admin verification.
                                </div>
                            @endif

                        </div>
                    @endif

                    {{-- ====== FORM KONFIRMASI ======
                         - MUNCUL JIKA BELUM PERNAH SUBMIT
                         - ATAU STATUS = REJECTED (DITAMPILKAN SETELAH KLIK TOMBOL) --}}
                    @php
                        $showFormInitially = !$hasSubmitted && $payment->status !== 'rejected';
                        $formWrapperStyle = $showFormInitially ? '' : 'display:none;';
                    @endphp

                    @if(!$hasSubmitted || $payment->status === 'rejected')
                        <div id="resubmit-form-wrapper" style="{{ $formWrapperStyle }}">

                            <div id="deadline-expired-message" class="mb-3" style="display:none;">
                                ⚠ Payment time is over. Please refresh this page.  
                                If the problem persists, contact administration.
                            </div>

                            <form action="{{ route('payment.submit') }}" method="POST" enctype="multipart/form-data" class="payment-form">
                                @csrf

                                <div class="form-row row g-3">
                                    <div class="col-md-4">
                                        <input type="text" name="payer_account_number" placeholder="Account Number..."
                                               value="{{ old('payer_account_number', $payment->payer_account_number ?? '') }}"
                                               required class="form-control">
                                    </div>
                                    <div class="col-md-4">
                                        <input type="text" name="payer_account_name" placeholder="Account Holder Name..."
                                               value="{{ old('payer_account_name', $payment->payer_account_name ?? '') }}"
                                               required class="form-control">
                                    </div>
                                    <div class="col-md-4">
                                        <input type="date" name="payment_date"
                                               value="{{ old('payment_date', $payment->payment_date ?? '') }}"
                                               required class="date-input form-control">
                                    </div>
                                </div>

                                <div class="form-row mt-3">
                                    <span class="file-hint d-block mb-2">Photo of Transfer Receipt</span>
                                    <input type="file" name="receipt" class="form-control" required>
                                </div>

                                <div class="submit-wrapper d-flex justify-content-center mt-4">
                                    <button type="submit" class="btn-submit btn btn-light px-4">
                                        {{ $payment->status === 'rejected' ? 'RESUBMIT CONFIRMATION' : 'SUBMIT CONFIRMATION' }}
                                    </button>
                                </div>
                            </form>
                        </div>
                    @endif

                @endif
            @endif

        </div>{{-- /.form-section --}}

    </div>{{-- /.container --}}
</div>{{-- /.page-wrapper --}}

{{-- ============= TOGGLE RESUBMIT FORM SCRIPT ============= --}}
<script>
    function showResubmitForm() {
        const wrapper = document.getElementById('resubmit-form-wrapper');
        if (wrapper) {
            wrapper.style.display = 'block';
            wrapper.scrollIntoView({ behavior: 'smooth' });
        }
    }
</script>

{{-- ============= COUNTDOWN SCRIPT ============= --}}
@if($payment ?? false)
    @php
        // pastikan variabel ada untuk script
        $isDeadlinePassed = $isDeadlinePassed ?? now()->greaterThan($payment->deadline);
    @endphp

    @if(!$isDeadlinePassed)
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const deadlineString = "{{ $payment->deadline }}T23:59:59";
                const countdownEl = document.getElementById('countdown');
                const formEl = document.querySelector('.payment-form');
                const submitBtn = document.querySelector('.btn-submit');
                const expiredMsg = document.getElementById('deadline-expired-message');

                function updateCountdown() {
                    const now = new Date();
                    const deadline = new Date(deadlineString);
                    const diff = deadline - now;

                    if (diff <= 0) {
                        if (countdownEl) countdownEl.textContent = "00:00:00";

                        if (submitBtn) {
                            submitBtn.disabled = true;
                            submitBtn.classList.add('btn-disabled');
                            submitBtn.textContent = "DEADLINE PASSED";
                        }

                        if (expiredMsg) {
                            expiredMsg.style.display = 'block';
                        }

                        if (formEl) {
                            formEl.querySelectorAll('input').forEach(el => el.disabled = true);
                        }

                        clearInterval(timerId);
                        return;
                    }

                    const totalSeconds = Math.floor(diff / 1000);
                    const hours = String(Math.floor(totalSeconds / 3600)).padStart(2, '0');
                    const minutes = String(Math.floor((totalSeconds % 3600) / 60)).padStart(2, '0');
                    const seconds = String(totalSeconds % 60).padStart(2, '0');

                    if (countdownEl) {
                        countdownEl.textContent = `${hours}:${minutes}:${seconds}`;
                    }
                }

                const timerId = setInterval(updateCountdown, 1000);
                updateCountdown();
            });
        </script>
    @endif
@endif

</body>
</html>
