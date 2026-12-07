<?php

use Illuminate\Support\Facades\Route;
use App\Models\Idea;

// $idea = session()->get('ideas', []);
// session()->push('ideas', $idea);


// index
Route::get('/ideas', function () {
    $ideas = Idea::all();

    return view('ideas.index', [
        'greeting' => 'Hello',
        'ideas' => $ideas,
        'person' => request('person', 'World')
    ]);
})->name('home');

// create
Route::get('/ideas/create', function() {
    return view('ideas.create');
});

// show
Route::get("/ideas/{idea}", function(Idea $idea) {   
    return view('ideas.show', [
        'idea' => $idea
    ]);
});

// edit
Route::get("/ideas/{idea}/edit", function(Idea $idea) {   
    return view('ideas.edit', [
        'idea' => $idea
    ]);
});

// update
Route::patch("/ideas/{idea}", function(Idea $idea) {   
    $idea->update([
        'description' => request('description')
    ]);
    return redirect("/ideas/{$idea->id}");
});

// store
Route::post('ideas', function() {
    Idea::create([
        'description' => request('description'),
        'state' => 'pending',
    ]);

    return redirect('/ideas');
});

// destroy
Route::delete('ideas/{idea}', function(Idea $idea) {
    $idea->delete();
    return redirect('/ideas');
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