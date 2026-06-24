<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\JobCategory;

class JobCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['nombre' => 'Construcción y Reformas'],
            ['nombre' => 'Electricidad'],
            ['nombre' => 'Plomería'],
            ['nombre' => 'Pintura'],
            ['nombre' => 'Jardinería'],
            ['nombre' => 'Limpieza'],
            ['nombre' => 'Mudanzas'],
            ['nombre' => 'Reparaciones'],
            ['nombre' => 'Tecnología'],
            ['nombre' => 'Eventos'],
            ['nombre' => 'Cuidado de Mascotas'],
            ['nombre' => 'Clases Particulares'],
            ['nombre' => 'Belleza y Estética'],
            ['nombre' => 'Mantenimiento'],
            ['nombre' => 'Otros Servicios'],
        ];

        foreach ($categories as $category) {
            JobCategory::create($category);
        }
    }
}
