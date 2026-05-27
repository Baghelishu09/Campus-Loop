<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Password Reset</title>
</head>
<body style="margin:0; padding:0; background-color:#f4f4f4; font-family:Arial, Helvetica, sans-serif;">

    <table width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#f4f4f4; padding:40px 0;">
        <tr>
            <td align="center">

                <table width="600" cellpadding="0" cellspacing="0" border="0" style="background-color:#ffffff; border-radius:10px; overflow:hidden;">

                    <!-- Header -->
                    <tr>
                        <td align="center" style="background-color:#111827; padding:30px;">
                            <h1 style="color:#ffffff; margin:0; font-size:28px;">
                                Campus Loop
                            </h1>
                        </td>
                    </tr>

                    <!-- Body -->
                    <tr>
                        <td style="padding:40px 35px; color:#333333;">

                            <h2 style="margin-top:0; color:#111827;">
                                Password Reset Request
                            </h2>

                            <p style="font-size:16px; line-height:26px; margin-bottom:25px;">
                                We received a request to reset your password.
                                Click the button below to continue.
                            </p>

                            <!-- Reset Button -->
                            <table width="100%" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td align="center">

                                        <a href="{{ $resetLink }}"
                                           style="
                                                display:inline-block;
                                                background-color:#111827;
                                                color:#ffffff;
                                                text-decoration:none;
                                                padding:16px 32px;
                                                border-radius:8px;
                                                font-size:16px;
                                                font-weight:bold;
                                                margin:20px 0;
                                           ">
                                            Reset Password
                                        </a>

                                    </td>
                                </tr>
                            </table>

                            <p style="font-size:15px; line-height:24px; color:#555555;">
                                This reset link is valid for <strong>10 minutes</strong>.
                            </p>

                            <p style="font-size:15px; line-height:24px; color:#555555;">
                                If the button does not work, copy and paste the link below into your browser:
                            </p>

                            <p style="word-break:break-all; font-size:14px; color:#2563eb;">
                                {{ $resetLink }}
                            </p>

                            <p style="font-size:15px; line-height:24px; color:#555555;">
                                If you did not request a password reset, please ignore this email.
                            </p>

                            <hr style="border:none; border-top:1px solid #e5e7eb; margin:30px 0;">

                            <p style="font-size:13px; color:#9ca3af; line-height:22px;">
                                For security reasons, never share this reset link with anyone.
                            </p>

                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td align="center" style="background-color:#f9fafb; padding:25px;">

                            <p style="margin:0; font-size:14px; color:#6b7280;">
                                © {{ date('Y') }} Campus Loop. All rights reserved.
                            </p>

                        </td>
                    </tr>

                </table>

            </td>
        </tr>
    </table>

</body>
</html>