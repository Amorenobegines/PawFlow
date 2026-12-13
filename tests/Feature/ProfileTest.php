<?php

use App\Models\User;
use App\Models\Client;

test('profile page is displayed', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->get('/profile');

    $response->assertOk();
});

test('profile information can be updated', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->patch('/profile', [
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect('/profile');

    $user->refresh();

    $this->assertSame('Test User', $user->name);
    $this->assertSame('test@example.com', $user->email);
    $this->assertNull($user->email_verified_at);
});

test('email verification status is unchanged when the email address is unchanged', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->patch('/profile', [
            'name' => 'Test User',
            'email' => $user->email,
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect('/profile');

    $this->assertNotNull($user->refresh()->email_verified_at);
});

test('user can delete their account', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->delete('/profile', [
            'password' => 'password',
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect('/');

    $this->assertGuest();
    $this->assertNull($user->fresh());
});

test('correct password must be provided to delete account', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->from('/profile')
        ->delete('/profile', [
            'password' => 'wrong-password',
        ]);

    $response
        ->assertSessionHasErrorsIn('userDeletion', 'password')
        ->assertRedirect('/profile');

    $this->assertNotNull($user->fresh());
});

test('client can view and update their profile', function () {
    $client = Client::create([
        'name' => 'Cliente',
        'last_name' => 'Anterior',
        'email' => 'client@example.com',
        'password' => 'password',
    ]);

    $this->actingAs($client, 'client')
        ->get(route('client.profile.edit'))
        ->assertOk()
        ->assertSee('Apellidos')
        ->assertSee('Teléfono')
        ->assertSee('Dirección')
        ->assertSee('Actualizar Contraseña')
        ->assertSee('Eliminar Cuenta')
        ->assertSee(route('client.password.update'))
        ->assertSee(route('client.profile.destroy'));

    $this->actingAs($client, 'client')
        ->patch(route('client.profile.update'), [
            'name' => 'Nombre actualizado',
            'last_name' => 'Apellido actualizado',
            'email' => 'updated-client@example.com',
            'phone' => '612345678',
            'address' => 'Calle de prueba 1',
        ])
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('client.profile.edit'));

    $client->refresh();

    $this->assertSame('Nombre actualizado', $client->name);
    $this->assertSame('Apellido actualizado', $client->last_name);
    $this->assertSame('updated-client@example.com', $client->email);
    $this->assertSame('612345678', $client->phone);
    $this->assertSame('Calle de prueba 1', $client->address);
});

test('client can change their password', function () {
    $client = Client::create([
        'name' => 'Cliente',
        'last_name' => 'Prueba',
        'email' => 'password-client@example.com',
        'password' => 'old-password',
    ]);

    $this->actingAs($client, 'client')
        ->put(route('client.password.update'), [
            'current_password' => 'old-password',
            'password' => 'NewPassword123!',
            'password_confirmation' => 'NewPassword123!',
        ])
        ->assertSessionHasNoErrors()
        ->assertRedirect();

    $this->assertTrue(password_verify('NewPassword123!', $client->fresh()->password));
});

test('client profile rejects phone numbers that are not exactly nine digits', function (string $phone) {
    $client = Client::create([
        'name' => 'Cliente',
        'last_name' => 'Prueba',
        'email' => 'phone-client@example.com',
        'password' => 'password',
    ]);

    $this->actingAs($client, 'client')
        ->patch(route('client.profile.update'), [
            'name' => $client->name,
            'last_name' => $client->last_name,
            'email' => $client->email,
            'phone' => $phone,
        ])
        ->assertSessionHasErrors('phone');
})->with([
    'too short' => ['12345678'],
    'too long' => ['1234567890'],
    'contains letters' => ['12345abcd'],
]);

test('client cannot change to a password missing a required character type', function (string $password) {
    $client = Client::create([
        'name' => 'Cliente',
        'last_name' => 'Prueba',
        'email' => 'weak-password-client@example.com',
        'password' => 'old-password',
    ]);

    $this->actingAs($client, 'client')
        ->put(route('client.password.update'), [
            'current_password' => 'old-password',
            'password' => $password,
            'password_confirmation' => $password,
        ])
        ->assertSessionHasErrorsIn('updatePassword', 'password');
})->with([
    'missing lowercase' => ['PASSWORD123!'],
    'missing uppercase' => ['password123!'],
    'missing number' => ['Password!!!!'],
    'missing symbol' => ['Password123'],
]);

test('client can delete their account with their current password', function () {
    $client = Client::create([
        'name' => 'Cliente',
        'last_name' => 'Prueba',
        'email' => 'delete-client@example.com',
        'password' => 'password',
    ]);

    $this->actingAs($client, 'client')
        ->delete(route('client.profile.destroy'), [
            'password' => 'password',
        ])
        ->assertSessionHasNoErrors()
        ->assertRedirect('/');

    $this->assertGuest('client');
    $this->assertNull($client->fresh());
});
