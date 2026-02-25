<?php

use App\Models\User;

test('registers a user', function () {
    visit('/register')
        ->fill('name', 'John Doe')
        ->fill('email', 'joe@example.com')
        ->fill('password', 'pass1234@')
        ->press('@register-button')
        ->assertPathIs('/ideas');

    expect(User::count())->toBe(1);

    $this->assertAuthenticated();
});
