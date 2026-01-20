<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome</title>
</head>

<body style="margin:0; padding:0; background-color:#f3f4f6; font-family: Arial, Helvetica, sans-serif;">

<!-- Wrapper -->
<table width="100%" cellpadding="0" cellspacing="0" style="padding:20px;">
    <tr>
        <td align="center">

            <!-- Card -->
            <table width="100%" cellpadding="0" cellspacing="0"
                   style="max-width:600px; background:#ffffff; border-radius:12px; overflow:hidden; box-shadow:0 10px 25px rgba(0,0,0,0.08);">

                <!-- Header -->
                <tr>
                    <td style="background:#4f46e5; padding:24px; text-align:center;">
                        <h1 style="margin:0; color:#ffffff; font-size:24px;">
                            Welcome 🎉
                        </h1>
                    </td>
                </tr>

                <!-- Content -->
                <tr>
                    <td style="padding:32px; color:#374151;">
                        <h2 style="margin-top:0; font-size:20px;">
                            Hello {{ $user->name }},
                        </h2>

                        <p style="font-size:15px; line-height:1.6;">
                            We’re excited to have you on board. Your account has been
                            successfully created and you’re all set to explore our platform.
                        </p>

                        <p style="font-size:15px; line-height:1.6;">
                            Click the button below to get started:
                        </p>

                        <!-- Button -->
                        <div style="text-align:center; margin:32px 0;">
                            <a href="{{ url('/dashboard') }}"
                               style="
                               background:#4f46e5;
                               color:#ffffff;
                               padding:14px 28px;
                               text-decoration:none;
                               border-radius:8px;
                               font-size:15px;
                               display:inline-block;
                               ">
                                Go to Dashboard
                            </a>
                        </div>

                        <p style="font-size:14px; color:#6b7280;">
                            If you have any questions, feel free to reply to this email —
                            we’re always happy to help.
                        </p>

                        <p style="margin-top:24px; font-size:14px;">
                            Regards,<br>
                            <strong>Your App Team</strong>
                        </p>
                    </td>
                </tr>

                <!-- Footer -->
                <tr>
                    <td style="background:#f9fafb; padding:20px; text-align:center; font-size:12px; color:#9ca3af;">
                        © {{ date('Y') }} Your App. All rights reserved.
                    </td>
                </tr>

            </table>

        </td>
    </tr>
</table>

</body>
</html>
