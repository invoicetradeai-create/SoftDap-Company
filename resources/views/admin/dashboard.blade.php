<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Chat Management</title>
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
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .navbar h1 {
            font-size: 1.8rem;
        }
        .container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 2rem;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        .stat-card {
            background: white;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }
        .stat-card h3 {
            color: #666;
            font-size: 0.9rem;
            text-transform: uppercase;
            margin-bottom: 0.5rem;
        }
        .stat-card .number {
            font-size: 2.5rem;
            font-weight: bold;
            color: #667eea;
        }
        .recent-chats {
            background: white;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .recent-chats h2 {
            margin-bottom: 1.5rem;
            color: #333;
        }
        .chat-item {
            padding: 1rem;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .chat-item:last-child {
            border-bottom: none;
        }
        .chat-info {
            flex: 1;
        }
        .chat-info strong {
            color: #333;
            font-size: 1rem;
        }
        .chat-info p {
            color: #666;
            margin: 0.25rem 0;
            font-size: 0.9rem;
        }
        .badge {
            padding: 0.4rem 0.8rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: bold;
        }
        .badge-new {
            background: #ff6b6b;
            color: white;
        }
        .badge-read {
            background: #51cf66;
            color: white;
        }
        .btn {
            display: inline-block;
            padding: 0.8rem 1.5rem;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
            transition: all 0.3s;
            border: none;
            cursor: pointer;
            margin-top: 1rem;
        }
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h1>📊 Chat Management Dashboard</h1>
    </div>

    <div class="container">
        <!-- Stats Grid -->
        <div class="stats-grid">
            <div class="stat-card">
                <h3>Total Chats</h3>
                <div class="number">{{ $stats['total_chats'] }}</div>
            </div>
            <div class="stat-card">
                <h3>Unread Messages</h3>
                <div class="number" style="color: #ff6b6b;">{{ $stats['unread_chats'] }}</div>
            </div>
            <div class="stat-card">
                <h3>Active Sessions</h3>
                <div class="number" style="color: #51cf66;">{{ $stats['total_sessions'] }}</div>
            </div>
            <div class="stat-card">
                <h3>Today's Chats</h3>
                <div class="number" style="color: #ffa502;">{{ $stats['today_chats'] }}</div>
            </div>
        </div>

        <!-- Recent Chats -->
        <div class="recent-chats">
            <h2>📬 Recent Chat Messages</h2>
            @forelse($recentChats as $chat)
                <div class="chat-item">
                    <div class="chat-info">
                        <strong>{{ $chat->user_name ?? 'Anonymous User' }}</strong>
                        <p>{{ Str::limit($chat->user_message, 60) }}</p>
                        <p style="color: #999; font-size: 0.8rem;">
                            {{ $chat->created_at->diffForHumans() }} • {{ $chat->user_ip }}
                        </p>
                    </div>
                    @if($chat->is_read)
                        <span class="badge badge-read">Read</span>
                    @else
                        <span class="badge badge-new">New</span>
                    @endif
                </div>
            @empty
                <p style="text-align: center; color: #999; padding: 2rem;">No chats yet</p>
            @endforelse

            <a href="{{ route('admin.chats.index') }}" class="btn">View All Conversations →</a>
        </div>
    </div>
</body>
</html>