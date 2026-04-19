@extends('layouts.app')

@section('content')
<div class="card p-4">
    <h1 class="h3 mb-3">Customer Loyalty Report</h1>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Customer</th>
                    <th>Email</th>
                    <th>Loyalty Points</th>
                    <th>Total Visits</th>
                    <th>Total Spent</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($loyalCustomers as $customer)
                    <tr>
                        <td>{{ $customer->name }}</td>
                        <td>{{ $customer->email }}</td>
                        <td>{{ $customer->loyalty_points }}</td>
                        <td>{{ $customer->total_visits }}</td>
                        <td>PHP {{ number_format($customer->total_spent, 2) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted">No customer history available.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
