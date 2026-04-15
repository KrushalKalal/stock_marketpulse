@extends('layouts.main')

@section('title', 'Dashboard')

@section('content')
<div class="content">
    <div class="container-fluid">
        <h4 class="page-title">Dashboard Overview</h4>

        <div class="row">
            <div class="col-md-4">
                <div class="card card-stats card-primary">
                    <div class="card-body ">
                        <div class="row">
                            <div class="col-3">
                                <div class="icon-big text-center">
                                    <i class="la la-users"></i>
                                </div>
                            </div>
                            <div class="col-9 d-flex align-items-center">
                                <div class="numbers">
                                    <p class="card-category">Total Users</p>
                                    <h4 class="card-title">{{ number_format($totalUsers) }}</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>                
            </div>    
            <div class="col-md-4">
                <div class="card card-stats card-success">
                    <div class="card-body ">
                        <div class="row">
                            <div class="col-3">
                                <div class="icon-big text-center">
                                    <i class="la la-money"></i>
                                </div>
                            </div>
                            <div class="col-9 d-flex align-items-center">
                                <div class="numbers">
                                    <p class="card-category">Total Wallet</p>
                                    <h4 class="card-title">₹ {{ number_format($totalWalletAmount, 2) }}</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>                
            </div>               
            <div class="col-md-4">
                <div class="card card-stats card-warning">
                    <div class="card-body ">
                        <div class="row">
                            <div class="col-3">
                                <div class="icon-big text-center">
                                    <i class="la la-euro"></i>
                                </div>
                            </div>
                            <div class="col-9 d-flex align-items-center">
                                <div class="numbers">
                                    <p class="card-category">Used Amount</p>
                                    <h4 class="card-title">₹ {{ number_format($usedAmount, 2) }}</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>                
            </div>                           
            <div class="col-md-4">
                <div class="card card-stats card-success">
                    <div class="card-body ">
                        <div class="row">
                            <div class="col-3">
                                <div class="icon-big text-center">
                                    <i class="la la-bar-chart"></i>
                                </div>
                            </div>
                            <div class="col-9 d-flex align-items-center">
                                <div class="numbers">
                                    <p class="card-category">Profit Trades</p>
                                    <h4 class="card-title">₹ {{ number_format($profitTrades, 2) }}</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>                
            </div>
            <div class="col-md-4">
                <div class="card card-stats card-danger">
                    <div class="card-body ">
                        <div class="row">
                            <div class="col-3">
                                <div class="icon-big text-center">
                                    <i class="la la-sort-amount-desc"></i>
                                </div>
                            </div>
                            <div class="col-9 d-flex align-items-center">
                                <div class="numbers">
                                    <p class="card-category">Loss Trades</p>
                                    <h4 class="card-title">₹ {{ number_format($lossTrades, 2) }}</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>                
            </div>            
        </div>

        <div class="row mt-4">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Top 5 Shares of the Day (Best Profit)</h5>
                    </div>
                    <div class="card-body">
                        @if($topShares->isNotEmpty())
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>Symbol</th>
                                        <th>Total Profit (₹)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($topShares as $share)
                                        <tr>
                                            <td>{{ $share->symbol }}</td>
                                            <td>{{ number_format($share->total_profit, 2) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @else
                            <p class="mb-0 text-muted">No profitable shares today.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
