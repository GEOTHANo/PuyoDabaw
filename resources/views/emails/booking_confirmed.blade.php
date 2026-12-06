<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Confirmed – Puyo Dabaw</title>
</head>
<body style="margin:0;padding:0;background-color:#F5F7F5;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif;color:#26332F;">

    <table width="100%" cellpadding="0" cellspacing="0" style="background-color:#F5F7F5;padding:32px 16px;">
        <tr>
            <td align="center">
                <table width="580" cellpadding="0" cellspacing="0" style="max-width:580px;width:100%;background:#ffffff;border-radius:16px;overflow:hidden;border:1px solid #E3E9E5;box-shadow:0 4px 16px rgba(0,0,0,0.06);">

                    <!-- Header -->
                    <tr>
                        <td style="background:#52796F;padding:32px 32px 24px;text-align:center;">
                            <div style="display:inline-block;background:rgba(255,255,255,0.15);border-radius:12px;padding:10px 14px;margin-bottom:12px;">
                                <span style="font-size:28px;">🎉</span>
                            </div>
                            <h1 style="margin:0;font-size:22px;font-weight:800;color:#ffffff;letter-spacing:-0.3px;">Booking Confirmed!</h1>
                            <p style="margin:8px 0 0;font-size:13px;color:rgba(255,255,255,0.85);">Your stay is officially booked — we can't wait to host you!</p>
                        </td>
                    </tr>

                    <!-- Body -->
                    <tr>
                        <td style="padding:32px;">
                            <p style="margin:0 0 20px;font-size:15px;line-height:1.7;color:#26332F;">
                                Hello <strong>{{ $booking->renter_name }}</strong>,
                            </p>
                            <p style="margin:0 0 24px;font-size:15px;line-height:1.7;color:#374151;">
                                Your payment has been <strong>verified</strong> and your reservation at
                                <strong>{{ $booking->unit->unit_name }}</strong> is officially confirmed. See you there!
                            </p>

                            <!-- Confirmed badge with reference -->
                            <table width="100%" cellpadding="0" cellspacing="0" style="background:#EBF5EE;border:1.5px solid #84A98C;border-radius:10px;margin-bottom:24px;">
                                <tr>
                                    <td style="padding:16px 20px;">
                                        <p style="margin:0 0 4px;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.08em;color:#52796F;">Booking Reference</p>
                                        <p style="margin:0;font-size:20px;font-weight:800;font-family:monospace;letter-spacing:3px;color:#26332F;">{{ $booking->booking_reference }}</p>
                                        <p style="margin:6px 0 0;font-size:12px;color:#52796F;font-weight:600;">✓ Payment Verified · Status: Confirmed</p>
                                    </td>
                                </tr>
                            </table>

                            <!-- Full stay details -->
                            <table width="100%" cellpadding="0" cellspacing="0" style="background:#F9FAFB;border:1px solid #E3E9E5;border-radius:10px;margin-bottom:20px;">
                                <tr>
                                    <td style="padding:16px 20px;">
                                        <p style="margin:0 0 10px;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.06em;color:#6B7280;">Reservation Details</p>
                                        <table width="100%" cellpadding="0" cellspacing="0">
                                            <tr>
                                                <td style="font-size:13px;color:#374151;padding:3px 0;"><strong>Property:</strong></td>
                                                <td style="font-size:13px;color:#26332F;text-align:right;padding:3px 0;">{{ $booking->unit->unit_name }}</td>
                                            </tr>
                                            <tr>
                                                <td style="font-size:13px;color:#374151;padding:3px 0;"><strong>Address:</strong></td>
                                                <td style="font-size:13px;color:#26332F;text-align:right;padding:3px 0;">{{ $booking->unit->address }}, {{ $booking->unit->city }}</td>
                                            </tr>
                                            <tr>
                                                <td style="font-size:13px;color:#374151;padding:3px 0;"><strong>Check-in:</strong></td>
                                                <td style="font-size:13px;color:#26332F;text-align:right;padding:3px 0;">{{ $booking->check_in_date->format('l, F j, Y') }} (After {{ $booking->unit->check_in_time_label }})</td>
                                            </tr>
                                            <tr>
                                                <td style="font-size:13px;color:#374151;padding:3px 0;"><strong>Check-out:</strong></td>
                                                <td style="font-size:13px;color:#26332F;text-align:right;padding:3px 0;">{{ $booking->check_out_date->format('l, F j, Y') }} (Before {{ $booking->unit->check_out_time_label }})</td>
                                            </tr>
                                            <tr>
                                                <td style="font-size:13px;color:#374151;padding:3px 0;"><strong>Guests:</strong></td>
                                                <td style="font-size:13px;color:#26332F;text-align:right;padding:3px 0;">{{ $booking->guest_count }} guest{{ $booking->guest_count > 1 ? 's' : '' }}</td>
                                            </tr>
                                            @if($booking->hasSecurityDeposit())
                                                <tr>
                                                    <td style="font-size:13px;color:#374151;padding:3px 0;"><strong>Security Deposit (refundable):</strong></td>
                                                    <td style="font-size:13px;color:#26332F;text-align:right;padding:3px 0;">₱{{ number_format($booking->security_deposit, 2) }}</td>
                                                </tr>
                                            @endif
                                            <tr>
                                                <td style="font-size:13px;color:#374151;padding:6px 0 0;border-top:1px solid #E3E9E5;"><strong>Amount Paid:</strong></td>
                                                <td style="font-size:15px;font-weight:800;color:#52796F;text-align:right;padding:6px 0 0;border-top:1px solid #E3E9E5;">₱{{ number_format($booking->totalDueAmount(), 2) }} ✓</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>

                            @if($booking->unit->location_notes)
                            <table width="100%" cellpadding="0" cellspacing="0" style="background:#FFFBEB;border:1px solid #FDE68A;border-radius:10px;margin-bottom:24px;">
                                <tr>
                                    <td style="padding:14px 18px;font-size:13px;color:#374151;line-height:1.6;">
                                        <strong>📍 Host Arrival Instructions:</strong><br>
                                        {{ $booking->unit->location_notes }}
                                    </td>
                                </tr>
                            </table>
                            @endif

                            <!-- CTA -->
                            <table width="100%" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td align="center">
                                        <a href="{{ $accessUrl }}" style="display:inline-block;background:#52796F;color:#ffffff;text-decoration:none;padding:14px 36px;border-radius:10px;font-weight:700;font-size:14px;letter-spacing:0.3px;">
                                            View Reservation & Host Contact →
                                        </a>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background:#F5F7F5;border-top:1px solid #E3E9E5;padding:20px 32px;text-align:center;">
                            <p style="margin:0 0 6px;font-size:13px;font-weight:700;color:#26332F;">🏠 Puyo Dabaw</p>
                            <p style="margin:0;font-size:11px;color:#6B7280;">We wish you a fantastic stay! Reach out to your host for any questions.</p>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>

</body>
</html>
