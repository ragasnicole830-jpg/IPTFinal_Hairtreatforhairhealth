<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Service;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        $reportCards = [
            'appointments_this_month' => Appointment::whereBetween('appointment_date', [now()->startOfMonth(), now()->endOfMonth()])->count(),
            'completed_this_month' => Appointment::whereBetween('appointment_date', [now()->startOfMonth(), now()->endOfMonth()])->where('status', 'completed')->count(),
            'active_services' => Service::where('is_active', true)->count(),
            'available_products' => Product::where('is_available', true)->count(),
            'loyal_customers' => Customer::where('loyalty_points', '>=', 100)->count(),
        ];

        return view('reports.index', compact('reportCards'));
    }

    public function generateAppointmentReport(Request $request)
    {
        $validated = $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'format' => 'required|in:pdf,view',
        ]);

        $appointments = Appointment::with(['customer.user', 'service'])
            ->whereBetween('appointment_date', [
                $validated['start_date'] . ' 00:00:00',
                $validated['end_date'] . ' 23:59:59',
            ])
            ->orderBy('appointment_date')
            ->get();

        $summary = [
            'total_appointments' => $appointments->count(),
            'total_revenue' => $appointments->where('status', 'completed')->sum('price'),
            'completed' => $appointments->where('status', 'completed')->count(),
            'cancelled' => $appointments->where('status', 'cancelled')->count(),
            'pending' => $appointments->where('status', 'pending')->count(),
        ];

        $data = [
            'appointments' => $appointments,
            'summary' => $summary,
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'generated_at' => now(),
        ];

        if ($validated['format'] === 'pdf') {
            return Pdf::loadView('reports.appointment-pdf', $data)
                ->download('appointment-report-' . now()->format('Y-m-d') . '.pdf');
        }

        return view('reports.appointment-view', $data);
    }

    public function servicePerformance(Request $request)
    {
        $startDate = $request->get('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->get('end_date', now()->endOfMonth()->toDateString());

        $servicePerformance = Service::select(
                'services.id',
                'services.name',
                'services.price',
                DB::raw('COUNT(appointments.id) as total_bookings'),
                DB::raw('SUM(CASE WHEN appointments.status = "completed" THEN 1 ELSE 0 END) as completed_count'),
                DB::raw('SUM(CASE WHEN appointments.status = "completed" THEN appointments.price ELSE 0 END) as total_revenue')
            )
            ->leftJoin('appointments', function ($join) use ($startDate, $endDate) {
                $join->on('services.id', '=', 'appointments.service_id')
                    ->whereBetween('appointments.appointment_date', [
                        $startDate . ' 00:00:00',
                        $endDate . ' 23:59:59',
                    ]);
            })
            ->groupBy('services.id', 'services.name', 'services.price')
            ->orderByDesc('total_bookings')
            ->get();

        return view('reports.service-performance', compact('servicePerformance', 'startDate', 'endDate'));
    }

    public function customerLoyalty()
    {
        $loyalCustomers = Customer::select(
                'customers.id',
                'users.name',
                'users.email',
                'customers.loyalty_points',
                DB::raw('COUNT(appointments.id) as total_visits'),
                DB::raw('SUM(CASE WHEN appointments.status = "completed" THEN appointments.price ELSE 0 END) as total_spent')
            )
            ->join('users', 'customers.user_id', '=', 'users.id')
            ->leftJoin('appointments', 'customers.id', '=', 'appointments.customer_id')
            ->groupBy('customers.id', 'users.name', 'users.email', 'customers.loyalty_points')
            ->having('total_visits', '>', 0)
            ->orderByDesc('total_spent')
            ->get();

        return view('reports.customer-loyalty', compact('loyalCustomers'));
    }
}
