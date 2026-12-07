<?php

use Illuminate\Support\Facades\Route;
use App\Models\Idea;

Route::get('/', function () {
    // $idea = session()->get('ideas', []);
    // $ideas = Idea::where('state', 'pending')->get();
    $ideas = Idea::all();


    return view('ideas', [
        'greeting' => 'Hello',
        'ideas' => $ideas,
        'person' => request('person', 'World')
    ]);
})->name('home');

// Route::view('/', 'welcome', [
//     'greeting' => 'Hello',
//     'person' => request('person')
// ])->name('home');

Route::view('/about', 'about')->name('about');

Route::view('/contact', 'contact')->name('contact');

Route::post('ideas', function() {
    // session()->push('ideas', $idea);
    Idea::create([
        'description' => request('idea'),
        'state' => 'pending',
    ]);

    return redirect('/');
});

Route::get("/delete-ideas", function () {
    session()->forget('ideas');
    return redirect('/');
});