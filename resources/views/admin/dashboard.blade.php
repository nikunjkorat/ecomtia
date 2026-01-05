@extends('admin.layouts.app')

@section('content')

<div class="container py-5">
    <h2 class="mb-4">Welcome, Admin 👋</h2>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5>Products</h5>
                    <p>Manage products and bulk imports</p>
                    <a href="#" class="btn btn-primary btn-sm">Manage</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5>Online Users</h5>
                    <p>Real-time presence tracking</p>
                    <a href="#" class="btn btn-primary btn-sm">View</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5>Imports</h5>
                    <p>Queued CSV/Excel imports</p>
                    <a href="#" class="btn btn-primary btn-sm">Import</a>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
