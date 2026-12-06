@extends('admin.adminleyout')

@section('title', 'Admin Dashboard')

@section('body')

<div class="container-fluid py-4">

    <!-- Dashboard Heading -->
    <div class="mb-4">
        <h3 class="fw-bold mb-1">Dashboard Overview</h3>
        <p class="text-muted mb-0">Welcome to your admin panel.</p>
    </div>

    <!-- Statistics Cards -->
    <div class="row g-4">

        <!-- Total Orders -->
        <div class="col-xl-4 col-md-6">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body p-4">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>
                            <p class="text-muted mb-2">Total Orders</p>
                            <h2 class="fw-bold mb-0">{{ $orders }}</h2>
                        </div>

                        <div class="bg-primary-subtle text-primary rounded-3 p-3">
                            <i class="bi bi-cart-check fs-2"></i>
                        </div>

                    </div>

                    <a href="{{ route('admin.orders.index') }}"
                       class="text-decoration-none small mt-3 d-inline-block">
                        View Orders <i class="bi bi-arrow-right"></i>
                    </a>

                </div>
            </div>
        </div>

       <!-- Total Reservations -->
<div class="col-xl-4 col-md-6">
    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body p-4">

            <div class="d-flex justify-content-between align-items-center">

                <div>
                    <p class="text-muted mb-2">Total Reservations</p>

                    <h2 class="fw-bold mb-0">
                        {{ $reservations }}
                    </h2>
                </div>

                <div class="bg-warning-subtle text-warning rounded-3 p-3">
                    <i class="bi bi-calendar-check fs-2"></i>
                </div>

            </div>

            <a href="{{ route('admin.reservations.index') }}"
               class="text-decoration-none small mt-3 d-inline-block">

                View Reservations
                <i class="bi bi-arrow-right"></i>

            </a>

        </div>
    </div>
</div>
        <!-- Dashboard Status -->
        <div class="col-xl-4 col-md-6">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body p-4">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>
                            <p class="text-muted mb-2">Admin Status</p>
                            <h4 class="fw-bold text-success mb-0">Active</h4>
                        </div>

                        <div class="bg-warning-subtle text-warning rounded-3 p-3">
                            <i class="bi bi-shield-check fs-2"></i>
                        </div>

                    </div>

                    <p class="text-muted small mt-3 mb-0">
                        Admin panel is running successfully.
                    </p>

                </div>
            </div>
        </div>

    </div>

    <!-- Quick Actions -->
    <div class="card border-0 shadow-sm rounded-3 mt-4">

        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">Quick Actions</h5>
        </div>

        <div class="card-body p-4">

            <div class="d-flex flex-wrap gap-3">

                <a href="{{ route('admin.orders.index') }}"
                   class="btn btn-primary">
                    <i class="bi bi-cart-check me-2"></i>
                    Manage Orders
                </a>

                <a href="{{ route('admin.contacts.index') }}"
                   class="btn btn-success">
                    <i class="bi bi-envelope me-2"></i>
                    Manage Contacts
                </a>

                <a href="{{ route('admin.contacts.index') }}"
                   class="btn btn-success">
                    <i class="bi bi-envelope me-2"></i>
                    	Reservation
                </a>

            </div>

        </div>

    </div>

</div>

@endsection