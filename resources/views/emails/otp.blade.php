<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OTP Verification</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .container {
            background-color: #f9f9f9;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .header h1 {
            color: #4CAF50;
            margin: 0;
            font-size: 28px;
        }
        .content {
            background-color: white;
            padding: 25px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .otp-code {
            background-color: #4CAF50;
            color: white;
            font-size: 32px;
            font-weight: bold;
            padding: 15px 30px;
            text-align: center;
            border-radius: 8px;
            letter-spacing: 8px;
            margin: 20px 0;
        }
        .info {
            background-color: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 12px;
            margin: 15px 0;
            border-radius: 4px;
        }
        .footer {
            text-align: center;
            color: #666;
            font-size: 12px;
            margin-top: 20px;
        }
        .greeting {
            font-size: 16px;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>ToDoEase</h1>
            <p style="color: #666; margin: 5px 0;">Email Verification</p>
        </div>
        
        <div class="content">
            <div class="greeting">
                @if($userName)
                    <p>Hello <strong>{{ $userName }}</strong>,</p>
                @else
                    <p>Hello,</p>
                @endif
            </div>
            
            <p>Thank you for registering with ToDoEase! To complete your registration, please verify your email address using the OTP code below:</p>
            
            <div class="otp-code">
                {{ $otpCode }}
            </div>
            
            <div class="info">
                <strong>⚠️ Important:</strong>
                <ul style="margin: 10px 0; padding-left: 20px;">
                    <li>This OTP code will expire in <strong>10 minutes</strong></li>
                    <li>Do not share this code with anyone</li>
                    <li>If you didn't request this code, please ignore this email</li>
                </ul>
            </div>
            
            <p>Enter this code in the verification page to activate your account and start using ToDoEase.</p>
        </div>
        
        <div class="footer">
            <p>© {{ date('Y') }} ToDoEase. All rights reserved.</p>
            <p>This is an automated email, please do not reply to this message.</p>
        </div>
    </div>
</body>
</html>
