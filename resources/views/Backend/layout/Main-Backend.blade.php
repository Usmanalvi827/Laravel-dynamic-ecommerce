<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>@yield('title', 'Dashboard')</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <!-- Google Fonts + Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css">

    <!-- External Libraries -->
    <link rel="stylesheet" href="{{ asset('Backend/lib/owlcarousel/assets/owl.carousel.min.css') }}">
    <link rel="stylesheet" href="{{ asset('Backend/lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css') }}">

    <!-- Bootstrap + Custom Styles -->
    <link rel="stylesheet" href="{{ asset('Backend/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('Backend/css/style.css') }}">
</head>
<body>


    {{-- Page Content --}}
    <div class="content">
        @include('Backend.layout.Header') {{-- Top Navbar --}}
        @yield('content')
    {{-- Footer --}}
@if (!isset($hideFooter))
    @include('Backend.layout.Footer')
@endif

    </div>

    {{-- Back to top --}}
    <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>

    {{-- JS Scripts --}}
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('Backend/lib/chart/chart.min.js') }}"></script>
    <script src="{{ asset('Backend/lib/easing/easing.min.js') }}"></script>
    <script src="{{ asset('Backend/lib/waypoints/waypoints.min.js') }}"></script>
    <script src="{{ asset('Backend/lib/owlcarousel/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('Backend/lib/tempusdominus/js/moment.min.js') }}"></script>
    <script src="{{ asset('Backend/lib/tempusdominus/js/tempusdominus-bootstrap-4.min.js') }}"></script>
    <script src="{{ asset('Backend/js/main.js') }}"></script>
</body>
</html>
