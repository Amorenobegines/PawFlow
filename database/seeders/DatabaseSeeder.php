<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

/** Sembrador de la base de datos de la aplicación */
class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     *  Ejecuta los sembradores de la base de datos.
     * @return void se encarga de ejecutar los sembradores de la base de datos para poblarla con datos iniciales
     */
    public function run(): void
    {
         $this->call([
            RoleSeeder::class,
            UserSeeder::class,
        ]);
    }

   
}
