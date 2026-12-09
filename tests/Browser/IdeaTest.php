<?php

use App\Models\User;

it('shows all ideas', function() {
    $this->actingAs($user = User::factory()->create());
    $user->ideas()->create([
        'description' => 'Build a thing',
        'state' => 'pending'
    ]);
    visit('/ideas')
        ->assertSee('Build a thing');
});