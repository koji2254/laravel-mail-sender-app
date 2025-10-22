<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Email Platform</title>
</head>
<body style="margin:0; padding:0; background-color:#f7f7f7; font-family: Arial, Helvetica, sans-serif;">

    <table role="presentation" cellpadding="0" cellspacing="0" width="100%" style="background-color:#f7f7f7; padding: 40px 0;">
        <tr>
            <td align="center">

                <table role="presentation" cellpadding="0" cellspacing="0" width="600" style="background-color:#ffffff; border-radius:8px; overflow:hidden; box-shadow:0 2px 10px rgba(0,0,0,0.1);">
                    <!-- Header -->
                    <tr>
                        <td style="background-color:#6b46c1; padding: 20px 30px; text-align:center;">
                            <h1 style="color:#ffffff; font-size:24px; margin:0;">Welcome to Our Email Platform</h1>
                        </td>
                    </tr>

                    <!-- Body -->
                    <tr>
                        <td style="padding: 30px; color:#333333;">
                            <p style="font-size:16px; line-height:1.6; margin-bottom:16px;">
                                Thank you for using our email platform. We're excited to have you on board!
                            </p>

                            <p style="font-size:16px; line-height:1.6; margin-bottom:16px;">
                                Feel free to reach out if you have any questions or need assistance.
                            </p>

                            <p style="font-size:16px; line-height:1.6; margin-bottom:24px;">
                                Best regards,<br>
                                <strong>Your Company Team</strong>
                            </p>

                            <!-- Message Box -->
                            <div style="background-color:#f3f0ff; border-left:4px solid #6b46c1; padding:15px 20px; border-radius:6px;">
                                <h2 style="font-size:18px; color:#4b0082; margin-top:0; margin-bottom:8px;">Your Message:</h2>
                                <p style="font-size:15px; color:#333333; margin:0;">{{ $mailBody }}</p>
                            </div>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background-color:#f1f1f1; padding: 20px 30px; text-align:center; font-size:13px; color:#666;">
                            © {{ date('Y') }} Your Company. All rights reserved.<br>
                            <a href="#" style="color:#6b46c1; text-decoration:none;">Visit our website</a>
                        </td>
                    </tr>

                </table>

            </td>
        </tr>
    </table>

</body>
</html>
