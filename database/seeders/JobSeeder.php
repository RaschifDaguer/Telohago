<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Job;

class JobSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $jobs = [
            [
                'id_usuario' => 2, // María González (cliente)
                'id_categoria' => 4, // Pintura
                'titulo' => 'Pintar sala y comedor',
                'descripcion' => 'Necesito pintar la sala y comedor de mi apartamento. Son aproximadamente 60m². Las paredes están en buen estado, solo necesitan pintura. Color blanco o beige.',
                'precio_min' => 300000,
                'precio_max' => 500000,
                'zona_servicio' => 'El Poblado',
                'estado' => 'activo',
                'fecha_creacion' => now()->subDays(2),
            ],
            [
                'id_usuario' => 3, // Carlos Rodríguez (cliente)
                'id_categoria' => 2, // Electricidad
                'titulo' => 'Instalación de tomacorrientes adicionales',
                'descripcion' => 'Necesito instalar 3 tomacorrientes nuevos en la cocina y 2 en la sala. También cambiar el interruptor principal de la habitación.',
                'precio_min' => 150000,
                'precio_max' => 250000,
                'zona_servicio' => 'Laureles',
                'estado' => 'activo',
                'fecha_creacion' => now()->subDays(1),
            ],
            [
                'id_usuario' => 2, // María González (cliente)
                'id_categoria' => 6, // Limpieza
                'titulo' => 'Limpieza profunda de apartamento',
                'descripcion' => 'Limpieza completa de apartamento de 3 habitaciones. Incluye cocina, baños, pisos, ventanas y muebles.',
                'precio_min' => 120000,
                'precio_max' => 180000,
                'zona_servicio' => 'El Poblado',
                'estado' => 'activo',
                'fecha_creacion' => now()->subHours(12),
            ],
            [
                'id_usuario' => 3, // Carlos Rodríguez (cliente)
                'id_categoria' => 1, // Construcción y Reformas
                'titulo' => 'Construir estantería en madera',
                'descripcion' => 'Necesito construir una estantería de madera para el estudio. Medidas: 2m ancho x 2.5m alto x 30cm profundidad. Material: MDF o madera similar.',
                'precio_min' => 400000,
                'precio_max' => 600000,
                'zona_servicio' => 'Laureles',
                'estado' => 'activo',
                'fecha_creacion' => now()->subHours(6),
            ],
            [
                'id_usuario' => 2, // María González (cliente)
                'id_categoria' => 5, // Jardinería
                'titulo' => 'Mantenimiento de jardín semanal',
                'descripcion' => 'Servicio de mantenimiento semanal de jardín pequeño. Incluye corte de césped, poda de plantas y riego.',
                'precio_min' => 80000,
                'precio_max' => 120000,
                'zona_servicio' => 'El Poblado',
                'estado' => 'activo',
                'fecha_creacion' => now()->subHours(3),
            ],
        ];

        foreach ($jobs as $job) {
            Job::create($job);
        }
    }
}
