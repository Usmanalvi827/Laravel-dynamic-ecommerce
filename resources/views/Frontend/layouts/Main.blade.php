<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield("title")</title>

    <link rel="icon" href="{{ asset("Frontend/images/navlogo.png") }}">

    <!-- Font-Awesome-CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"
        integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- Slick Slider CDN CSS -->
    <!-- Slick CSS -->
    <link rel="stylesheet" type="text/css"
        href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.css" />

    <!-- Slick Theme (optional) -->
    <link rel="stylesheet" type="text/css"
        href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick-theme.min.css" />

        <link rel="stylesheet" href="{{ asset("Frontend/css/asgard-trial-wide-style.css") }}" />
    <link rel="stylesheet" href="{{ asset("Frontend/css/AsgardTrial-WideRegular.ttf") }}" />
    <link rel="stylesheet" href="{{ asset("Frontend/css/bootstrap.min.css") }}" />
    <link rel="stylesheet" href="{{ asset("Frontend/css/style.css") }}" />
    <link rel="stylesheet" href="{{ asset("Frontend/css/responsive.css") }}" />
</head>

<body>


{{-- Header File Include --}}
@include("Frontend.layouts.Header")

 @yield('content')

{{-- Footer File Include --}}
@include("Frontend.layouts.Footer")


</body>

<!-- jQuery (Make sure it's before Slick JS) -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- Slick JS -->
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.js"></script>

<script src="{{ asset("Frontend/js/bootstrap.min.js") }}"></script>
<script src="{{ asset("Frontend/js/script.js") }}"></script>

</html>
