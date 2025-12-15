<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Conversation Details</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f6fa;
        }
        .navbar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 1.5rem 2rem;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .navbar h1 {
            font-size: 1.5rem;
        }
        .navbar a {
            color: white;
            text-decoration: none;
            padding: 0.5rem 1rem;
            background: rgba(255,255,255,0.2);
            border-radius: 5px;
        }
        .container {
            max-width: 900px;
            margin: 2rem auto;
            padding: 0 2rem;
        }
        .user-info {
            background: white;
            padding: 1.5rem;
            border-radius: 12px;
            margin-bottom: 2rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .user-info h2 {
            margin-bottom: 1rem;
            color: #333;
        }
        .user-info p {
            color: #666;
            margin: 0.5rem 0;
        }
        .chat-container {
            background: white;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            max-height: 600px;
            overflow-y: auto;
        }
        .message {
            margin-bottom: 1.5rem;
            padding: 1rem;
            border-radius: 10px;
        }
        .message.user {
            background: #e3f2fd;
            margin-left: 2rem;
        }
        .message.bot {
            background: #f3e5f5;
            margin-right: 2rem;
        }
        .message-label {
            font-weight: bold;
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
        }
        .message.user .message-label {
            color: #1976d2;
        }
        .message.bot .message-label {
            color: #7b1fa2;
        }
        .message-text {
            color: #333;
            line-height: 1.6;
        }
        .message-time {
            font-size: 0.8rem;
            color: #999;
            margin-top: 0.5rem;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h1>💬 Conversation with {{ $sessionInfo->user_name ?? 'Anonymous' }}</h1>
        <a href="{{ route('admin.chats.index') }}">← Back to All Chats</a>
    </div>

    <div class="container">
        <!-- User Info Card -->
        <div class="user-info">
            <h2>👤 User Information</h2>
            <p><strong>Name:</strong> {{ $sessionInfo->user_name ?? 'Not provided' }}</p>
            <p><strong>Email:</strong> {{ $sessionInfo->user_email ?? 'Not provided' }}</p>
            <p><strong>Phone:</strong> {{ $sessionInfo->user_phone ?? 'Not provided' }}</p>
            <p><strong>IP Address:</strong> {{ $sessionInfo->user_ip }}</p>
            <p><strong>Session ID:</strong> {{ $sessionId }}</p>
        </div>

        <!-- Chat Messages -->
        <div class="chat-container">
            @forelse($messages as $message)
                <!-- User Message -->
                <div class="message user">
                    <div class="message-label">👤 User</div>
                    <div class="message-text">{{ $message->user_message }}</div>
                    <div class="message-time">{{ $message->created_at->format('M d, Y - h:i A') }}</div>
                </div>

                <!-- Bot Response -->
                <div class="message bot">
                    <div class="message-label">🤖 Bot</div>
                    <div class="message-text">{!! $message->bot_response !!}</div>
                </div>
            @empty
                <p style="text-align: center; color: #999; padding: 2rem;">No messages in this conversation</p>
            @endforelse
        </div>
    </div>

    <script>
        // Auto scroll to bottom
        document.querySelector('.chat-container').scrollTop = document.querySelector('.chat-container').scrollHeight;
    </script>
</body>
</html>