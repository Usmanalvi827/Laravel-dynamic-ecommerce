<div class="container-xxl position-relative bg-white d-flex p-0">

    <!-- Sidebar Start -->
    <div class="sidebar pe-4 pb-3">
        <nav class="navbar bg-light navbar-light">
            <a href="{{ route('admin.dashboard') }}" class="navbar-brand mx-4 mb-3">
                <h3 class="text-primary"><i class="fa fa-hashtag me-2"></i>DashBoard</h3>
            </a>
            <div class="navbar-nav w-100">

                <!-- Dashboard -->
                <a href="{{ route('admin.dashboard') }}" class="nav-item nav-link active">
                    <i class="fa fa-tachometer-alt me-2"></i>Dashboard
                </a>

                <!-- Banner Dropdown -->
                <div class="nav-item dropdown">
                    <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                        <i class="fa fa-image me-2"></i>Banners
                    </a>
                    <div class="dropdown-menu bg-transparent border-0">
                        <a href="{{ route('admin.bannerform') }}" class="dropdown-item">Add Banner</a>
                        <a href="{{ route('admin.bannerdisplaydata') }}" class="dropdown-item">Banner Listing</a>
                    </div>
                </div>

                <!-- Product Dropdown -->
                <div class="nav-item dropdown">
                    <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                        <i class="fa fa-box-open me-2"></i>Products
                    </a>
                    <div class="dropdown-menu bg-transparent border-0">
                        <a href="{{ route('productform') }}" class="dropdown-item">Add Product</a>
                        <a href="{{ route('producttable') }}" class="dropdown-item">Product Listing</a>
                    </div>
                </div>

                <!-- Testimonials Dropdown -->
                <div class="nav-item dropdown">
                    <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                        <i class="fa fa-comment me-2"></i>Testimonials
                    </a>
                    <div class="dropdown-menu bg-transparent border-0">
                        <a href="{{ route('testiform') }}" class="dropdown-item">Add Testimonial</a>
                        <a href="{{ route('testilisting') }}" class="dropdown-item">Testimonial Listing</a>
                    </div>
                </div>

                <!-- ✅ Direct Link to Settings Listing -->
                <div class="nav-item">
                    <a href="{{ route('admin.settingsTable') }}" class="nav-link">
                        <i class="fa fa-cogs me-2"></i>General Settings
                    </a>
                </div>


                <!-- ✅ Single Content Link (No Dropdown) -->
                <div class="nav-item">
                    <a href="{{ route('admin.pagesbannerlisting') }}" class="nav-link">
                        <i class="fa fa-image me-2"></i>Page Banners
                    </a>
                </div>


                <!-- Single Content Link -->
                <div class="nav-item">
                    <a href="{{ route('admin.contentdisplaydata') }}" class="nav-link">
                        <i class="fa fa-file-alt me-2"></i>Content Listing
                    </a>
                </div>

               {{-- Orders --}}
<div class="nav-item">
    <a href="{{ route('orderlisting') }}" class="nav-link">
        <i class="fa fa-shopping-cart me-2"></i>Orders
    </a>
</div>


                {{-- Reviews --}}
                <div class="nav-item">
                    <a href="{{ route('admin.reviews') }}" class="nav-link">
                        <i class="fa fa-star me-2"></i>Reviews
                    </a>
                </div>

                {{-- Contact-Us --}}
                <div class="nav-item">
                    <a href="{{ route('admin.contact-list') }}" class="nav-link">
                        <i class="fa fa-envelope me-2"></i>Inquiry
                    </a>
                </div>

                <!-- Logout -->
                <a href="{{ route('admin.login') }}" class="nav-item nav-link">
                    <i class="fa fa-sign-in-alt me-2"></i>Logout
                </a>

            </div>
        </nav>
    </div>
    <!-- Sidebar End -->

</div>
