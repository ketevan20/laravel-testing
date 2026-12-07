<?php

use App\Http\Controllers\IdeaController;
use Illuminate\Support\Facades\Route;
use App\Models\Idea;

// $idea = session()->get('ideas', []);
// session()->push('ideas', $idea);


Route::get('/ideas', [IdeaController::class, 'index'])->name('home');
Route::get('/ideas/create', [IdeaController::class, 'create']);
Route::get("/ideas/{idea}", [IdeaController::class, 'show']);
Route::get("/ideas/{idea}/edit", [IdeaController::class, 'edit']);
Route::patch("/ideas/{idea}", [IdeaController::class, 'update']);
Route::post('ideas', [IdeaController::class, 'store']);
Route::delete('ideas/{idea}', [IdeaController::class, 'destroy']);
// Route::resource('ideas', IdeaController::class);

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