@extends('layouts.app')

@section('content')
    <div class="container mt-5 vh-100 d-flex align-items-center justify-content-center">

        <div class="col-md-6 col-lg-4">

            <div class="card shadow">

                <div class="card-body">

                    <h3 class="text-center mb-4">Admin Registration</h3>

                    <form id="adminRegisterForm" method="POST" action="{{ route('admin.register') }}">
                        @csrf

                        {{-- Name --}}

                        <div class="mb-3">
                            <label>Name</label>
                            <input type="text" name="name" class="form-control" value="{{ old('name') }}">

                            <div class="invalid-feedback">
                            </div>

                        </div>

                        {{-- Email --}}

                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" name="email" value="{{ old('email') }}" class="form-control">

                            <div class="invalid-feedback">
                            </div>

                        </div>

                        {{-- Password --}}

                        <div class="mb-3">
                            <label>Password</label>
                            <input type="password" name="password" class="form-control">

                            <div class="invalid-feedback">
                            </div>

                        </div>

                        {{-- Confirm Password --}}

                        <div class="mb-3">
                            <label>Confirm Password</label>
                            <input type="password" name="password_confirmation" class="form-control">

                            <div class="invalid-feedback">
                            </div>

                        </div>

                        <button type="submit" class="btn btn-primary w-100">Register</button>

                    </form>

                    <p class="text-center mt-3">
                        Already registered?
                        <a href="{{ route('admin.login') }}">Login</a>
                    </p>

                </div>

            </div>

        </div>

    </div>
@endsection
