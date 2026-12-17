<!DOCTYPE html>
<html lang="en">
<body style="margin:0;padding:24px;background:#f7f6f2;font-family:Arial,Helvetica,sans-serif;color:#1b1e28;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:560px;margin:0 auto;background:#ffffff;border:1px solid #e6e4dd;border-radius:12px;">
        <tr>
            <td style="padding:28px;">
                <h1 style="margin:0 0 20px;font-size:20px;color:#1d2b72;">New appointment request</h1>
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="font-size:15px;line-height:1.5;">
                    @foreach ([
                        'Name' => $appointment->name,
                        'Email' => $appointment->email,
                        'Phone' => $appointment->phone ?: 'Not given',
                        'Preferred time' => $appointment->preferred_at->format('l j F Y, g:ia'),
                        'Service' => $appointment->service ?: 'Not sure yet',
                    ] as $label => $value)
                        <tr>
                            <td style="padding:8px 16px 8px 0;color:#5a5f6e;width:130px;vertical-align:top;">{{ $label }}</td>
                            <td style="padding:8px 0;font-weight:bold;">{{ $value }}</td>
                        </tr>
                    @endforeach
                </table>
                @if ($appointment->message)
                    <p style="margin:20px 0 6px;color:#5a5f6e;font-size:15px;">What they would like to discuss</p>
                    <p style="margin:0;font-size:15px;line-height:1.6;">{!! nl2br(e($appointment->message)) !!}</p>
                @endif
                <p style="margin:28px 0 0;font-size:13px;color:#5a5f6e;">Reply to this email to answer {{ $appointment->name }} directly, or <a href="{{ url('/admin/appointments') }}" style="color:#1d2b72;">open the dashboard</a>.</p>
            </td>
        </tr>
    </table>
</body>
</html>
