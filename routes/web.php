<?php



use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\AdminChatController;

Route::controller(PageController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/about', 'about')->name('about');
    Route::get('/Services', 'Services')->name('Services');
    Route::get('/pricing', 'pricing')->name('pricing');
  
// Contact routes
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');


Route::post('/chatbot/send', [ChatbotController::class, 'sendMessage']);
Route::get('/chatbot/history', [ChatbotController::class, 'getChatHistory']);

// Admin Chat Routes (web.php ke andar add karo)



Route::prefix('admin')->name('admin.')->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [AdminChatController::class, 'dashboard'])
        ->name('dashboard');
    
    // All chats list
    Route::get('/chats', [AdminChatController::class, 'index'])
        ->name('chats.index');
    
    // View specific conversation
    Route::get('/chats/{sessionId}', [AdminChatController::class, 'show'])
        ->name('chats.show');
    
    // Delete conversation
    Route::delete('/chats/{sessionId}', [AdminChatController::class, 'destroy'])
        ->name('chats.destroy');
    
    // Toggle read/unread
    Route::post('/chats/{sessionId}/toggle-read', [AdminChatController::class, 'toggleRead'])
        ->name('chats.toggle-read');
});
});