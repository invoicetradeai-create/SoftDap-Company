<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChatMessage extends Model
{
    protected $fillable = [
        'session_id',
        'user_ip',
        'user_name',
        'user_email',
        'user_phone',
        'user_message',
        'bot_response',
        'is_read'
    ];

    // public $timestamps = false;
    
    // Helper method - unread chats count
    public static function getUnreadCount()
    {
        return self::where('is_read', false)->count();
    }
    
    // Session ke sath saare messages
    public static function getSessionChats($sessionId)
    {
        return self::where('session_id', $sessionId)
                   ->orderBy('created_at', 'desc')
                   ->get();
    }
}