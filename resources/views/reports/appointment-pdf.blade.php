<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Appointment Report</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #222; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        .meta { margin-bottom: 10px; }
    </style>
</head>
<body>
    <h1>HairTreat Appointment Report</h1>
    <div class="meta">Coverage: {{ $start_date }} to {{ $end_date }}</div>
    <div class="meta">Generated: {{ $generated_at->format('M d, Y h:i A') }}</div>
    <div class="meta">Total Appointments: {{ $summary['total_appointments'] }}</div>
    <div class="meta">Completed: {{ $summary['completed'] }} | Cancelled: {{ $summary['cancelled'] }} | Revenue: PHP {{ number_format($summary['total_revenue'], 2) }}</div>

    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Customer</th>
                <th>Service</th>
                <th>Status</th>
                <th>Price</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($appointments as $appointment)
                <tr>
                    <td>{{ $appointment->formatted_date }}</td>
                    <td>{{ $appointment->customer->user->name }}</td>
                    <td>{{ $appointment->service->name }}</td>
                    <td>{{ str($appointment->status)->replace('_', ' ')->title() }}</td>
                    <td>PHP {{ number_format($appointment->price, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
