<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Counsellor Password Reset OTP</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; background: #f0f4ff; padding: 40px; margin: 0; }
        .container { max-width: 480px; margin: 0 auto; background: #fff; border-radius: 20px; padding: 48px; box-shadow: 0 4px 24px rgba(0,0,0,0.08); }
        .logo { font-size: 56px; text-align: center; margin-bottom: 8px; }
        .brand { text-align: center; color: #1565c0; font-size: 20px; font-weight: 700; margin-bottom: 28px; }
        h1 { color: #0d47a1; font-size: 24px; text-align: center; margin-bottom: 8px; }
        .subtitle { color: #546e7a; text-align: center; font-size: 14px; margin-bottom: 32px; }
        .otp-box { background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%); border: 2px dashed #1976d2; border-radius: 16px; padding: 28px; text-align: center; margin: 24px 0; }
        .otp-code { font-size: 42px; font-weight: 800; color: #0d47a1; letter-spacing: 12px; font-family: 'Courier New', monospace; }
        .otp-label { font-size: 13px; color: #1976d2; font-weight: 600; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 12px; }
        p { color: #455a64; line-height: 1.7; font-size: 14px; }
        .warning { background: #fff3e0; border-left: 4px solid #ff9800; padding: 14px 18px; border-radius: 0 10px 10px 0; margin: 20px 0; font-size: 13px; color: #e65100; }
        .footer { text-align: center; color: #90a4ae; font-size: 12px; margin-top: 32px; padding-top: 24px; border-top: 1px solid #e3f2fd; }
        .footer a { color: #1976d2; text-decoration: none; }
    </style>
</head>
<body>
    <div class="container">
        <div class="logo">👨‍⚕️</div>
        <div class="brand">Asra Circle Counsellor Portal</div>
        
        <h1>Password Reset</h1>
        <p class="subtitle">Use the code below to reset your counsellor account password</p>
        
        <div class="otp-box">
            <div class="otp-label">Your 6-Digit OTP</div>
            <div class="otp-code"><?php echo e($otp); ?></div>
        </div>
        
        <p>This code will expire in <strong>10 minutes</strong>. Do not share this code with anyone.</p>
        
        <div class="warning">
            ⚠️ If you didn't request this password reset, please ignore this email or contact support immediately.
        </div>
        
        <div class="footer">
            Need help? <a href="mailto:support@asracircle.com">support@asracircle.com</a><br>
            Asra Circle — Professional Mental Wellness Platform
        </div>
    </div>
</body>
</html><?php /**PATH /home/szw8rj780czy/public_html/aasracircle.com/resources/views/emails/counsellor-password-reset-otp.blade.php ENDPATH**/ ?>