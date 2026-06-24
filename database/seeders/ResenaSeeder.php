<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Resena;
use App\Models\Usuario;
use App\Models\Solicitudservicio;
use Carbon\Carbon;

class ResenaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Sample review comments
        $positiveComments = [
            'Excelente servicio, muy profesional y puntual. Lo recomiendo ampliamente.',
            'Cumplió perfectamente con lo acordado. Muy satisfecho con el resultado.',
            'Trabajo de calidad, buena comunicación y resultados excepcionales.',
            'Muy profesional y atento. Volvería a contratar este servicio sin dudarlo.',
            'Perfectamente hecho. El trabajador superó mis expectativas.',
        ];

        $neutralComments = [
            'Buen servicio, aunque demoró un poco más de lo esperado.',
            'Aceptable, cumplió lo básico pero pudo haber sido mejor.',
            'Servicio correcto, nada extraordinario pero conforme.',
            'Bien hecho, aunque hay pequeños detalles por mejorar.',
        ];

        $negativeComments = [
            'No cumplió exactamente lo acordado. Necesita mejorar.',
            'El trabajo no me satisfied completamente. Esperaba más calidad.',
            'Servicio decepcionante. No lo recomiendo.',
        ];

        $responses = [
            'Gracias por tu comentario. Haré mi mejor esfuerzo para mejorar.',
            'Aprecio tu feedback. Tendré en cuenta tus observaciones.',
            'Gracias por confiar en mis servicios. Espero poder ayudarte nuevamente.',
            'Lamento que no hayas quedado satisfecho. Me gustaría poder mejorar.',
            null,
            null,
            null, // Some reviews won't have responses
        ];

        // Get some job applications for creating reviews
        $solicitudes = Solicitudservicio::with('usuario')->take(10)->get();

        foreach ($solicitudes as $index => $solicitud) {
            if ($index >= 10) break;

            $rating = rand(1, 5);
            
            // Select appropriate comment based on rating
            if ($rating >= 4) {
                $comment = $positiveComments[array_rand($positiveComments)];
            } elseif ($rating === 3) {
                $comment = $neutralComments[array_rand($neutralComments)];
            } else {
                $comment = $negativeComments[array_rand($negativeComments)];
            }

            try {
                $resena = Resena::create([
                    'id_solicitud' => $solicitud->id_solicitud,
                    'id_cliente' => $solicitud->id_cliente,
                    'id_trabajador' => $solicitud->usuario_id ?? $solicitud->id_usuario ?? 1,
                    'puntuacion' => $rating,
                    'comentario' => $comment,
                    'respuesta' => $responses[array_rand($responses)],
                    'fecha' => Carbon::now()->subDays(rand(1, 30)),
                ]);

                // Update worker's average rating
                if ($resena->id_trabajador) {
                    $usuario = Usuario::find($resena->id_trabajador);
                    if ($usuario) {
                        $usuario->updateAverageRating();
                    }
                }
            } catch (\Exception $e) {
                // Skip if there's an error with this review
                continue;
            }
        }
    }
}

