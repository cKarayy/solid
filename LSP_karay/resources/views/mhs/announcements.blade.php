<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Announcements - Karay University</title>

    {{-- Bootstrap (sedikit bantuan layout & font) --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Custom CSS --}}
    <link rel="stylesheet" href="{{ asset('asset/css/announcements.css') }}">
</head>
<body>

<div class="page-wrapper">

    {{-- TOP HEADER --}}
    <div class="header-box">
        <img src="{{ asset('asset/images/logo univ.png') }}" alt="Logo" class="logo">
        <h1 class="header-title">ANNOUNCEMENTS</h1>
    </div>

    {{-- LIST ANNOUNCEMENTS --}}
    <div class="cards-wrapper container">

        @if($announcements->isEmpty())
            <p class="empty-text text-center">No announcements available at the moment.</p>
        @else
            @foreach($announcements as $a)
                <article class="announcement-card">
                    <div class="card-header-top">
                        <h2 class="card-title">{{ $a->title }}</h2>
                        <span class="card-date">
                            {{ $a->published_at ? $a->published_at->format('d M Y') : '' }}
                        </span>
                    </div>

                    <div class="card-body">
                        <p class="card-content">{!! nl2br(e($a->content)) !!}</p>
                    </div>
                </article>
            @endforeach
        @endif

    </div>

</div>

</body>
</html>
