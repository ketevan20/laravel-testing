<?php

use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\SessionsController;
use App\Http\Controllers\IdeaController;
use Illuminate\Support\Facades\Route;
use App\Models\Idea;
use Illuminate\Support\Facades\Gate;

// $idea = session()->get('ideas', []);
// session()->push('ideas', $idea);

Route::get('/', function() {
    return 'home page';
});

Route::middleware('auth')->group(function() {
    Route::get('/ideas', [IdeaController::class, 'index'])->name('home');
    Route::get('/ideas/create', [IdeaController::class, 'create']);
    Route::get("/ideas/{idea}", [IdeaController::class, 'show']);
    Route::get("/ideas/{idea}/edit", [IdeaController::class, 'edit']);
    Route::patch("/ideas/{idea}", [IdeaController::class, 'update']);
    Route::post('ideas', [IdeaController::class, 'store']);
    Route::delete('ideas/{idea}', [IdeaController::class, 'destroy']);

    Route::delete('/logout', [SessionsController::class, 'destroy']);
});

// Route::resource('ideas', IdeaController::class);

Route::middleware('guest')->group(function() {
    Route::get('/register', [RegisteredUserController::class, 'create']);
    Route::post('/register', [RegisteredUserController::class, 'store']);

    Route::get('/login', [SessionsController::class, 'create'])->name('login');
    Route::post('/login', [SessionsController::class, 'store']);
});


// Route::get('/admin', function() {
//     return 'Private admin only area';
// })->can('view-admin');

Route::get('/admin', function() {
    Gate::authorize('view-admin');
    return 'Private admin only area';
});


Route::view('/about', 'about')->name('about');
Route::view('/contact', 'contact')->name('contact');

// Route::get("/delete-ideas", function () {
//     // session()->forget('ideas');
//     Idea::truncate();
//     return redirect('/');
// });

// Route::view('/', 'welcome', [
//     'greeting' => 'Hello',
//     'person' => request('person')
// ])->name('home');