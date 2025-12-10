<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Karay University - Login</title>
    <link rel="stylesheet" href="{{ asset('asset/css/login.css') }}">
</head>
<body>
<div class="login-container">

    {{-- Left: Logo --}}
    <div class="left-side">
        <img src="{{ asset('asset/images/logo univ.png') }}" alt="Karay University Logo" class="logo">
    </div>

    {{-- Right: Login Form --}}
    <div class="right-side">
        <div class="login-wrapper">

            <div class="login-header">
                <h1>LOGIN</h1>

                <a href="{{ url('/status') }}" class="status-btn">
                    CHECK YOUR STATUS
                </a>
            </div>

            <div class="divider"></div>

            {{-- Success message (after register / logout) --}}
            @if (session('success'))
                <div class="alert success">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Error messages (login / verification) --}}
            @if ($errors->any())
                <div class="alert error">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="login-form">
                @csrf

                {{-- Email --}}
                <div class="form-group">
                    <label for="email">Email</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autocomplete="email"
                    >
                </div>

                {{-- Password + eye icon --}}
                <div class="form-group password-group">
                    <label for="password">Password</label>

                    <input
                        id="password"
                        type="password"
                        name="password"
                        required
                        autocomplete="current-password"
                        class="input-password"
                    >

                    <button type="button" class="toggle-password" data-target="password">
                        👁️
                    </button>
                </div>

                <p class="signup-text">
                    Don't have an Account?
                    <a href="{{ url('/register') }}" class="signup-link">SIGNUP HERE</a>
                </p>

                <div class="btn-wrapper">
                    <button type="submit" class="btn-login">
                        LOGIN
                    </button>
                </div>
            </form>

        </div>
    </div>

</div>

<script>
    // show/hide password
    document.querySelectorAll('.toggle-password').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const inputId = btn.getAttribute('data-target');
            const input = document.getElementById(inputId);

            if (input.type === 'password') {
                input.type = 'text';
                btn.textContent = '🙈';
            } else {
                input.type = 'password';
                btn.textContent = '👁️';
            }
        });
    });
</script>

</body>
</html>
