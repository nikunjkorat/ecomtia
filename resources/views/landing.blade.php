@extends('layouts.app')

@section('content')

{{-- HEADER / NAVBAR --}}
@include('partials/header')

{{-- HERO SECTION --}}
<section class="hero text-center">
    <div class="container">
        <h1 class="display-4 fw-bold">Powerful Laravel E-Commerce Backend</h1>
        <p class="lead mt-3">
            Secure multi-auth, real-time updates, and lightning-fast bulk product imports.
        </p>
        <div class="mt-4">
            <a href="/customer/login" class="btn btn-light btn-lg me-2">Get Started</a>
            <a href="#features" class="btn btn-outline-light btn-lg">Learn More</a>
        </div>
    </div>
</section>

{{-- FEATURES --}}
<section id="features" class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Core Features</h2>
            <p class="text-muted">Built to handle scale, security, and performance</p>
        </div>
        <div class="row g-4">
            <div class="col-md-4 text-center">
                <div class="feature-icon mb-3">🔐</div>
                <h5>Multi-Authentication</h5>
                <p class="text-muted">Separate admin and customer login with guard-based security.</p>
            </div>
            <div class="col-md-4 text-center">
                <div class="feature-icon mb-3">⚡</div>
                <h5>Real-Time Presence</h5>
                <p class="text-muted">Live online/offline status using WebSockets and presence channels.</p>
            </div>
            <div class="col-md-4 text-center">
                <div class="feature-icon mb-3">📦</div>
                <h5>Bulk Product Import</h5>
                <p class="text-muted">Queue-powered CSV imports handling 100k+ products efficiently.</p>
            </div>
        </div>
    </div>
</section>

{{-- TESTIMONIALS --}}
<section id="testimonials" class="testimonial py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">What Users Say</h2>
            <p class="text-muted">Trusted by developers and admins</p>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <p class="card-text">
                            “The bulk import is blazing fast. Handled 80k products without a hiccup.”
                        </p>
                        <h6 class="fw-bold mb-0">— Admin User</h6>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <p class="card-text">
                            “Clean structure and real-time updates make this system a joy to use.”
                        </p>
                        <h6 class="fw-bold mb-0">— Product Manager</h6>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <p class="card-text">
                            “Perfect example of how Laravel should be used for scalable systems.”
                        </p>
                        <h6 class="fw-bold mb-0">— Senior Developer</h6>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- CALL TO ACTION --}}
<section class="py-5 bg-primary text-white text-center">
    <div class="container">
        <h2 class="fw-bold">Ready to Explore the System?</h2>
        <p class="lead mt-2">Login as admin or customer and experience the workflow.</p>
        <a href="/customer/login" class="btn btn-light btn-lg mt-3">Start Now</a>
    </div>
</section>

{{-- FOOTER --}}
@include('partials/footer')

@endsection
