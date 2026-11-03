<?php

namespace App\Http\Controllers;

/**
 * Controlador para gestionar las operaciones del blog.
 */
class BlogController extends Controller
{
    /**
     * Muestra la página de inicio del blog con los últimos tres posts.
     * @return \Illuminate\View\View la vista de la página de inicio del blog
     */
    public function home()
    {
        return view('welcome', [
            'posts' => array_slice($this->posts(), 0, 3),
        ]);
    }

    /**
     * Muestra la lista de todos los posts del blog.
     * @return \Illuminate\View\View la vista de la lista de posts del blog
     */
    public function index()
    {
        return view('blog.index', [
            'posts' => $this->posts(),
        ]);
    }

    /**
     * Obtiene la lista de posts del blog.
     * @return array la lista de posts del blog
     */
    private function posts(): array
    {
        return [
            [
                'category' => 'Cuidado del pelo',
                'title' => '¿Cada cuánto debería bañar a mi perro?',
                'excerpt' => 'La frecuencia ideal depende de su tipo de pelo, su estilo de vida y las necesidades de su piel.',
            ],
            [
                'category' => 'Bienestar',
                'title' => 'Cómo preparar a tu perro para la peluquería',
                'excerpt' => 'Unos pequeños hábitos en casa pueden ayudar a que su visita sea más tranquila y agradable.',
            ],
            [
                'category' => 'Consejos',
                'title' => 'El cepillado en casa: una rutina llena de beneficios',
                'excerpt' => 'Descubre cómo elegir el cepillo adecuado y convertir el cuidado del manto en un buen momento juntos.',
            ],
            [
                'category' => 'Cuidado del pelo',
                'title' => 'Nudos y enredos: cómo prevenirlos sin tirones',
                'excerpt' => 'Una guía sencilla para cuidar el pelo largo y evitar que los nudos se conviertan en una molestia.',
            ],
            [
                'category' => 'Bienestar',
                'title' => 'Señales de que tu perro necesita un descanso',
                'excerpt' => 'Aprende a reconocer cuándo conviene parar y respetar el ritmo de tu compañero durante sus cuidados.',
            ],
            [
                'category' => 'Consejos',
                'title' => 'Patas cuidadas en cualquier época del año',
                'excerpt' => 'Consejos prácticos para revisar, limpiar y proteger sus patas después de cada paseo.',
            ],
        ];
    }
}
