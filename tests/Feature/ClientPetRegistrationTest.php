<?php

use App\Models\Client;
use App\Models\Pet;
use App\Models\Role;
use App\Models\User;

it('creates a client and a pet from the same registration form', function () {
    Role::create(['name' => 'Administrador']);

    $user = User::factory()->create();

    $response = $this->actingAs($user)->post('/clients', [
        'name' => 'Ana',
        'last_name' => 'García',
        'phone' => '555123456',
        'address' => 'Calle 123',
        'email' => 'ana@example.com',
        'password' => 'secret123',
        'pet_name' => 'Max',
        'pet_breed' => 'Labrador',
        'pet_age' => 3,
        'pet_weight' => 25,
        'pet_gender' => 'Male',
        'pet_allergic' => false,
        'pet_observations' => 'Muy activo',
    ]);

    $this->assertEquals(302, $response->getStatusCode());

    $client = Client::where('email', 'ana@example.com')->first();
    expect($client)->not->toBeNull();
    $pet = Pet::where('client_id', $client->id)->where('name', 'Max')->first();
    expect($pet)->not->toBeNull();
    expect($pet->gender)->toBe('Male')
        ->and($pet->gender_label)->toBe('Macho');
});

it('allows creating a client and pet without a password', function () {
    Role::create(['name' => 'Administrador']);

    $user = User::factory()->create();

    $response = $this->actingAs($user)->post('/clients', [
        'name' => 'Luis',
        'last_name' => 'Mendoza',
        'phone' => '555654321',
        'address' => 'Avenida 456',
        'email' => 'luis@example.com',
        'pet_name' => 'Nina',
        'pet_breed' => 'Poodle',
        'pet_age' => 2,
        'pet_weight' => 8,
        'pet_gender' => 'Female',
        'pet_allergic' => true,
        'pet_observations' => 'Juguetona',
    ]);

    $this->assertEquals(302, $response->getStatusCode());

    $client = Client::where('email', 'luis@example.com')->first();
    expect($client)->not->toBeNull();
    expect($client->password)->toBeNull();
    $pet = Pet::where('client_id', $client->id)->where('name', 'Nina')->first();
    expect($pet)->not->toBeNull();
    expect($pet->gender)->toBe('Female')
        ->and($pet->gender_label)->toBe('Hembra');
});

it('rejects invalid client phone numbers and email addresses', function () {
    Role::create(['name' => 'Administrador']);

    $user = User::factory()->create();

    $response = $this->actingAs($user)->post('/clients', [
        'name' => 'Ana',
        'last_name' => 'García',
        'phone' => '12abc345678',
        'address' => 'Calle 123',
        'email' => 'correo-invalido',
        'pet_name' => 'Max',
        'pet_breed' => 'Labrador',
        'pet_age' => 3,
        'pet_weight' => 25,
        'pet_gender' => 'Male',
        'pet_allergic' => false,
    ]);

    $response->assertSessionHasErrors(['phone', 'email']);
    expect(Client::count())->toBe(0);
});

it('authorizes updating and deleting a client using the client model', function () {
    Role::create(['name' => 'Administrador']);

    $user = User::factory()->create();
    $client = Client::create([
        'name' => 'Ana',
        'last_name' => 'García',
        'phone' => '555123456',
        'address' => 'Calle 123',
        'email' => 'ana@example.com',
    ]);
    $client->pets()->create([
        'name' => 'Max',
        'breed' => 'Labrador',
        'age' => 3,
        'weight' => 25,
        'gender' => 'Male',
    ]);

    $response = $this->actingAs($user)->put("/clients/{$client->id}", [
        'name' => 'Ana María',
        'last_name' => 'García',
        'phone' => '555123456',
        'address' => 'Calle 123',
        'email' => 'ana@example.com',
        'pet_name' => 'Max',
        'pet_breed' => 'Labrador',
        'pet_age' => 3,
        'pet_weight' => 25,
        'pet_gender' => 'Male',
        'pet_allergic' => false,
    ]);

    $response->assertRedirect(route('clients.index'));
    expect($client->fresh()->name)->toBe('Ana María');

    $response = $this->actingAs($user)->delete("/clients/{$client->id}");

    $response->assertRedirect(route('clients.index'));
    expect(Client::find($client->id))->toBeNull();
});
