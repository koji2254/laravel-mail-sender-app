<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Password Reset Successful</title>
    <style>
        body {
            background-color: #f4f6f8;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
        }
        .email-container {
            background-color: #ffffff;
            max-width: 600px;
            margin: 40px auto;
            border-radius: 10px;
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.05);
            overflow: hidden;
        }
        .header {
            background-color: #000000;
            color: #ffffff;
            text-align: center;
            padding: 20px 0;
        }
        .header h1 {
            margin: 0;
            font-size: 22px;
        }
        .content {
            padding: 30px 25px;
            color: #333333;
        }
        .content h2 {
            margin-top: 0;
            color: #000000;
        }
        .content p {
            line-height: 1.6;
            font-size: 15px;
        }
        .footer {
            background-color: #f1f1f1;
            text-align: center;
            font-size: 13px;
            color: #666666;
            padding: 15px;
        }
        .footer a {
            color: #000000;
            text-decoration: none;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="header">
            <h1>Your Platform Name</h1>
        </div>

        <div class="content">
            <h2>Hello, {{ $userName }} 👋</h2>
            <p>
                This is to confirm that your password was successfully reset on
                <strong>{{ $resetTime }}</strong>.
            </p>

            <p>If this action was not performed by you, please contact our support team immediately.</p>

            <p style="margin-top: 25px;">
                Stay secure,<br>
                <strong>Your Platform Team</strong>
            </p>
        </div>

        <div class="footer">
            &copy; {{ date('Y') }} Your Platform Name. All rights reserved.<br>
            <a href="{{ url('/') }}">Visit our website</a>
        </div>
    </div>
</body>
</html>
