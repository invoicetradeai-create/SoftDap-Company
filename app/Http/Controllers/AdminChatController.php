<?php

namespace App\Http\Controllers;

use App\Models\ChatMessage;
use Illuminate\Http\Request;

class AdminChatController extends Controller
{
    // All chats dikhana
    public function index()
    {
        // Unique sessions ke basis par group karna
        $sessions = ChatMessage::select('session_id', 'user_name', 'user_email', 'user_phone', 'user_ip')
            ->selectRaw('MAX(created_at) as last_message_time')
            ->selectRaw('COUNT(*) as message_count')
            ->selectRaw('SUM(CASE WHEN is_read = 0 THEN 1 ELSE 0 END) as unread_count')
            ->groupBy('session_id', 'user_name', 'user_email', 'user_phone', 'user_ip')
            ->orderBy('last_message_time', 'desc')
            ->paginate(20);

        return view('admin.chats.index', compact('sessions'));
    }

    // Specific session ki conversation dikhana
    public function show($sessionId)
    {
        $messages = ChatMessage::where('session_id', $sessionId)
            ->orderBy('created_at', 'asc')
            ->get();

        // Messages ko read mark karna
        ChatMessage::where('session_id', $sessionId)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        // Session info
        $sessionInfo = ChatMessage::where('session_id', $sessionId)
            ->select('user_name', 'user_email', 'user_phone', 'user_ip')
            ->first();

        return view('admin.chats.show', compact('messages', 'sessionInfo', 'sessionId'));
    }

    // Delete conversation
    public function destroy($sessionId)
    {
        ChatMessage::where('session_id', $sessionId)->delete();
        return redirect()->route('admin.chats.index')
            ->with('success', 'Conversation deleted successfully');
    }

    // Mark as read/unread
    public function toggleRead($sessionId)
    {
        $hasUnread = ChatMessage::where('session_id', $sessionId)
            ->where('is_read', false)
            ->exists();

        ChatMessage::where('session_id', $sessionId)
            ->update(['is_read' => !$hasUnread]);

        return back()->with('success', 'Status updated');
    }

    // Dashboard stats
    public function dashboard()
    {
        $stats = [
            'total_chats' => ChatMessage::count(),
            'unread_chats' => ChatMessage::where('is_read', false)->count(),
            'total_sessions' => ChatMessage::distinct('session_id')->count('session_id'),
            'today_chats' => ChatMessage::whereDate('created_at', today())->count(),
        ];

        $recentChats = ChatMessage::with([])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentChats'));
    }
}