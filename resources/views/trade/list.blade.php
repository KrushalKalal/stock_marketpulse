@extends('layouts.main')
@section('title', 'Admin Trade List')
@section('content')
    <div class="content">
        <div class="container-fluid">
            <div class="card mb-4">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <h4 class="page-title m-0">Trade-list</h4>
                </div>
            </div>
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="tradeTable" class="table table-striped mt-3">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Wallet Balance</th>
                                    <th>Total Holdings</th>
                                    <th>Total Watchlist</th>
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
                                        <td>{{ number_format($user->wallet_balance, 2) }}</td>
                                        <td>{{ $user->holdings_count }}</td>
                                        <td>{{ $user->watchlist_count }}</td>
                                        <td>
                                            @if ($user->status)
                                                <span class="badge badge-success">Active</span>
                                            @else
                                                <span class="badge badge-danger">Inactive</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('admin.holding.list', $user->id) }}"
                                                class="btn btn-primary btn-sm">
                                                Details
                                            </a>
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
            $('#tradeTable').DataTable({
                "pageLength": 10,
                "order": [
                    [0, "asc"]
                ],
                "columnDefs": [{
                    "orderable": false,
                }]
            });
        });
    </script>
@endsection
