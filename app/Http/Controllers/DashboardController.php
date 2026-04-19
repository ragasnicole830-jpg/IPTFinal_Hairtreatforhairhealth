<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Service;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $appointmentQuery = Appointment::query();

        if (Auth::user()->hasRole('customer')) {
            $appointmentQuery->whereHas('customer', function ($query) {
                $query->where('user_id', Auth::id());
            });
        }

        $stats = [
            'total_appointments' => (clone $appointmentQuery)->count(),
            'today_appointments' => (clone $appointmentQuery)->whereDate('appointment_date', today())->count(),
            'completed_appointments' => (clone $appointmentQuery)->where('status', 'completed')->count(),
            'total_customers' => Customer::count(),
            'total_services' => Service::count(),
            'total_products' => Product::count(),
            'revenue_today' => (clone $appointmentQuery)->whereDate('appointment_date', today())->where('status', 'completed')->sum('price'),
            'revenue_month' => (clone $appointmentQuery)->whereBetween('appointment_date', [now()->startOfMonth(), now()->endOfMonth()])->where('status', 'completed')->sum('price'),
        ];

        $popularServices = Appointment::select('service_id', DB::raw('count(*) as total'))
            ->whereBetween('appointment_date', [now()->startOfMonth(), now()->endOfMonth()])
            ->groupBy('service_id')
            ->orderByDesc('total')
            ->limit(5)
            ->with('service')
            ->get();

        $weeklyTrends = Appointment::select(
                DB::raw('DATE(appointment_date) as date'),
                DB::raw('count(*) as total')
            )
            ->whereBetween('appointment_date', [now()->subDays(6)->startOfDay(), now()->endOfDay()])
            ->groupBy(DB::raw('DATE(appointment_date)'))
            ->orderBy('date')
            ->get();

        $recentAppointments = (clone $appointmentQuery)
            ->with(['customer.user', 'service'])
            ->latest()
            ->limit(5)
            ->get();

        $lowStockProducts = Product::where('stock_quantity', '<', 10)
            ->where('is_available', true)
            ->orderBy('stock_quantity')
            ->get();

        return view('dashboard', compact('stats', 'popularServices', 'weeklyTrends', 'recentAppointments', 'lowStockProducts'));
    }
}
