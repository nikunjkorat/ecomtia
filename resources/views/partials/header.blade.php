<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ url('/') }}">
            <img src="{{ asset('images/logo.png') }}" alt="Ecomtia" height="40" class="d-inline-block align-text-top">
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="#features">Features</a></li>
                <li class="nav-item"><a class="nav-link" href="#testimonials">Reviews</a></li>
                <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
                <li class="nav-item mt-2 mt-lg-0">
                    <a class="btn btn-outline-light w-lg-auto" href="/customer/login">Customer</a>
                </li>
                <li class="nav-item mt-2 mt-lg-0 ms-lg-2">
                    <a class="btn btn-primary w-lg-auto" href="{{ route('admin.login') }}">Admin</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
