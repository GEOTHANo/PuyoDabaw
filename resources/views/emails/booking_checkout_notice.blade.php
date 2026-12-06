<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Renter Checked Out – Puyo Dabaw</title>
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
                                <span style="font-size:28px;">🔑</span>
                            </div>
                            <h1 style="margin:0;font-size:22px;font-weight:800;color:#ffffff;letter-spacing:-0.3px;">Renter Checked Out</h1>
                            <p style="margin:8px 0 0;font-size:13px;color:rgba(255,255,255,0.85);">The security deposit is ready to be settled.</p>
                        </td>
                    </tr>

                    <!-- Body -->
                    <tr>
                        <td style="padding:32px;">
                            <p style="margin:0 0 20px;font-size:15px;line-height:1.7;color:#26332F;">
                                Hello <strong>{{ $hostName }}</strong>,
                            </p>
                            <p style="margin:0 0 24px;font-size:15px;line-height:1.7;color:#374151;">
                                The renter for booking <strong>{{ $booking->booking_reference }}</strong> at
                                <strong>{{ $booking->unit->unit_name }}</strong> has confirmed their check-out.
                                Please inspect the unit and settle the security deposit.
                            </p>

                            <!-- Booking details -->
                            <table width="100%" cellpadding="0" cellspacing="0" style="background:#F9FAFB;border:1px solid #E3E9E5;border-radius:10px;margin-bottom:20px;">
                                <tr>
                                    <td style="padding:16px 20px;">
                                        <p style="margin:0 0 10px;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.06em;color:#6B7280;">Reservation Details</p>
                                        <table width="100%" cellpadding="0" cellspacing="0">
                                            <tr>
                                                <td style="font-size:13px;color:#374151;padding:3px 0;"><strong>Booking:</strong></td>
                                                <td style="font-size:13px;color:#26332F;text-align:right;padding:3px 0;font-family:monospace;">{{ $booking->booking_reference }}</td>
                                            </tr>
                                            <tr>
                                                <td style="font-size:13px;color:#374151;padding:3px 0;"><strong>Property:</strong></td>
                                                <td style="font-size:13px;color:#26332F;text-align:right;padding:3px 0;">{{ $booking->unit->unit_name }}</td>
                                            </tr>
                                            <tr>
                                                <td style="font-size:13px;color:#374151;padding:3px 0;"><strong>Renter:</strong></td>
                                                <td style="font-size:13px;color:#26332F;text-align:right;padding:3px 0;">{{ $booking->renter_name }}</td>
                                            </tr>
                                            <tr>
                                                <td style="font-size:13px;color:#374151;padding:3px 0;"><strong>Check-out:</strong></td>
                                                <td style="font-size:13px;color:#26332F;text-align:right;padding:3px 0;">{{ $booking->checkout_confirmed_at->format('l, F j, Y g:i A') }}</td>
                                            </tr>
                                            <tr>
                                                <td style="font-size:13px;color:#374151;padding:6px 0 0;border-top:1px solid #E3E9E5;"><strong>Deposit to settle:</strong></td>
                                                <td style="font-size:15px;font-weight:800;color:#52796F;text-align:right;padding:6px 0 0;border-top:1px solid #E3E9E5;">₱{{ number_format($booking->security_deposit, 2) }}</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>

                            <!-- Refund destination -->
                            @if($booking->refund_method)
                                <table width="100%" cellpadding="0" cellspacing="0" style="background:#EBF5EE;border:1.5px solid #84A98C;border-radius:10px;margin-bottom:24px;">
                                    <tr>
                                        <td style="padding:16px 20px;">
                                            <p style="margin:0 0 8px;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.08em;color:#52796F;">Renter's Refund Destination</p>
                                            <p style="margin:0;font-size:14px;color:#26332F;">
                                                <strong>{{ $booking->refundMethodLabel() }}</strong> &bull; {{ $booking->maskedRefundAccountNumber() }}<br>
                                                <span style="font-size:12px;color:#52796F;">Account name: {{ $booking->refund_account_name }}</span>
                                            </p>
                                        </td>
                                    </tr>
                                </table>
                            @endif

                            @if($booking->refund_notes)
                                <table width="100%" cellpadding="0" cellspacing="0" style="background:#F5F7F5;border:1px solid #E3E9E5;border-radius:10px;margin-bottom:24px;">
                                    <tr>
                                        <td style="padding:14px 18px;font-size:13px;color:#374151;line-height:1.6;">
                                            <strong>Renter note:</strong><br>
                                            {{ $booking->refund_notes }}
                                        </td>
                                    </tr>
                                </table>
                            @endif

                            <!-- CTA -->
                            <table width="100%" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td align="center">
                                        <a href="{{ url('/manager/bookings/' . $booking->id) }}" style="display:inline-block;background:#52796F;color:#ffffff;text-decoration:none;padding:14px 36px;border-radius:10px;font-weight:700;font-size:14px;letter-spacing:0.3px;">
                                            Settle Deposit &amp; Close Stay →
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
                            <p style="margin:0;font-size:11px;color:#6B7280;">Settle the deposit from the reservation page once you have inspected the unit.</p>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>

</body>
</html>
