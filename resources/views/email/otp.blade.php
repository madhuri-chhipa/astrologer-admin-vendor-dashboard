<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your OTP</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 20px auto; padding: 20px; border: 1px solid #ddd; border-radius: 8px; }
        .otp-code { font-size: 24px; font-weight: bold; color: #007bff; letter-spacing: 2px; text-align: center; margin: 20px 0; }
        .footer { font-size: 12px; color: #777; text-align: center; margin-top: 20px; }
    </style>
</head>
<body>
<div class="container">
    <h2>Your One-Time Password</h2>
    <p>Hello,</p>
    <p>Please use the following code to complete your login. This code is valid for 10 minutes.</p>
    <div class="otp-code">{{ $otp }}</div>
    <p>If you did not request this code, you can safely ignore this email.</p>
    <p>Thanks,<br>The {{ config('app.name') }} Team</p>
</div>
<div class="footer">
    <p>&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
</div>
</body>
</html>
