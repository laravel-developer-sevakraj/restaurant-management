@extends('admin.adminleyout')

@section('title', 'Manage Orders')

@section('body')

<div class="container-fluid py-4">

    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h3 class="fw-bold mb-1">Manage Orders</h3>
            <p class="text-muted mb-0">View and manage customer orders</p>
        </div>

        <div class="bg-primary text-white px-4 py-3 rounded-3">
            <i class="bi bi-cart-check me-2"></i>
            Total Orders: {{ $orders->count() }}
        </div>

    </div>


    <!-- Orders Table -->
    <div class="card border-0 shadow-sm rounded-3">

        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold">
                <i class="bi bi-bag-check me-2 text-primary"></i>
                All Orders
            </h5>
        </div>

        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Customer</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Product</th>
                            <th>Quantity</th>
                            <th>Delivery Address</th>
                            <th>Order Date</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($orders as $order)

                        <tr>

                            <td>
                                <span class="fw-bold text-primary">
                                    #{{ $order->id }}
                                </span>
                            </td>

                            <td>
                                <div class="d-flex align-items-center">

                                    <div class="bg-primary-subtle text-primary rounded-circle
                                                d-flex align-items-center justify-content-center me-2"
                                         style="width:38px;height:38px;">

                                        <i class="bi bi-person"></i>

                                    </div>

                                    <span class="fw-semibold">
                                        {{ $order->name }}
                                    </span>

                                </div>
                            </td>

                            <td>{{ $order->email }}</td>

                            <td>{{ $order->phone }}</td>

                            <td>
                                <span class="badge bg-info-subtle text-info px-3 py-2">
                                    {{ $order->product }}
                                </span>
                            </td>

                            <td>
                                <span class="badge bg-success-subtle text-success px-3 py-2">
                                    {{ $order->quantity }}
                                </span>
                            </td>

                            <td style="min-width:180px;">
                                {{ $order->message }}
                            </td>

                            <td>
                                <small class="text-muted">
                                    {{ $order->created_at->format('d M Y') }}
                                    <br>
                                    {{ $order->created_at->format('h:i A') }}
                                </small>
                            </td>

                        </tr>

                        @empty

                        <tr>
                            <td colspan="8" class="text-center py-5">

                                <i class="bi bi-cart-x text-muted"
                                   style="font-size:45px;"></i>

                                <h5 class="mt-3">No Orders Found</h5>

                                <p class="text-muted mb-0">
                                    Customer orders will appear here.
                                </p>

                            </td>
                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

@endsection