<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Sign In | Dashboard</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <!-- Google Fonts & Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries -->
    <link href="{{ asset('Backend/lib/owlcarousel/assets/owl.carousel.min.css') }}" rel="stylesheet">
    <link href="{{ asset('Backend/lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css') }}" rel="stylesheet">

    <!-- Bootstrap & Custom Styles -->
    <link href="{{ asset('Backend/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('Backend/css/style.css') }}" rel="stylesheet">
</head>

<body>
    <div class="container-xxl position-relative bg-white d-flex p-0">

        <!-- Login Start -->
        <div class="container-fluid">
            <div class="row h-100 align-items-center justify-content-center" style="min-height: 100vh;">
                <div class="col-12 col-sm-8 col-md-6 col-lg-5 col-xl-4">
                    <div class="bg-light rounded p-4 p-sm-5 my-4 mx-3 shadow">
                        @if (session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif
                        <div class="d-flex align-items-center justify-content-center mb-4">
                            <h3 class="text-primary"><i class="fa fa-user-circle me-2"></i>Sign Up Page</h3>
                        </div>
                        <form action="{{ route('admin.registerPost') }}" method="POST">
                            @csrf
                            <div class="form-floating mb-3">
                                <input type="username" name="username" class="form-control" id="username"
                                    placeholder="User Name" required>
                                <label for="username">User Name</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input type="email" name="email" class="form-control" id="floatingEmail"
                                    placeholder="name@example.com" required>
                                <label for="floatingEmail">Email address</label>
                            </div>
                            <div class="form-floating mb-4">
                                <input type="password" name="password" class="form-control" id="floatingPassword"
                                    placeholder="Password" required>
                                <label for="floatingPassword">Password</label>
                            </div>
                            <button type="submit" class="btn btn-primary py-3 w-100 mb-3">Sign In</button>
                        </form>
                        <p class="text-center mb-0 small">Already Signup <a href="{{ route('admin.login') }}">Login</a>
                        </p>
                        {{-- <br/> --}}
                        <p class="text-center mb-0 small">© {{ date('Y') }} Admin Dashboard. All rights reserved.
                        </p>
                    </div>
                </div>
            </div>
        </div>
        <!-- Login End -->
    </div>

    <!-- Scripts -->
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
