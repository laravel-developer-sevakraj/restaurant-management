
@extends('admin.adminlayout')

@section('title', 'Manage Contacts')

@section('body')

<div class="container-fluid py-4">

    <div class="card border-0 shadow">

        <div class="card-header bg-primary text-white py-3">
            <h4 class="mb-0">
                <i class="bi bi-people-fill me-2"></i>
                Manage Contacts
            </h4>
        </div>

        <div class="card-body">

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Message</th>
                            <th>Date</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($contacts as $contact)

                            <tr>
                                <td>{{ $contact->id }}</td>

                                <td>{{ $contact->name }}</td>

                                <td>{{ $contact->email }}</td>

                                <td>{{ $contact->phone }}</td>

                                <td>{{ $contact->message }}</td>

                                <td>
                                    {{ $contact->created_at?->format('d-m-Y') }}
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="6" class="text-center py-4">
                                    <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                    No contacts found.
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

