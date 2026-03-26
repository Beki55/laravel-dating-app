<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Your Dating App Account</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background-color: #ff6b6b;
            color: white;
            padding: 20px;
            text-align: center;
            border-radius: 8px 8px 0 0;
        }
        .content {
            background-color: #f9f9f9;
            padding: 30px;
            border-radius: 0 0 8px 8px;
            text-align: center;
        }
        .otp-code {
            font-size: 32px;
            font-weight: bold;
            color: #ff6b6b;
            background-color: #fff;
            padding: 15px 25px;
            border: 2px dashed #ff6b6b;
            border-radius: 8px;
            margin: 20px 0;
            display: inline-block;
            letter-spacing: 3px;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            color: #666;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>🔥 Dating App</h1>
    </div>
    
    <div class="content">
        <h2>Verify Your Email Address</h2>
        <p>Thank you for signing up! Please use the OTP code below to verify your email address:</p>
        
        <div class="otp-code">{{ $otp }}</div>
        
        <p><strong>This code will expire in 10 minutes.</strong></p>
        <p>If you didn't request this code, please ignore this email.</p>
    </div>
    
    <div class="footer">
        <p>&copy; {{ date('Y') }} Dating App. All rights reserved.</p>
    </div>
</body>
</html>
