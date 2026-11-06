<?php

test('registration screen can be rendered', function () {
    $response = $this->get(route('member.register'));

    $response->assertOk();
});

test('new users can register', function () {
    $response = $this->post(route('member.register'), [
        'name' => 'John Doe',
        'instagram' => 'johndoe',
        'email' => 'test@example.com',
        'phone' => '081234567890',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $response->assertSessionHasNoErrors()
        ->assertRedirect(route('member.dashboard', absolute: false));

    $this->assertAuthenticated();
});


test('member registration requires an Instagram account', function () {
    $this->post(route('member.register'), [
        'name' => 'John Doe', 'email' => 'test@example.com', 'phone' => '081234567890',
        'password' => 'password', 'password_confirmation' => 'password',
    ])->assertSessionHasErrors('instagram');
    $this->assertGuest();
    $this->assertDatabaseMissing('users', ['email' => 'test@example.com']);
});
