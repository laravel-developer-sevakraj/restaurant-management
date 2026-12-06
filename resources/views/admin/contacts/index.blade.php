@extends('admin.adminleyout')

@section('title', 'Manage Contacts')

@section('body')

<div class="container-fluid py-4">

    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h3 class="fw-bold mb-1">Manage Contacts</h3>
            <p class="text-muted mb-0">View and manage customer messages</p>
        </div>

        <div class="bg-primary text-white px-4 py-3 rounded-3">
            <i class="bi bi-envelope me-2"></i>
            Total Contacts: {{ $contacts->count() }}
        </div>

    </div>

    <!-- Contacts Table -->
    <div class="card border-0 shadow-sm rounded-3">

        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold">
                <i class="bi bi-chat-left-text me-2 text-primary"></i>
                All Contacts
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
                            <th>Message</th>
                            <th>Contact Date</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($contacts as $contact)

                        <tr>

                            <td>
                                <span class="fw-bold text-primary">
                                    #{{ $contact->id }}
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
                                        {{ $contact->name }}
                                    </span>

                                </div>
                            </td>

                            <td>{{ $contact->email }}</td>

                            <td>{{ $contact->phone }}</td>

                            <td style="min-width:200px; max-width:300px;">
                                {{ $contact->message }}
                            </td>

                            <td>
                                <small class="text-muted">
                                    {{ $contact->created_at->format('d M Y') }}
                                    <br>
                                    {{ $contact->created_at->format('h:i A') }}
                                </small>
                            </td>

                        </tr>

                        @empty

                        <tr>
                            <td colspan="6" class="text-center py-5">

                                <i class="bi bi-envelope-open text-muted"
                                   style="font-size:45px;"></i>

                                <h5 class="mt-3">No Contacts Found</h5>

                                <p class="text-muted mb-0">
                                    Customer messages will appear here.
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