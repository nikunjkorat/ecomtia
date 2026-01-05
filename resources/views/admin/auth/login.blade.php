@extends('layouts.app')

@section('content')
    <div class="container mt-5 vh-100 d-flex align-items-center justify-content-center">

        <div class="col-md-6 col-lg-4">

            <div class="card shadow">

                <div class="card-body">

                    <h3 class="text-center mb-4">Admin Login</h3>

                    <form id="adminLoginForm" method="POST" action="{{ route('admin.login') }}">
                        @csrf

                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email') }}" autofocus>
                            <div class="invalid-feedback"> </div>
                        </div>

                        <div class="mb-3">
                            <label>Password</label>
                            <input type="password" name="password" class="form-control">
                            <div class="invalid-feedback"> </div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Login</button>

                    </form>

                    <p class="text-center mt-3">
                        No account?
                        <a href="{{ route('admin.register') }}">Register</a>
                    </p>

                </div>

            </div>

        </div>

    </div>
@endsection
