@extends('layouts.app')

@section('content')
<nav class="navbar navbar-light bg-light">
    <div class="container">
        <span class="navbar-brand">Customer Dashboard</span>
        <form method="POST" action="{{ route('customer.logout') }}">
            @csrf
            <button class="btn btn-outline-danger btn-sm">Logout</button>
        </form>
    </div>
</nav>

<div class="container py-5">
    <h2 class="mb-4">Welcome 👋</h2>

    <div class="row g-4">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5>Browse Products</h5>
                    <p>Explore available products</p>
                    <a href="#" class="btn btn-success btn-sm">View Products</a>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5>Profile</h5>
                    <p>Manage your account</p>
                    <a href="#" class="btn btn-success btn-sm">Edit Profile</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
