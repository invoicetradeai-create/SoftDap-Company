<!DOCTYPE html>
<html>
<head>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            padding: 20px;
        }
        .email-container {
            background: white;
            padding: 30px;
            border-radius: 8px;
            max-width: 600px;
            margin: 0 auto;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h2 {
            color: #333;
            border-bottom: 3px solid #007bff;
            padding-bottom: 10px;
        }
        .info-row {
            margin: 15px 0;
            padding: 10px;
            background: #f8f9fa;
            border-left: 4px solid #007bff;
        }
        .label {
            font-weight: bold;
            color: #555;
        }
        .message-box {
            background: #e9f5ff;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
            border-left: 4px solid #0056b3;
        }
        .footer {
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            text-align: center;
            color: #888;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <h2>🔔 New Chat Message!</h2>
        
        <div class="info-row">
            <span class="label">👤 Name:</span> {{ $user_name }}
        </div>
        
        <div class="info-row">
            <span class="label">📧 Email:</span> {{ $user_email }}
        </div>
        
        <div class="info-row">
            <span class="label">📱 Phone:</span> {{ $user_phone }}
        </div>
        
        <div class="info-row">
            <span class="label">🌐 IP:</span> {{ $user_ip }}
        </div>
        
        <div class="info-row">
            <span class="label">🔑 Session:</span> {{ $session_id }}
        </div>
        
        <div class="info-row">
            <span class="label">🕒 Time:</span> {{ $timestamp }}
        </div>
        
        <div class="message-box">
            <strong>💬 Message:</strong><br>
            {{ $message }}
        </div>
        
        <div class="footer">
            <p>SoftDAP Chat System - Automated Notification</p>
        </div>
    </div>
</body>
</html>