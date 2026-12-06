<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Email Verification Code – Puyo Dabaw</title>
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
                                <span style="font-size:28px;">✉️</span>
                            </div>
                            <h1 style="margin:0;font-size:22px;font-weight:800;color:#ffffff;letter-spacing:-0.3px;">Verify Your Email Address</h1>
                            <p style="margin:8px 0 0;font-size:13px;color:rgba(255,255,255,0.85);">One quick step to activate your host account</p>
                        </td>
                    </tr>

                    <!-- Body -->
                    <tr>
                        <td style="padding:32px;">

                            <p style="margin:0 0 20px;font-size:15px;line-height:1.7;color:#26332F;">
                                Hello <strong>{{ $user->name }}</strong>,
                            </p>
                            <p style="margin:0 0 24px;font-size:15px;line-height:1.7;color:#374151;">
                                We received a host registration for <strong>{{ $user->email }}</strong>.
                                Enter the verification code below to confirm this email address is really yours.
                            </p>

                            <!-- ===== CODE BOX ===== -->
                            <table width="100%" cellpadding="0" cellspacing="0" style="background:#F5F7F5;border:2px solid #52796F;border-radius:14px;margin:0 0 28px;overflow:hidden;">
                                <tr>
                                    <td style="padding:22px 24px;background:#52796F;text-align:center;">
                                        <p style="margin:0 0 6px;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.08em;color:rgba(255,255,255,0.75);">Your 6-Digit Verification Code</p>
                                        <p style="margin:0;font-size:42px;font-weight:900;font-family:monospace;letter-spacing:10px;color:#ffffff;">{{ $code }}</p>
                                        <p style="margin:8px 0 0;font-size:12px;color:rgba(255,255,255,0.75);">
                                            ⏱ Expires in {{ $expiryMinutes }} minutes &nbsp;·&nbsp; Keep this code private
                                        </p>
                                    </td>
                                </tr>
                            </table>

                            <!-- How to use -->
                            <table width="100%" cellpadding="0" cellspacing="0" style="background:#EBF5EE;border:1px solid #84A98C;border-radius:10px;margin-bottom:24px;">
                                <tr>
                                    <td style="padding:14px 18px;">
                                        <p style="margin:0 0 6px;font-size:12px;font-weight:700;color:#416259;text-transform:uppercase;letter-spacing:0.06em;">📋 What happens next</p>
                                        <ol style="margin:0;padding-left:18px;font-size:13px;color:#374151;line-height:1.8;">
                                            <li>Sign in to your host portal</li>
                                            <li>Enter the code on the email verification page</li>
                                            <li>Wait for the superadmin to approve your credentials</li>
                                            <li>Start managing your properties</li>
                                        </ol>
                                    </td>
                                </tr>
                            </table>

                            <p style="margin:0 0 24px;font-size:13px;line-height:1.7;color:#6B7280;">
                                The code expires in {{ $expiryMinutes }} minutes. If you did not register as a host on Puyo Dabaw,
                                you can safely ignore this email — no account actions will happen without the code.
                            </p>

                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background:#F5F7F5;border-top:1px solid #E3E9E5;padding:20px 32px;text-align:center;">
                            <p style="margin:0 0 6px;font-size:13px;font-weight:700;color:#26332F;">🏠 Puyo Dabaw</p>
                            <p style="margin:0;font-size:11px;color:#6B7280;line-height:1.6;">
                                Curated vacation rentals in Davao and across the Philippines.<br>
                                Never share your verification code with anyone.
                            </p>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>

</body>
</html>
