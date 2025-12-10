<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Karay University</title>
    <link rel="stylesheet" href="{{ asset('asset/css/landing.css') }}">
</head>
<body>
    <div class="container">

        <div class="left-section">
            <h1>Advancing Knowledge,<br>Shaping Future Leaders</h1>
        </div>

        <div class="right-section">
            <img src="{{ asset('asset/images/logo univ.png') }}" alt="Karay University Logo" class="logo">
        </div>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // fade in saat page masuk
            document.body.classList.add('page-loaded');

            // tunggu 1.2 detik untuk memperlihatkan landing page
            setTimeout(function () {

                // mulai animasi slide ke kiri
                document.body.classList.add('slide-left');

                // tunggu animasi selesai dulu sebelum redirect (1 detik)
                setTimeout(function () {
                    window.location.href = "{{ url('/login') }}";
                }, 1000);

            }, 1200);
        });
    </script>

</body>
</html>
