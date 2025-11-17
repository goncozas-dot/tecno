<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Proyecto;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index()
    {
        return Inertia::render('Dashboard', [
            'totalClientes' => Cliente::count(),
            'proyectosActivos' => Proyecto::where('estado', 'planificado')->count(),
            'proyectosEnProgreso' => Proyecto::where('estado', 'en progreso')->count(),
            'proyectosFinalizados' => Proyecto::where('estado', 'finalizado')->count(),
            'ultimosProyectos' => Proyecto::with('cliente')
                ->latest()
                ->take(5)
                ->get()
        ]);
    }
}
