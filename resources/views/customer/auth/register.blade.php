@extends('layouts.app')

@section('content')
<div class="container mt-5 vh-100 d-flex align-items-center justify-content-center">
    <div class="col-md-4">
        <div class="card shadow">
            <div class="card-body">
                <h3 class="text-center mb-4">Customer Registration</h3>

                <form method="POST" action="{{ route('customer.register') }}">
                    @csrf

                    <div class="mb-3">
                        <label>Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Confirm Password</label>
                        <input type="password" name="password_confirmation" class="form-control" required>
                    </div>

                    <button class="btn btn-success w-100">Register</button>
                </form>

                <p class="text-center mt-3">
                    Already have an account?
                    <a href="{{ route('customer.login') }}">Login</a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
