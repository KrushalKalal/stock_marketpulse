<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Terms & Conditions - Mock Trader</title>
    <link rel="icon" href="{{ asset('admin/img/favicon.jpg') }}" type="image/x-icon">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">Mock Trader</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="{{ route('privacy.policy') }}">Privacy Policy</a>
                    </li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('terms.and.conditions') }}">Terms &
                            Conditions</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container my-5">
        <h1 class="mb-4">{{ $terms->title }}</h1>

        @if ($terms)
            <div class="card shadow-sm p-4">
                {!! $terms->content !!}
            </div>
        @else
            <p class="text-muted">No terms and conditions found.</p>
        @endif
    </div>

    <!-- Footer -->
    <footer class="bg-light text-center py-3 mt-5 fixed-bottom">
        &copy; {{ date('Y') }} <strong>Mock Trader</strong>. All Rights Reserved.
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
