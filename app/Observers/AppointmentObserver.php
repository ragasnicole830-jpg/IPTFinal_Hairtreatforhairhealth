<?php

namespace App\Observers;

use App\Models\Appointment;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class AppointmentObserver
{
    public function created(Appointment $appointment): void
    {
        $appointment->loadMissing(['customer.user', 'service']);

        if (! $appointment->customer?->user?->email) {
            return;
        }

        try {
            Mail::send('emails.appointment-notification', [
                'appointment' => $appointment,
                'customer' => $appointment->customer,
                'type' => 'created',
            ], function ($message) use ($appointment) {
                $message->to($appointment->customer->user->email)
                    ->subject('New Appointment Created - HairTreat');
            });
        } catch (\Throwable $exception) {
            Log::error('Failed to send appointment email: ' . $exception->getMessage());
        }
    }

    public function updated(Appointment $appointment): void
    {
        $appointment->loadMissing(['customer.user', 'service']);

        if ($appointment->wasChanged('status') && $appointment->customer?->user?->email) {
            try {
                Mail::send('emails.appointment-status-update', [
                    'appointment' => $appointment,
                    'customer' => $appointment->customer,
                    'old_status' => $appointment->getOriginal('status'),
                    'new_status' => $appointment->status,
                ], function ($message) use ($appointment) {
                    $message->to($appointment->customer->user->email)
                        ->subject('Appointment Status Updated - HairTreat');
                });
            } catch (\Throwable $exception) {
                Log::error('Failed to send status update email: ' . $exception->getMessage());
            }
        }

        if ($appointment->wasChanged('status') && $appointment->status === 'completed') {
            $appointment->customer?->increment('loyalty_points', (int) floor($appointment->price / 100));
        }
    }

    public function deleted(Appointment $appointment): void
    {
        $appointment->loadMissing(['customer.user', 'service']);

        if (! $appointment->customer?->user?->email) {
            return;
        }

        try {
            Mail::raw(
                "Your appointment on {$appointment->appointment_date->format('F d, Y h:i A')} has been cancelled.",
                function ($message) use ($appointment) {
                    $message->to($appointment->customer->user->email)
                        ->subject('Appointment Cancelled - HairTreat');
                }
            );
        } catch (\Throwable $exception) {
            Log::error('Failed to send cancellation email: ' . $exception->getMessage());
        }
    }
}
