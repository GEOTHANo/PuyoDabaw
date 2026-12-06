<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Booking Access Code – Puyo Dabaw</title>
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
                                <span style="font-size:28px;">🏠</span>
                            </div>
                            <h1 style="margin:0;font-size:22px;font-weight:800;color:#ffffff;letter-spacing:-0.3px;">Booking Request Received</h1>
                            <p style="margin:8px 0 0;font-size:13px;color:rgba(255,255,255,0.85);">Your request is under host review</p>
                        </td>
                    </tr>

                    <!-- Body -->
                    <tr>
                        <td style="padding:32px;">

                            <p style="margin:0 0 20px;font-size:15px;line-height:1.7;color:#26332F;">
                                Hello <strong>{{ $booking->renter_name }}</strong>,
                            </p>
                            <p style="margin:0 0 24px;font-size:15px;line-height:1.7;color:#374151;">
                                Thank you for your reservation request at <strong>{{ $booking->unit->unit_name }}</strong>
                                in <strong>{{ $booking->unit->city }}, Philippines</strong>.
                                Your host will review your request shortly.
                            </p>

                            <!-- ===== REFERENCE + CODE BOX ===== -->
                            <table width="100%" cellpadding="0" cellspacing="0" style="background:#F5F7F5;border:2px solid #52796F;border-radius:14px;margin:0 0 28px;overflow:hidden;">
                                <!-- Top: Reference -->
                                <tr>
                                    <td style="padding:18px 24px 12px;border-bottom:1px solid #E3E9E5;">
                                        <p style="margin:0 0 4px;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.08em;color:#52796F;">Booking Reference</p>
                                        <p style="margin:0;font-size:22px;font-weight:800;font-family:monospace;letter-spacing:3px;color:#26332F;">{{ $booking->booking_reference }}</p>
                                        <p style="margin:4px 0 0;font-size:11px;color:#6B7280;">Keep this reference for future lookups</p>
                                    </td>
                                </tr>
                                <!-- Bottom: Access Code -->
                                <tr>
                                    <td style="padding:18px 24px;background:#52796F;">
                                        <p style="margin:0 0 6px;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.08em;color:rgba(255,255,255,0.75);">Your 6-Digit Access Code</p>
                                        <p style="margin:0;font-size:42px;font-weight:900;font-family:monospace;letter-spacing:10px;color:#ffffff;">{{ $accessCode }}</p>
                                        <p style="margin:8px 0 0;font-size:12px;color:rgba(255,255,255,0.75);">
                                            ⏱ Expires in 60 minutes &nbsp;·&nbsp; Use to track your booking status anytime
                                        </p>
                                    </td>
                                </tr>
                            </table>

                            <!-- How to use -->
                            <table width="100%" cellpadding="0" cellspacing="0" style="background:#EBF5EE;border:1px solid #84A98C;border-radius:10px;margin-bottom:24px;">
                                <tr>
                                    <td style="padding:14px 18px;">
                                        <p style="margin:0 0 6px;font-size:12px;font-weight:700;color:#416259;text-transform:uppercase;letter-spacing:0.06em;">📋 How to use your code</p>
                                        <ol style="margin:0;padding-left:18px;font-size:13px;color:#374151;line-height:1.8;">
                                            <li>Click <strong>Track Booking Status</strong> below</li>
                                            <li>Enter your reference: <strong>{{ $booking->booking_reference }}</strong></li>
                                            <li>Enter your access code: <strong>{{ $accessCode }}</strong></li>
                                            <li>View your booking status, host contact, and payment details</li>
                                        </ol>
                                    </td>
                                </tr>
                            </table>

                            <!-- Stay summary -->
                            <table width="100%" cellpadding="0" cellspacing="0" style="background:#F9FAFB;border:1px solid #E3E9E5;border-radius:10px;margin-bottom:28px;">
                                <tr>
                                    <td style="padding:16px 20px;">
                                        <p style="margin:0 0 10px;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.06em;color:#6B7280;">Stay Summary</p>
                                        <table width="100%" cellpadding="0" cellspacing="0">
                                            <tr>
                                                <td style="font-size:13px;color:#374151;padding:3px 0;"><strong>Property:</strong></td>
                                                <td style="font-size:13px;color:#26332F;text-align:right;padding:3px 0;">{{ $booking->unit->unit_name }}</td>
                                            </tr>
                                            <tr>
                                                <td style="font-size:13px;color:#374151;padding:3px 0;"><strong>Check-in:</strong></td>
                                                <td style="font-size:13px;color:#26332F;text-align:right;padding:3px 0;">{{ $booking->check_in_date->format('D, M j, Y') }}</td>
                                            </tr>
                                            <tr>
                                                <td style="font-size:13px;color:#374151;padding:3px 0;"><strong>Check-out:</strong></td>
                                                <td style="font-size:13px;color:#26332F;text-align:right;padding:3px 0;">{{ $booking->check_out_date->format('D, M j, Y') }}</td>
                                            </tr>
                                            <tr>
                                                <td style="font-size:13px;color:#374151;padding:3px 0;"><strong>Guests:</strong></td>
                                                <td style="font-size:13px;color:#26332F;text-align:right;padding:3px 0;">{{ $booking->guest_count }} guest{{ $booking->guest_count > 1 ? 's' : '' }} · {{ $booking->night_count }} night{{ $booking->night_count > 1 ? 's' : '' }}</td>
                                            </tr>
                                            @if($booking->hasSecurityDeposit())
                                                <tr>
                                                    <td style="font-size:13px;color:#374151;padding:3px 0;"><strong>Security Deposit (refundable):</strong></td>
                                                    <td style="font-size:13px;color:#26332F;text-align:right;padding:3px 0;">₱{{ number_format($booking->security_deposit, 2) }}</td>
                                                </tr>
                                            @endif
                                            <tr>
                                                <td style="font-size:13px;color:#374151;padding:6px 0 0;border-top:1px solid #E3E9E5;"><strong>Total Amount:</strong></td>
                                                <td style="font-size:15px;font-weight:800;color:#52796F;text-align:right;padding:6px 0 0;border-top:1px solid #E3E9E5;">₱{{ number_format($booking->totalDueAmount(), 2) }}</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>

                            <!-- CTA Button -->
                            <table width="100%" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td align="center">
                                        <a href="{{ $accessUrl }}" style="display:inline-block;background:#52796F;color:#ffffff;text-decoration:none;padding:14px 36px;border-radius:10px;font-weight:700;font-size:14px;letter-spacing:0.3px;">
                                            Track Booking Status →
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
                            <p style="margin:0;font-size:11px;color:#6B7280;line-height:1.6;">
                                Curated vacation rentals in Davao and across the Philippines.<br>
                                Never share your access code with anyone. If you did not make this booking, you can safely ignore this email.
                            </p>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>

</body>
</html>
