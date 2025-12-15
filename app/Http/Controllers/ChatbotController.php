<?php

namespace App\Http\Controllers;

use App\Models\ChatMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ChatbotController extends Controller
{
    public function sendMessage(Request $request)
    {
        try {
            $request->validate([
                'message' => 'required|string|max:1000',
                'session_id' => 'required|string',
                'user_name' => 'nullable|string|max:100',
                'user_email' => 'nullable|email|max:100',
                'user_phone' => 'nullable|string|max:20',
            ]);

            $message = $request->input('message');
            $sessionId = $request->input('session_id');
            $userIp = $request->ip();

            // Bot response generate karna
            $botResponse = $this->generateResponse($message);

            // Database mein save karna
            $chatMessage = ChatMessage::create([
                'session_id' => $sessionId,
                'user_ip' => $userIp,
                'user_name' => $request->input('user_name'),
                'user_email' => $request->input('user_email'),
                'user_phone' => $request->input('user_phone'),
                'user_message' => $message,
                'bot_response' => $botResponse,
                'is_read' => false
            ]);

            // BOSS KO EMAIL NOTIFICATION
            $this->sendNotificationToBoss($chatMessage);

            return response()->json([
                'success' => true,
                'reply' => $botResponse
            ]);

        } catch (\Exception $e) {
            Log::error('Chatbot Error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'reply' => 'Sorry, something went wrong. Please try again.'
            ], 500);
        }
    }

    
    private function generateResponse($message)
    {
        $lowerCaseMsg = strtolower($message);

        // Project/Solution queries
        if (strpos($lowerCaseMsg, 'project') !== false || 
            strpos($lowerCaseMsg, 'solution') !== false || 
            strpos($lowerCaseMsg, 'price') !== false || 
            strpos($lowerCaseMsg, 'quote') !== false || 
            strpos($lowerCaseMsg, 'custom') !== false || 
            strpos($lowerCaseMsg, 'cost') !== false) {
            return "To ensure we provide the best solution, please get in touch with our dedicated team. You can contact us via our <a href='/contact' style='color: #fff; font-weight: bold;'>Contact Page</a>.";
        }

        // Support/Technical issues
        if (strpos($lowerCaseMsg, 'error') !== false || 
            strpos($lowerCaseMsg, 'bug') !== false || 
            strpos($lowerCaseMsg, 'not working') !== false || 
            strpos($lowerCaseMsg, 'issue') !== false) {
            return "I see you're facing a technical issue. For immediate assistance, please visit our <a href='/support' style='color: #fff; font-weight: bold;'>Support Portal</a>, or contact our 24/7 technical team.";
        }

        // Services/Capabilities
        if (strpos($lowerCaseMsg, 'service') !== false || 
            strpos($lowerCaseMsg, 'develop') !== false || 
            strpos($lowerCaseMsg, 'mobile') !== false || 
            strpos($lowerCaseMsg, 'web') !== false || 
            strpos($lowerCaseMsg, 'tech stack') !== false) {
            return "We offer a full range of services including Custom Web/Mobile App Development, UI/UX Design, and Cloud/DevOps. You can explore our expertise on the <a href='/features' style='color: #fff; font-weight: bold;'>Services Page</a>.";
        }

        // Greetings
        if (strpos($lowerCaseMsg, 'hello') !== false || 
            strpos($lowerCaseMsg, 'hi') !== false || 
            strpos($lowerCaseMsg, 'thanks') !== false || 
            strpos($lowerCaseMsg, 'thank you') !== false) {
            return "Hello! I'm your digital assistant. How can I help you find information about SoftDAP's services or portfolio?";
        }

        // Default response
        return "Thank you for your message! Our system is designed to route complex queries to the right human expert. For general inquiries, could you rephrase your question, or visit our <a href='/faq' style='color: #fff; font-weight: bold;'>FAQ section</a>?";
    }

    public function getChatHistory(Request $request)
    {
        $sessionId = $request->input('session_id');
        
        $history = ChatMessage::where('session_id', $sessionId)
            ->orderBy('created_at', 'asc')
            ->get();

        return response()->json([
            'success' => true,
            'history' => $history
        ]);
    }
    
    // EMAIL NOTIFICATION BOSS KO
    private function sendNotificationToBoss($chatMessage)
    {
        try {
            $bossEmail = env('BOSS_EMAIL', 'boss@softdap.com');
            
            $details = [
                'session_id' => $chatMessage->session_id,
                'user_name' => $chatMessage->user_name ?? 'Anonymous User',
                'user_email' => $chatMessage->user_email ?? 'Not Provided',
                'user_phone' => $chatMessage->user_phone ?? 'Not Provided',
                'user_ip' => $chatMessage->user_ip,
                'message' => $chatMessage->user_message,
                'timestamp' => $chatMessage->created_at
            ];
            
            Mail::send('emails.new-chat-notification', $details, function($message) use ($bossEmail, $details) {
                $message->to($bossEmail)
                        ->subject('🔔 New Chat - ' . $details['user_name']);
            });
            
        } catch (\Exception $e) {
            Log::error('Email notification failed: ' . $e->getMessage());
        }
    }
}