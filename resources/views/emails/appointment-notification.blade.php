<h1>HairTreat Appointment Created</h1>
<p>Hello {{ $customer->user->name }},</p>
<p>Your appointment for <strong>{{ $appointment->service->name }}</strong> has been created.</p>
<p>Date: {{ $appointment->formatted_date }}</p>
<p>Status: {{ str($appointment->status)->replace('_', ' ')->title() }}</p>
<p>Stylist: {{ $appointment->stylist_name ?: 'To be assigned' }}</p>
