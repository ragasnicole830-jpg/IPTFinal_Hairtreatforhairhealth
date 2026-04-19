@extends('layouts.app')

@section('content')
<div class="mb-4">
    <h1 class="h3 mb-1">Reports</h1>
    <p class="text-muted mb-0">Generate report views and PDFs for your capstone presentation.</p>
</div>

<div class="row g-3 mb-4">
    @foreach ($reportCards as $label => $value)
        <div class="col-md-4">
            <div class="card p-3">
                <div class="text-muted small">{{ str($label)->replace('_', ' ')->title() }}</div>
                <div class="fs-3 fw-bold">{{ $value }}</div>
            </div>
        </div>
    @endforeach
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card p-4">
            <h2 class="h5 mb-3">Appointment Report</h2>
            <form method="POST" action="{{ route('reports.appointments') }}">
                @csrf
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Start Date</label>
                        <input type="date" name="start_date" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">End Date</label>
                        <input type="date" name="end_date" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Output</label>
                        <select name="format" class="form-select" required>
                            <option value="view">View</option>
                            <option value="pdf">PDF Download</option>
                        </select>
                    </div>
                </div>
                <button class="btn btn-success mt-4">Generate Report</button>
            </form>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card p-4 mb-3">
            <h2 class="h5">Advanced Reports</h2>
            <p class="text-muted">These satisfy the complex-query/reporting requirement.</p>
            <a href="{{ route('reports.service-performance') }}" class="btn btn-outline-primary w-100 mb-2">Service Performance</a>
            <a href="{{ route('reports.customer-loyalty') }}" class="btn btn-outline-primary w-100">Customer Loyalty</a>
        </div>
    </div>
</div>
@endsection
