<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ChatbotController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Chatbot Routes
Route::post('/chatbot/send', [ChatbotController::class, 'sendMessage']);
Route::get('/chatbot/history', [ChatbotController::class, 'getChatHistory']);
// Agar aap sirf POST method use karna chahte hain (Recommended)
Route::post('/chatbot/send', [ChatbotController::class, 'sendMessage']);

// Agar aap GET method bhi allow karna chahte hain (Not Recommended for data submission)
Route::match(['get', 'post'], '/chatbot/send', [ChatbotController::class, 'sendMessage']);