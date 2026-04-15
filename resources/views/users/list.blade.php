@extends('layouts.main')

@section('title', 'Admin User List')

@section('content')
    <div class="content">
        <div class="container-fluid">
            <div class="card mb-4">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <h4 class="page-title m-0">User List</h4>
                    {{-- <a href="#" class="btn btn-primary">Create User</a> --}}
                </div>
            </div>
            <div class="card">
                <div class="card-body">
                    <!-- Success Message -->
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <!-- Error Message -->
                    @if (session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <!-- Validation Errors -->
                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif
                    <div class="table-responsive">
                        <table id="usersTable" class="table table-striped mt-3">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Address</th>
                                    <th>City</th>
                                    <th>Wallet Balance</th>
                                    <th>Wallet Update Request</th>
                                    <th>Wallet Update Amount</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($users as $user)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $user->name ?? 'NA' }}</td>
                                        <td>
                                            {{ $user->email ?? 'NA' }}
                                            @if ($user->email_otp_status)
                                                <span class="badge badge-success">Verified</span>
                                            @else
                                                <span class="badge badge-danger">Unverified</span>
                                            @endif
                                        </td>
                                        <td>
                                            {{ $user->phone ?? 'NA' }}
                                            @if ($user->phone_otp_status)
                                                <span class="badge badge-success">Verified</span>
                                            @else
                                                <span class="badge badge-danger">Unverified</span>
                                            @endif
                                        </td>
                                        <td>{{ $user->address ?? 'NA' }}</td>
                                        <td>{{ $user->city ?? 'NA' }}</td>
                                        <td>{{ number_format($user->wallet_balance, 2) }}</td>
                                        <td>
                                            @php
                                                $status = $user->wallet_update_request ?? 'no_request';
                                            @endphp

                                            @switch($status)
                                                @case('no_request')
                                                    <span class="badge bg-secondary text-light">No Request</span>
                                                @break

                                                @case(0)
                                                    <span class="badge bg-warning text-light">Pending</span>
                                                @break

                                                @case(1)
                                                    <span class="badge bg-success text-light">Accepted</span>
                                                @break

                                                @case(2)
                                                    <span class="badge bg-danger text-light">Rejected</span>
                                                @break

                                                @default
                                                    <span class="badge bg-secondary text-light">-</span>
                                            @endswitch
                                        </td>
                                        <td>{{ $user->wallet_update_amount ?? '-' }}</td>
                                        <td>
                                            <input type="checkbox" class="status-toggle" data-id="{{ $user->id }}"
                                                {{ $user->status ? 'checked' : '' }} data-toggle="toggle" data-on="Active"
                                                data-off="Inactive" data-onstyle="success" data-offstyle="danger">
                                        </td>
                                        <td>
                                            @if ($user->wallet_update_request == 0 && !empty($user->wallet_update_amount))
                                                <div class="mt-2">
                                                    <!-- Accept Link -->
                                                    <a href="{{ route('admin.wallet.update', ['id' => $user->id, 'amount' => $user->wallet_update_amount, 'status' => 'accept']) }}"
                                                        class="btn btn-sm btn-success accept-wallet-link">
                                                        Accept
                                                    </a>

                                                    <!-- Reject Link -->
                                                    <a href="{{ route('admin.wallet.update', ['id' => $user->id, 'amount' => $user->wallet_update_amount, 'status' => 'reject']) }}"
                                                        class="btn btn-sm btn-danger reject-wallet-link">
                                                        Reject
                                                    </a>
                                                </div>
                                            @else
                                                <span class="badge bg-success text-light">No Update Request</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        $(document).ready(function() {
            // Initialize DataTable
            $('#usersTable').DataTable({
                "pageLength": 10,
                "order": [
                    [0, "asc"]
                ],
                "columnDefs": [{
                        "orderable": false,
                        "targets": [6]
                    } // Disable sorting on Actions column
                ]
            });

            // Status toggle
            $('.status-toggle').change(function(e) {
                let userId = $(this).data('id');
                let status = $(this).prop('checked') ? 1 : 0;

                $.ajax({
                    url: '{{ route('admin.users.status.update') }}',
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        id: userId,
                        status: status
                    },
                    success: function(response) {
                        toastr.success(response.message);
                        setTimeout(() => {
                            location.reload();
                        }, 1500);
                    },
                    error: function(xhr) {
                        toastr.error('Something went wrong!');
                        $(this).bootstrapToggle('toggle');
                    }
                });
            });
        });
    </script>
@endsection
