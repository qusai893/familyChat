<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ChatController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Broadcast;

Broadcast::routes(['middleware' => ['web', 'auth']]);

Auth::routes();

Route::middleware('auth')->group(function () {
    Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::resource('contacts', ContactController::class);

    Route::get('/chats/{userId?}', [ChatController::class, 'index'])->name('chats.index');
    Route::post('/chats/send', [ChatController::class, 'sendMessage'])->name('chats.send');
    Route::post('/chats/typing', [ChatController::class, 'typingStatus'])->name('chats.typing');
    Route::post('/chats/online-status', [ChatController::class, 'updateOnlineStatus'])->name('chats.onlineStatus');
Route::post('/chats/offline-status',[ChatController::class, 'setOfflineStatus'])->name('chats.offlineStatus');    Route::get('/chats/get-online-statuses', [ChatController::class, 'getOnlineStatuses'])->name('chats.getOnlineStatuses');

    // Okundu işaretleme route'ları
    Route::post('/messages/{message}/read', [ChatController::class, 'markAsRead'])
        ->name('messages.read')
        ->middleware('auth');

    Route::post('/chats/mark-multiple-read', [ChatController::class, 'markMultipleAsRead'])
        ->name('chats.markMultipleRead')
        ->middleware('auth');

    Route::get('/chats/messages/{userId}', [ChatController::class, 'getMessages'])->name('chats.messages');
    Route::get('/chats/get-messages/{userId}', [ChatController::class, 'getMissedMessages'])->name('chats.get-messages');
    Route::get('/chats/sync-messages/{userId}', [ChatController::class, 'syncMessages'])->name('chats.sync-messages');

    Route::post('/contacts/{contact}/accept', [ContactController::class, 'acceptAutoAdded'])->name('contacts.accept');
    Route::post('/contacts/{contact}/block', [ContactController::class, 'blockAutoAdded'])->name('contacts.block');
    Route::post('/contacts/{contact}/remove', [ContactController::class, 'removeAutoAdded'])->name('contacts.remove');
});

Route::get('/', function () {
    return view('welcome');
});

Route::get('/home', function () {
    return view('home');
})->middleware('auth')->name('home');
