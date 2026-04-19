<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AppointmentController extends Controller
{
    public function index()
    {
        $appointments = Appointment::with(['customer.user', 'service'])
            ->when(Auth::user()->hasRole('customer'), function ($query) {
                $query->whereHas('customer', function ($customerQuery) {
                    $customerQuery->where('user_id', Auth::id());
                });
            })
            ->orderBy('appointment_date', 'desc')
            ->paginate(10);

        return view('appointments.index', compact('appointments'));
    }

    public function create()
    {
        $customers = Auth::user()->hasRole('customer')
            ? Customer::with('user')->where('user_id', Auth::id())->get()
            : Customer::with('user')->get();

        $services = Service::active()->orderBy('name')->get();

        return view('appointments.create', compact('customers', 'services'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'service_id' => 'required|exists:services,id',
            'appointment_date' => 'required|date|after:now',
            'stylist_name' => 'nullable|string|max:255',
            'notes' => 'nullable|string|max:1000',
        ]);

        $this->authorizeCustomerSelection((int) $validated['customer_id']);

        $service = Service::findOrFail($validated['service_id']);

        Appointment::create([
            ...$validated,
            'status' => 'pending',
            'price' => $service->price,
        ]);

        return redirect()
            ->route('appointments.index')
            ->with('success', 'Appointment created successfully.');
    }

    public function show(Appointment $appointment)
    {
        $this->authorizeAppointmentAccess($appointment);

        $appointment->load(['customer.user', 'service']);

        return view('appointments.show', compact('appointment'));
    }

    public function edit(Appointment $appointment)
    {
        $this->authorizeAppointmentAccess($appointment);

        $customers = Auth::user()->hasRole('customer')
            ? Customer::with('user')->where('user_id', Auth::id())->get()
            : Customer::with('user')->get();

        $services = Service::active()->orderBy('name')->get();

        return view('appointments.edit', compact('appointment', 'customers', 'services'));
    }

    public function update(Request $request, Appointment $appointment)
    {
        $this->authorizeAppointmentAccess($appointment);

        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'service_id' => 'required|exists:services,id',
            'appointment_date' => 'required|date',
            'status' => 'required|in:pending,confirmed,in_progress,completed,cancelled',
            'stylist_name' => 'nullable|string|max:255',
            'notes' => 'nullable|string|max:1000',
        ]);

        $this->authorizeCustomerSelection((int) $validated['customer_id']);

        $service = Service::findOrFail($validated['service_id']);

        $appointment->update([
            ...$validated,
            'price' => $service->price,
        ]);

        return redirect()
            ->route('appointments.index')
            ->with('success', 'Appointment updated successfully.');
    }

    public function destroy(Appointment $appointment)
    {
        $this->authorizeAppointmentAccess($appointment);

        $appointment->delete();

        return redirect()
            ->route('appointments.index')
            ->with('success', 'Appointment deleted successfully.');
    }

    public function availableSlots(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
        ]);

        $date = $request->string('date')->toString();

        $bookedSlots = Appointment::whereDate('appointment_date', $date)
            ->whereNotIn('status', ['cancelled', 'completed'])
            ->get()
            ->map(fn (Appointment $appointment) => $appointment->appointment_date->format('H:i'));

        $availableSlots = [];

        foreach (range(9, 18) as $hour) {
            $slot = sprintf('%02d:00', $hour);

            if (! $bookedSlots->contains($slot)) {
                $availableSlots[] = $slot;
            }
        }

        return response()->json($availableSlots);
    }

    private function authorizeAppointmentAccess(Appointment $appointment): void
    {
        if (! Auth::user()->hasRole('customer')) {
            return;
        }

        abort_unless($appointment->customer->user_id === Auth::id(), 403);
    }

    private function authorizeCustomerSelection(int $customerId): void
    {
        if (! Auth::user()->hasRole('customer')) {
            return;
        }

        $customer = Customer::findOrFail($customerId);

        abort_unless($customer->user_id === Auth::id(), 403);
    }
}
