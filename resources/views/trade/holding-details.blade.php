@extends('layouts.main')
@section('title', 'Trade Details')
@section('content')
    <div class="container">
        <h2 class="mb-4">Trade Details</h2>

        <div class="card mb-4">
            <div class="card-header">
                <h4>Holding: {{ $holding->symbol }}</h4>
                <p>User: {{ $holding->user->name }} ({{ $holding->user->email }})</p>
            </div>
            <div class="card-body">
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
                <table class="table table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th>Avg Price</th>
                            <th>LTP</th>
                            <th>Quantity</th>
                            <th>Remaining Quantity</th>
                            <th>Total Value</th>
                            <th>Profit / Loss</th>
                            <th>Date & Time</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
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
                        </tr>
                    </tbody>
                </table>

                <h5 class="mt-4">Sold Holdings</h5>
                @if ($holding->soldHoldings->isNotEmpty())
                    <table class="table table-bordered table-sm">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Sell Price</th>
                                <th>Quantity</th>
                                <th>PnL</th>
                                <th>Date & Time</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($holding->soldHoldings as $sold)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $sold->sellPrice }}</td>
                                    <td>{{ $sold->quantity }}</td>
                                    <td>
                                        <span
                                            class="{{ $holding->ltp <= $sold->sellPrice ? 'text-success' : 'text-danger' }}">
                                            {{ $holding->ltp <= $sold->sellPrice ? '+' : '-' }}
                                            {{ number_format($sold->pnl, 2) }}
                                        </span>
                                    </td>

                                    <td>{{ $sold->created_at->timezone('Asia/Kolkata')->format('d-m-Y H:i:s') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <p class="text-muted">No sold holdings for this holding yet.</p>
                @endif
            </div>
        </div>
    </div>
@endsection
