<?php



use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\AdminChatController;
use App\Http\Controllers\Admin\ContactAdminController;
use App\Http\Controllers\BlogController; // Don't forget this import!
use App\Http\Controllers\Admin\AdminBlogController;


Route::prefix('services')->group(function () {
    Route::view('/backend-development', 'services.backend-development')->name('services.backend');
    Route::view('/frontend-development', 'services.frontend-development')->name('services.frontend');
    Route::view('/mobile-app-development', 'services.mobile-app-development')->name('services.mobile');
    Route::view('/cloud-devops', 'services.devops-cloud')->name('services.devops');
    Route::view('/database-architecture', 'services.database-architecture')->name('services.database');
    Route::view('/qa-security', 'services.qa-security')->name('services.qa');
});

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
;
    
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

Route::prefix('admin')->group(function () {
    Route::get('/contacts', [ContactAdminController::class, 'index'])
        ->name('admin.contacts.index');
});


Route::get('/blogs', [BlogController::class, 'index']);

// Single blog detail page (slug se access hoga)
Route::get('/blogs/{slug}', [BlogController::class, 'show'])->name('blogs.show');


// Frontend Blog Routes
Route::get('/blogs', [BlogController::class, 'index'])->name('blogs.index');
Route::get('/blogs/{slug}', [BlogController::class, 'show'])->name('blogs.show');

// Admin Blog Routes (Add middleware for authentication)
Route::prefix('admin')->name('admin.')->group(function () {
    // Uncomment line below when you have authentication
    // Route::middleware(['auth'])->group(function () {
        
        Route::get('/blogs', [AdminBlogController::class, 'index'])->name('blogs.index');
        Route::get('/blogs/create', [AdminBlogController::class, 'create'])->name('blogs.create');
        Route::post('/blogs', [AdminBlogController::class, 'store'])->name('blogs.store');
        Route::get('/blogs/{id}/edit', [AdminBlogController::class, 'edit'])->name('blogs.edit');
        Route::put('/blogs/{id}', [AdminBlogController::class, 'update'])->name('blogs.update');
        Route::delete('/blogs/{id}', [AdminBlogController::class, 'destroy'])->name('blogs.destroy');
        Route::post('/blogs/{id}/toggle-publish', [AdminBlogController::class, 'togglePublish'])->name('blogs.toggle-publish');
        
    // });
});

});