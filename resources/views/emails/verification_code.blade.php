<!DOCTYPE html>
<html>
<head>
    <title>Email Verification Code</title>
</head>
<body>
    <h1>Email Verification Code</h1>
    <p>Your verification code is: <strong>{{ $code }}</strong></p>
    <p>This code is valid for 15 minutes.</p>
    <p>If you didn't request this code, you can safely ignore this email.</p>
    <p>Thank you,<br>{{ config('app.name') }}</p>
</body>
</html>