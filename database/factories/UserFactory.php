<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\Role;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * Fábrica para el modelo User
 * @extends Factory<User> se utiliza para generar instancias de usuarios con datos ficticios para pruebas y desarrollo
 */
class UserFactory extends Factory
{
    /**
     *  El nombre del modelo que esta fábrica representa.
     * @var class-string<User> almacena la clase del modelo User que esta fábrica generará
     */
    protected static ?string $password;

    /**
     * Define el estado predeterminado del modelo.
     * @return array<string, mixed> un arreglo asociativo que representa los atributos predeterminados del modelo User
    */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'last_name' => fake()->lastName(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'role_id' => Role::firstOrCreate(['name' => 'Administrador'])->id,
            'remember_token' => Str::random(10),
        ];
    }

    /**
     *  Indica que el usuario no ha verificado su correo electrónico.
     * @return static devuelve la instancia de la fábrica con el estado modificado para indicar que
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}
