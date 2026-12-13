<?php

use App\Models\Client;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

it('allows clients to sign in through the standard login form', function () {
    $client = Client::create([
        'name' => 'Ana',
        'last_name' => 'García',
        'phone' => '555123456',
        'address' => 'Calle 123',
        'email' => 'ana@example.com',
        'password' => 'secret123',
    ]);

    $response = $this->post(route('login'), [
        'email' => $client->email,
        'password' => 'secret123',
    ]);

    $this->assertAuthenticatedAs($client, 'client');
    $response->assertRedirect(route('client.dashboard'));
});

it('always sends clients to their dashboard after login', function () {
    $client = Client::create([
        'name' => 'Ana',
        'last_name' => 'García',
        'phone' => '555123456',
        'address' => 'Calle 123',
        'email' => 'ana@example.com',
        'password' => 'secret123',
    ]);

    $response = $this->withSession(['url.intended' => route('dashboard')])
        ->post(route('login'), [
            'email' => $client->email,
            'password' => 'secret123',
        ]);

    $response->assertRedirect(route('client.dashboard'));
    $this->assertAuthenticatedAs($client, 'client');
});

it('rejects invalid client credentials without authenticating a guard', function () {
    $client = Client::create([
        'name' => 'Ana',
        'last_name' => 'García',
        'phone' => '555123456',
        'address' => 'Calle 123',
        'email' => 'ana@example.com',
        'password' => 'secret123',
    ]);

    $this->post(route('login'), [
        'email' => $client->email,
        'password' => 'incorrecta',
    ])->assertSessionHasErrors('email');

    $this->assertGuest('web');
    $this->assertGuest('client');
});

it('registers a client when all submitted data matches an unregistered profile', function () {
    $client = Client::create([
        'name' => 'Ana',
        'last_name' => 'García',
        'phone' => '555123456',
        'address' => 'Calle 123',
        'email' => 'ana@example.com',
    ]);

    $response = $this->post(route('register'), [
        'name' => 'Ana',
        'last_name' => 'García',
        'phone' => '555123456',
        'address' => 'Calle 123',
        'email' => 'ANA@EXAMPLE.COM',
        'password' => 'StrongPass123!',
        'password_confirmation' => 'StrongPass123!',
    ]);

    $response->assertRedirect(route('client.dashboard'));
    $this->assertAuthenticatedAs($client, 'client');
    expect(Client::count())->toBe(1);
    expect(Hash::check('StrongPass123!', $client->fresh()->password))->toBeTrue();
});

it('allows a deleted client to register again with the same email and data', function () {
    $client = Client::create([
        'name' => 'Ana',
        'last_name' => 'García',
        'phone' => '555123456',
        'address' => 'Calle 123',
        'email' => 'ana@example.com',
        'password' => 'ExistingPass123!',
    ]);
    $client->delete();

    $response = $this->post(route('register'), [
        'name' => 'Ana',
        'last_name' => 'García',
        'phone' => '555123456',
        'address' => 'Calle 123',
        'email' => 'ANA@EXAMPLE.COM',
        'password' => 'StrongPass123!',
        'password_confirmation' => 'StrongPass123!',
    ]);

    $response->assertRedirect(route('client.dashboard'));
    $this->assertAuthenticatedAs(Client::first(), 'client');
    expect(Client::count())->toBe(1);
    expect(Client::first()->email)->toBe('ana@example.com');
    expect(Hash::check('StrongPass123!', Client::first()->password))->toBeTrue();
});

it('rejects registration when submitted identity data does not match the existing profile', function (array $changes) {
    $client = Client::create([
        'name' => 'Ana',
        'last_name' => 'García',
        'phone' => '555123456',
        'address' => 'Calle 123',
        'email' => 'ana@example.com',
    ]);

    $response = $this->post(route('register'), array_merge([
        'name' => 'Ana',
        'last_name' => 'García',
        'phone' => '555123456',
        'address' => 'Calle 123',
        'email' => $client->email,
        'password' => 'StrongPass123!',
        'password_confirmation' => 'StrongPass123!',
    ], $changes));

    $response->assertSessionHasErrors('email');
    $this->assertGuest('client');
    expect($client->fresh()->password)->toBeNull();
})->with([
    'name differs' => [['name' => 'Lucía']],
    'last name differs' => [['last_name' => 'López']],
    'phone differs' => [['phone' => '555999999']],
    'address differs' => [['address' => 'Otra calle']],
]);

it('rejects attempts to register a client profile that already has a password', function () {
    $client = Client::create([
        'name' => 'Ana',
        'last_name' => 'García',
        'phone' => '555123456',
        'address' => 'Calle 123',
        'email' => 'ana@example.com',
        'password' => 'ExistingPass123!',
    ]);

    $response = $this->post(route('register'), [
        'name' => 'Ana',
        'last_name' => 'García',
        'phone' => '555123456',
        'address' => 'Calle 123',
        'email' => 'ana@example.com',
        'password' => 'AnotherPass123!',
        'password_confirmation' => 'AnotherPass123!',
    ]);

    $response->assertSessionHasErrors('email');
    $response->assertSessionHasErrors([
        'email' => 'Este correo ya existe. Prueba a restablecer tu contraseña o ponte en contacto con la peluquería.',
    ]);
    expect(Hash::check('ExistingPass123!', $client->fresh()->password))->toBeTrue();
});

it('continues to authenticate staff through the standard login form', function () {
    $role = Role::create(['name' => 'Administrador']);
    $user = User::factory()->create(['role_id' => $role->id]);

    $response = $this->post(route('login'), [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $this->assertAuthenticatedAs($user, 'web');
    $response->assertRedirect(route('dashboard'));
});
