New appointment request

Name: {!! $appointment->name !!}
Email: {!! $appointment->email !!}
Phone: {!! $appointment->phone ?: 'Not given' !!}
Preferred time: {!! $appointment->preferred_at->format('l j F Y, g:ia') !!}
Service: {!! $appointment->service ?: 'Not sure yet' !!}

{!! $appointment->message !!}

Reply to this email to answer them directly.
Dashboard: {!! url('/admin/appointments') !!}
