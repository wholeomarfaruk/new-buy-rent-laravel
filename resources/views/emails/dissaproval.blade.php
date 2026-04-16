<p>Hello {{ $property->agent->name ?? 'Agent' }},</p>

<p>Your property listing titled <strong>{{ ucwords($property->title) }}</strong> has been disapproved.</p>

<p><strong>Reason:</strong> {{ $property->reason_of_disapproval }}</p>

<p>Thank you,<br>Admin Team</p>
