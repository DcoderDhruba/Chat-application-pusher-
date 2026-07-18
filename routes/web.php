<?php

use App\Http\Controllers\MessagesController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/', [MessagesController::class, 'index'])->name(config('chatify.routes.prefix'));
Route::post('/idInfo', [MessagesController::class, 'idFetchData']);
Route::post('/sendMessage', [MessagesController::class, 'send'])->name('send.message');
Route::post('/fetchMessages', [MessagesController::class, 'fetch'])->name('fetch.messages');
Route::get('/download/{fileName}', [MessagesController::class, 'download'])->name(config('chatify.attachments.download_route_name'));
Route::post('/chat/auth', [MessagesController::class, 'pusherAuth'])->name('pusher.auth');
Route::post('/makeSeen', [MessagesController::class, 'seen'])->name('messages.seen');
Route::get('/getContacts', [MessagesController::class, 'getContacts'])->name('contacts.get');
Route::post('/updateContacts', [MessagesController::class, 'updateContactItem'])->name('contacts.update');
Route::post('/star', [MessagesController::class, 'favorite'])->name('star');
Route::post('/favorites', [MessagesController::class, 'getFavorites'])->name('favorites');
Route::get('/search', [MessagesController::class, 'search'])->name('search');
Route::post('/shared', [MessagesController::class, 'sharedPhotos'])->name('shared');
Route::post('/deleteConversation', [MessagesController::class, 'deleteConversation'])->name('conversation.delete');
Route::post('/deleteMessage', [MessagesController::class, 'deleteMessage'])->name('message.delete');
Route::post('/updateSettings', [MessagesController::class, 'updateSettings'])->name('avatar.update');
Route::post('/setActiveStatus', [MessagesController::class, 'setActiveStatus'])->name('activeStatus.set');
Route::get('/group/{id}', [MessagesController::class, 'index'])->name('group');
Route::get('/{id}', [MessagesController::class, 'index'])->name('user');

require __DIR__ . '/auth.php';
