<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Karay University - Signup</title>
    <link rel="stylesheet" href="{{ asset('asset/css/register.css') }}">
</head>
<body>
<div class="signup-container">

    {{-- Left: Logo --}}
    <div class="left-side">
        <img src="{{ asset('asset/images/logo univ.png') }}" alt="Karay University Logo" class="logo">
    </div>

    {{-- Right: Signup Form --}}
    <div class="right-side">
        <div class="signup-wrapper">

            <div class="signup-header">
                <h1>SIGNUP</h1>
            </div>

            <div class="divider"></div>

            <form method="POST" action="{{ route('register') }}" class="signup-form">
                @csrf

                {{-- Name --}}
                <div class="form-group">
                    <input
                        type="text"
                        name="nama_lengkap"
                        placeholder="Name"
                        value="{{ old('nama_lengkap') }}"
                        required
                        class="input-field"
                    >
                </div>

                {{-- Email --}}
                <div class="form-group">
                    <input
                        type="email"
                        name="email"
                        placeholder="Email"
                        value="{{ old('email') }}"
                        required
                        class="input-field"
                    >
                </div>

                {{-- Password --}}
                <div class="form-group password-group">
                    <input
                        id="password"
                        type="password"
                        name="password"
                        placeholder="Password"
                        required
                        class="input-field"
                    >
                    <button type="button" class="toggle-password" data-target="password">
                        👁️
                    </button>
                </div>

                {{-- Confirm Password --}}
                <div class="form-group password-group">
                    <input
                        id="password_confirmation"
                        type="password"
                        name="password_confirmation"
                        placeholder="Confirm Password"
                        required
                        class="input-field"
                    >
                    <button type="button" class="toggle-password" data-target="password_confirmation">
                        👁️
                    </button>
                </div>

                {{-- Error messages (optional tapi penting) --}}
                @if ($errors->any())
                    <ul class="error-list">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                @endif

                <div class="btn-wrapper">
                    <button type="submit" class="btn-signup">
                        SIGNUP
                    </button>
                </div>
            </form>

        </div>
    </div>

</div>

<script>
    // Toggle show/hide password
    document.querySelectorAll('.toggle-password').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const targetId = this.getAttribute('data-target');
            const input = document.getElementById(targetId);

            if (input.type === 'password') {
                input.type = 'text';
                this.textContent = '🙈';
            } else {
                input.type = 'password';
                this.textContent = '👁️';
            }
        });
    });
</script>
</body>
</html>
