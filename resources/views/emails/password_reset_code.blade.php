<!DOCTYPE html>
<html>
<head>
    <title>Password Reset Code</title>
</head>
<body>
    <h1>Password Reset Code</h1>
    <p>Your password reset code is: <strong>{{ $code }}</strong></p>
    <p>This code is valid for 15 minutes.</p>
    <p>If you didn't request a password reset, you can safely ignore this email.</p>
    <p>Thank you,<br>{{ config('app.name') }}</p>
</body>
</html>