<?php

namespace App\Http\Controllers;

class EstadisticasControllerIHN extends Controller
{
    public function __invoke()
    {
        $videojuegos = (new VideojuegoControllerIHN())->obtenerVideojuegos();

        $total = count($videojuegos);
        $plataformas = count(array_unique(array_column($videojuegos, 'plataforma')));
        $precioMedio = array_sum(array_column($videojuegos, 'precio')) / $total;

        return view('estadisticas', compact('total', 'plataformas', 'precioMedio'));
    }
}