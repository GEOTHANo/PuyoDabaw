<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Request Update – Puyo Dabaw</title>
</head>
<body style="margin:0;padding:0;background-color:#F5F7F5;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif;color:#26332F;">

    <table width="100%" cellpadding="0" cellspacing="0" style="background-color:#F5F7F5;padding:32px 16px;">
        <tr>
            <td align="center">
                <table width="580" cellpadding="0" cellspacing="0" style="max-width:580px;width:100%;background:#ffffff;border-radius:16px;overflow:hidden;border:1px solid #E3E9E5;box-shadow:0 4px 16px rgba(0,0,0,0.06);">

                    <!-- Header -->
                    <tr>
                        <td style="background:#374151;padding:32px 32px 24px;text-align:center;">
                            <div style="display:inline-block;background:rgba(255,255,255,0.12);border-radius:12px;padding:10px 14px;margin-bottom:12px;">
                                <span style="font-size:28px;">📋</span>
                            </div>
                            <h1 style="margin:0;font-size:22px;font-weight:800;color:#ffffff;letter-spacing:-0.3px;">Booking Request Declined</h1>
                            <p style="margin:8px 0 0;font-size:13px;color:rgba(255,255,255,0.75);">Reference: <strong>{{ $booking->booking_reference }}</strong></p>
                        </td>
                    </tr>

                    <!-- Body -->
                    <tr>
                        <td style="padding:32px;">
                            <p style="margin:0 0 20px;font-size:15px;line-height:1.7;color:#26332F;">
                                Hello <strong>{{ $booking->renter_name }}</strong>,
                            </p>
                            <p style="margin:0 0 24px;font-size:15px;line-height:1.7;color:#374151;">
                                Thank you for your interest in <strong>{{ $booking->unit->unit_name }}</strong>.
                                Unfortunately, the host is unable to accommodate your booking request for the requested dates.
                            </p>

                            @if($remarks)
                            <table width="100%" cellpadding="0" cellspacing="0" style="background:#F9FAFB;border-left:4px solid #9CA3AF;border-radius:0 8px 8px 0;margin-bottom:24px;">
                                <tr>
                                    <td style="padding:14px 18px;font-size:14px;color:#374151;line-height:1.6;">
                                        <strong>Host Remarks:</strong><br>
                                        {{ $remarks }}
                                    </td>
                                </tr>
                            </table>
                            @endif

                            <p style="margin:0 0 28px;font-size:14px;color:#6B7280;line-height:1.6;">
                                You're welcome to browse other available properties on Puyo Dabaw. We have a wide selection of accommodations in Davao and across the Philippines.
                            </p>

                            <!-- CTA -->
                            <table width="100%" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td align="center">
                                        <a href="{{ url('/') }}" style="display:inline-block;background:#52796F;color:#ffffff;text-decoration:none;padding:14px 36px;border-radius:10px;font-weight:700;font-size:14px;letter-spacing:0.3px;">
                                            Browse Available Properties →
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
                            <p style="margin:0;font-size:11px;color:#6B7280;">Curated vacation rentals in Davao and across the Philippines.</p>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>

</body>
</html>
