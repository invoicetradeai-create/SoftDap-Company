<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Conversations</title>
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
            font-size: 1.8rem;
        }
        .navbar a {
            color: white;
            text-decoration: none;
            padding: 0.5rem 1rem;
            background: rgba(255,255,255,0.2);
            border-radius: 5px;
        }
        .container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 2rem;
        }
        .conversations-list {
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        .conversation-item {
            padding: 1.5rem;
            border-bottom: 1px solid #eee;
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 1rem;
            transition: background 0.3s;
            cursor: pointer;
        }
        .conversation-item:hover {
            background: #f8f9fa;
        }
        .conversation-item:last-child {
            border-bottom: none;
        }
        .conv-info h3 {
            color: #333;
            margin-bottom: 0.5rem;
        }
        .conv-info p {
            color: #666;
            font-size: 0.9rem;
            margin: 0.25rem 0;
        }
        .conv-meta {
            text-align: right;
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }
        .badge {
            padding: 0.4rem 0.8rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: bold;
            display: inline-block;
        }
        .badge-unread {
            background: #ff6b6b;
            color: white;
        }
        .badge-read {
            background: #51cf66;
            color: white;
        }
        .time {
            color: #999;
            font-size: 0.85rem;
        }
        .btn {
            padding: 0.5rem 1rem;
            background: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-size: 0.85rem;
            display: inline-block;
            text-align: center;
        }
        .btn:hover {
            background: #5568d3;
        }
        .btn-delete {
            background: #ff6b6b;
            border: none;
            cursor: pointer;
        }
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            color: #999;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h1>💬 All Conversations</h1>
        <a href="{{ route('admin.dashboard') }}">← Back to Dashboard</a>
    </div>

    <div class="container">
        <div class="conversations-list">
            @forelse($sessions as $session)
                <div class="conversation-item" onclick="window.location='{{ route('admin.chats.show', $session->session_id) }}'">
                    <div class="conv-info">
                        <h3>{{ $session->user_name ?? 'Anonymous User' }}</h3>
                        <p>📧 {{ $session->user_email ?? 'No email' }}</p>
                        <p>📱 {{ $session->user_phone ?? 'No phone' }}</p>
                        <p>🌐 {{ $session->user_ip }}</p>
                        <p>💬 {{ $session->message_count }} messages</p>
                    </div>
                    <div class="conv-meta">
                        @if($session->unread_count > 0)
                            <span class="badge badge-unread">{{ $session->unread_count }} New</span>
                        @else
                            <span class="badge badge-read">Read</span>
                        @endif
                        <span class="time">{{ \Carbon\Carbon::parse($session->last_message_time)->diffForHumans() }}</span>
                        <a href="{{ route('admin.chats.show', $session->session_id) }}" class="btn" onclick="event.stopPropagation()">
                            View Chat
                        </a>
                        <form action="{{ route('admin.chats.destroy', $session->session_id) }}" 
                              method="POST" 
                              onsubmit="return confirm('Delete this conversation?')"
                              onclick="event.stopPropagation()">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-delete">Delete</button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="empty-state">
                    <h2>No conversations yet</h2>
                    <p>Chat messages will appear here</p>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        <div style="margin-top: 2rem;">
            {{ $sessions->links() }}
        </div>
    </div>
</body>
</html>