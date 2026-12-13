<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SellerHQ - Advert Listing</title>
    
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="/bootstrap/css/bootstrap.min.css">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="/bootstrap-icons/font/bootstrap-icons.css">
    
    <!-- Animate CSS -->
    <link rel="stylesheet" href="/css/animate.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="index.html">
                <i class="bi bi-shop fs-4"></i> SellerHQ
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="/">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="ads.html">Advertisements</a>
                    </li>
                </ul>
                <div class="d-flex gap-2 align-items-center">

                @guest
                    <a href="login.html" class="custom-btn custom-btn-outline"><i class="bi bi-box-arrow-in-right"></i> Login</a>
                    <a href="register.html" class="custom-btn custom-btn-outline"><i class="bi bi-person-plus"></i> Register</a>
                @endguest

                    <a href="create-ad.html" class="custom-btn custom-btn-primary"><i class="bi bi-plus-circle"></i> Create Ad</a>
                @auth
                    <div class="dropdown ms-1">
                        <button class="custom-btn custom-btn-outline dropdown-toggle d-flex align-items-center gap-1" type="button" id="profileDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-person-circle"></i> Hello, Chidi
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0" aria-labelledby="profileDropdown">
                            <li><a class="dropdown-item py-2" href="profile.html"><i class="bi bi-person me-2 text-muted"></i>My Profile</a></li>
                            <li><a class="dropdown-item py-2" href="profile.html#active-ads"><i class="bi bi-card-list me-2 text-muted"></i>View My Ads</a></li>
                            <li><a class="dropdown-item py-2" href="profile.html#settings"><i class="bi bi-gear me-2 text-muted"></i>Settings</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="{{ route('logout') }}" method="post">
                                    @csrf
                                    <button class="custom-btn custom-btn-danger w-100">Log Out</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @endauth
                </div>
            </div>
        </div>
    </nav>

    @yield("contents")

    <!-- Fat Footer -->
    <footer class="footer mt-auto py-5 text-start">
        <div class="container">
            <div class="row gy-4">
                <div class="col-lg-4 col-md-6">
                    <h5 class="text-custom-primary fw-bold mb-3"><i class="bi bi-shop"></i> SellerHQ</h5>
                    <p class="text-muted small pe-md-4">Your ultimate destination for discovering great deals and selling items you no longer need. Fast, simple, and secure.</p>
                    <div class="d-flex gap-3 mt-3">
                        <a href="#" class="text-muted text-decoration-none"><i class="bi bi-facebook fs-5"></i></a>
                        <a href="#" class="text-muted text-decoration-none"><i class="bi bi-twitter-x fs-5"></i></a>
                        <a href="#" class="text-muted text-decoration-none"><i class="bi bi-instagram fs-5"></i></a>
                        <a href="#" class="text-muted text-decoration-none"><i class="bi bi-linkedin fs-5"></i></a>
                    </div>
                </div>
                <div class="col-lg-2 col-md-6">
                    <h6 class="fw-bold mb-3">Quick Links</h6>
                    <ul class="list-unstyled text-muted small">
                        <li class="mb-2"><a href="index.html" class="text-decoration-none text-muted">Home</a></li>
                        <li class="mb-2"><a href="ads.html" class="text-decoration-none text-muted">Browse Ads</a></li>
                        <li class="mb-2"><a href="create-ad.html" class="text-decoration-none text-muted">Post an Ad</a></li>
                        <li class="mb-2"><a href="profile.html" class="text-decoration-none text-muted">My Profile</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h6 class="fw-bold mb-3">Categories</h6>
                    <ul class="list-unstyled text-muted small">
                        <li class="mb-2"><a href="#" class="text-decoration-none text-muted">Electronics</a></li>
                        <li class="mb-2"><a href="#" class="text-decoration-none text-muted">Vehicles</a></li>
                        <li class="mb-2"><a href="#" class="text-decoration-none text-muted">Property</a></li>
                        <li class="mb-2"><a href="#" class="text-decoration-none text-muted">Services</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h6 class="fw-bold mb-3">Contact Us</h6>
                    <ul class="list-unstyled text-muted small">
                        <li class="mb-2"><i class="bi bi-geo-alt me-2 text-custom-primary"></i> 123 Market Street, NY</li>
                        <li class="mb-2"><i class="bi bi-envelope me-2 text-custom-primary"></i> support@sellerhq.com</li>
                        <li class="mb-2"><i class="bi bi-telephone me-2 text-custom-primary"></i> +234 803 123 4567</li>
                    </ul>
                </div>
            </div>
            <hr class="my-4 text-muted border-secondary">
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start">
                    <p class="text-muted small mb-0">&copy; 2026 SellerHQ. All rights reserved.</p>
                </div>
                <div class="col-md-6 text-center text-md-end mt-3 mt-md-0">
                    <a href="#" class="text-muted small text-decoration-none me-3">Privacy Policy</a>
                    <a href="#" class="text-muted small text-decoration-none">Terms of Service</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS Bundle -->
    <script src="/bootstrap/js/bootstrap.bundle.min.js"></script>
    
</body>
</html>
