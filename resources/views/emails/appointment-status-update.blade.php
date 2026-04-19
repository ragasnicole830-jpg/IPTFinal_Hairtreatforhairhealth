<h1>HairTreat Appointment Update</h1>
<p>Hello {{ $customer->user->name }},</p>
<p>Your appointment status changed from <strong>{{ str($old_status)->replace('_', ' ')->title() }}</strong> to <strong>{{ str($new_status)->replace('_', ' ')->title() }}</strong>.</p>
<p>Service: {{ $appointment->service->name }}</p>
<p>Date: {{ $appointment->formatted_date }}</p>
