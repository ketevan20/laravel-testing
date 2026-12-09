<?php

use App\Models\User;

it('registers a user', function() {
    visit('/register')
        ->fill('name', 'Keti samukashvili')
        ->fill('email', 'keti@gmail.com')
        ->fill('password', 'password')
        ->press('@register-button')
        ->assertPathIs('/ideas');

    expect(User::where('email', 'keti@gmail.com')->exists())->toBe(true);

    $this->assertAuthenticated();
});