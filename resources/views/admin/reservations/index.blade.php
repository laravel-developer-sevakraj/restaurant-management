@extends('admin.adminleyout')

@section('title', 'Manage Reservations')

@section('body')

<div class="container-fluid py-4">

    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h3 class="fw-bold mb-1">Manage Reservations</h3>
            <p class="text-muted mb-0">View and manage customer table reservations</p>
        </div>

        <div class="bg-primary text-white px-4 py-3 rounded-3">
            <i class="bi bi-calendar-check me-2"></i>
            Total Reservations: {{ $reservations->count() }}
        </div>

    </div>

    <!-- Reservation Table -->
    <div class="card border-0 shadow-sm rounded-3">

        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold">
                <i class="bi bi-calendar2-week me-2 text-primary"></i>
                All Reservations
            </h5>
        </div>

        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Customer</th>
                            <th>Phone</th>
                            <th>Email</th>
                            <th>Guests</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Special Requests</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($reservations as $reservation)

                        <tr>

                            <td>
                                <span class="fw-bold text-primary">
                                    #{{ $reservation->id }}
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
                                        {{ $reservation->name }}
                                    </span>

                                </div>
                            </td>

                            <td>{{ $reservation->phone }}</td>

                            <td>{{ $reservation->email }}</td>

                            <td>
                                <span class="badge bg-success-subtle text-success px-3 py-2">
                                    <i class="bi bi-people me-1"></i>
                                    {{ $reservation->guests }}
                                </span>
                            </td>

                            <td>
                                {{ $reservation->date }}
                            </td>

                            <td>
                                <span class="badge bg-info-subtle text-info px-3 py-2">
                                    {{ $reservation->time }}
                                </span>
                            </td>

                            <td style="min-width:180px; max-width:280px;">
                                {{ $reservation->special_requests ?: 'No special requests' }}
                            </td>

                        </tr>

                        @empty

                        <tr>
                            <td colspan="8" class="text-center py-5">

                                <i class="bi bi-calendar-x text-muted"
                                   style="font-size:45px;"></i>

                                <h5 class="mt-3">No Reservations Found</h5>

                                <p class="text-muted mb-0">
                                    Customer reservations will appear here.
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