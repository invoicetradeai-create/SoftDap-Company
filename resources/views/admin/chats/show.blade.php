@extends('layouts.admin')

@section('title', 'Conversation Details')
  <link href="{{ asset('assets/img/favicon.png') }}" rel="icon">
  <link href="{{ asset('assets/img/apple-touch-icon.png') }}" rel="apple-touch-icon">


@section('content')
<h2 style="margin-bottom:25px;">💬 Conversation</h2>

<!-- USER INFO -->
<div class="card" style="margin-bottom:25px;">
    <h3 style="margin-bottom:15px;">👤 User Information</h3>
    <p><strong>Name:</strong> {{ $sessionInfo->user_name ?? 'Not provided' }}</p>
    <p><strong>Email:</strong> {{ $sessionInfo->user_email ?? 'Not provided' }}</p>
    <p><strong>Phone:</strong> {{ $sessionInfo->user_phone ?? 'Not provided' }}</p>
    <p><strong>IP:</strong> {{ $sessionInfo->user_ip }}</p>
    <p><strong>Session ID:</strong> {{ $sessionId }}</p>
</div>

<!-- CHAT -->
<div class="card" style="max-height:600px;overflow-y:auto;">
@forelse($messages as $message)

    <!-- USER -->
    <div style="margin-bottom:20px;">
        <div style="font-weight:600;color:var(--accent-color);margin-bottom:6px;">
            👤 User
        </div>
        <div style="
            background:#eef6ff;
            padding:14px;
            border-radius:12px;
            max-width:75%;
            box-shadow:0 3px 10px rgba(0,0,0,0.05);">
            {{ $message->user_message }}
        </div>
        <small style="color:#999;">
            {{ $message->created_at->format('d M Y, h:i A') }}
        </small>
    </div>

    <!-- BOT -->
    <div style="margin-bottom:25px;text-align:right;">
        <div style="font-weight:600;color:#6c5ce7;margin-bottom:6px;">
            🤖 Bot
        </div>
        <div style="
            background:#f5f3ff;
            padding:14px;
            border-radius:12px;
            display:inline-block;
            max-width:75%;
            text-align:left;
            box-shadow:0 3px 10px rgba(0,0,0,0.05);">
            {!! $message->bot_response !!}
        </div>
    </div>

@empty
    <p style="text-align:center;color:#999;">No messages found</p>
@endforelse
</div>

<script>
    const chatBox = document.querySelector('.card:last-child');
    chatBox.scrollTop = chatBox.scrollHeight;
</script>
@endsection
