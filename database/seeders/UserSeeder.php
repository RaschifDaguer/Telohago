<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Usuario;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Usuario administrador
        Usuario::create([
            'nombre' => 'Admin',
            'apellido' => 'Sistema',
            'correo' => 'admin@telohago.com',
            'contrasena' => Hash::make('password'),
            'telefono' => '3001234567',
            'direccion' => 'Centro de la ciudad',
            'zona' => 'Centro',
            'es_cliente' => false,
            'es_trabajador' => false,
            'es_admin' => true,
            'estado' => 'activo',
            'fecha_registro' => now(),
        ]);

        // Clientes
        Usuario::create([
            'nombre' => 'María',
            'apellido' => 'González',
            'correo' => 'maria@example.com',
            'contrasena' => Hash::make('password'),
            'telefono' => '3012345678',
            'direccion' => 'Calle 10 #20-30',
            'zona' => 'El Poblado',
            'es_cliente' => true,
            'es_trabajador' => false,
            'es_admin' => false,
            'estado' => 'activo',
            'fecha_registro' => now(),
        ]);

        Usuario::create([
            'nombre' => 'Carlos',
            'apellido' => 'Rodríguez',
            'correo' => 'carlos@example.com',
            'contrasena' => Hash::make('password'),
            'telefono' => '3023456789',
            'direccion' => 'Carrera 15 #45-67',
            'zona' => 'Laureles',
            'es_cliente' => true,
            'es_trabajador' => false,
            'es_admin' => false,
            'estado' => 'activo',
            'fecha_registro' => now(),
        ]);

        // Trabajadores
        Usuario::create([
            'nombre' => 'Juan',
            'apellido' => 'Pérez',
            'correo' => 'juan@example.com',
            'contrasena' => Hash::make('password'),
            'telefono' => '3034567890',
            'direccion' => 'Barrio Buenos Aires',
            'zona' => 'Buenos Aires',
            'es_cliente' => false,
            'es_trabajador' => true,
            'es_admin' => false,
            'estado' => 'activo',
            'fecha_registro' => now(),
        ]);

        Usuario::create([
            'nombre' => 'Ana',
            'apellido' => 'Martínez',
            'correo' => 'ana@example.com',
            'contrasena' => Hash::make('password'),
            'telefono' => '3045678901',
            'direccion' => 'Sector Castilla',
            'zona' => 'Castilla',
            'es_cliente' => false,
            'es_trabajador' => true,
            'es_admin' => false,
            'estado' => 'activo',
            'fecha_registro' => now(),
        ]);

        Usuario::create([
            'nombre' => 'Pedro',
            'apellido' => 'López',
            'correo' => 'pedro@example.com',
            'contrasena' => Hash::make('password'),
            'telefono' => '3056789012',
            'direccion' => 'Comuna 13',
            'zona' => 'San Javier',
            'es_cliente' => false,
            'es_trabajador' => true,
            'es_admin' => false,
            'estado' => 'activo',
            'fecha_registro' => now(),
        ]);
    }
}
