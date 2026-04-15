@extends('layouts.main')
@section('title', 'Admin Holding List')
@section('content')
    <div class="content">
        <div class="container-fluid">
            <div class="card mb-4">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <h4 class="page-title m-0">Holding List</h4>
                </div>
            </div>
            <div class="card">
                <div class="card-body">
                    <table id="usersTable" class="table table-striped mt-3">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Share Name</th>
                                <th>Avg Price</th>
                                <th>LTP</th>
                                <th>Quantity</th>
                                <th>Remaining Quantity</th>
                                <th>Total Value</th>
                                <th>Profit / Loss</th>
                                <th>Date & Time</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($holdings as $holding)
                                @php
                                    $totalHoldingValue = $holding->ltp * $holding->quantity;
                                    $soldQty = $holding->soldHoldings->sum('quantity');
                                    $remainingQty = $holding->quantity - $soldQty;
                                @endphp
                                @php
                                    $totalSoldPnl = 0;
                                @endphp

                                @foreach ($holding->soldHoldings as $sold)
                                    @if ($holding->ltp <= $sold->sellPrice)
                                        @php
                                            $totalSoldPnl += $sold->pnl;
                                        @endphp
                                    @else
                                        @php
                                            $totalSoldPnl -= $sold->pnl;
                                        @endphp
                                    @endif
                                @endforeach

                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $holding->user->name }}</td>
                                    <td>{{ $holding->user->email }}</td>
                                    <td>{{ $holding->symbol }}</td>
                                    <td>{{ $holding->avgPrice }}</td>
                                    <td>{{ $holding->ltp }}</td>
                                    <td>{{ $holding->quantity }}</td>
                                    <td>{{ $remainingQty }}</td>
                                    <td>{{ number_format($totalHoldingValue, 2) }}</td>
                                    <td>
                                        <span class="{{ $totalSoldPnl >= 0 ? 'text-success' : 'text-danger' }}">
                                            {{ $totalSoldPnl >= 0 ? '+' : '-' }} {{ number_format(abs($totalSoldPnl), 2) }}
                                        </span>
                                    </td>    
                                    <td>{{ $holding->created_at->timezone('Asia/Kolkata')->format('d-m-Y H:i:s') }}</td>
                                    <td>
                                        <a href="{{ route('admin.holding.details', $holding->id) }}"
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
@endsection
